<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutDeliveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_cart_checkout_clears_buy_now_and_opens_checkout_with_all_cart_products(): void
    {
        $firstProduct = $this->createProduct();
        $secondProduct = Product::create([
            'name' => 'Second Test Product',
            'short_description' => 'Test',
            'description' => 'Test',
            'price' => '30.00',
            'stock' => 4,
            'is_active' => true,
        ]);

        $this->withSession([
            'cart' => [
                $firstProduct->id => 2,
                $secondProduct->id => 1,
            ],
            'buy_now' => [$secondProduct->id => 1],
        ])
            ->post(route('cart.checkout'))
            ->assertRedirect(route('checkout'))
            ->assertSessionMissing('buy_now');

        $this->get(route('checkout'))
            ->assertOk()
            ->assertSee($firstProduct->name)
            ->assertSee($secondProduct->name);
    }

    public function test_cart_checkout_rejects_an_empty_cart(): void
    {
        $this->withSession(['cart' => []])
            ->post(route('cart.checkout'))
            ->assertRedirect(route('cart'))
            ->assertSessionHas('error', 'Your cart is empty.');
    }

    public function test_one_delivery_option_is_applied_from_settings_and_browser_charge_is_ignored(): void
    {
        SiteSetting::create([
            'delivery_option_mode' => 1,
            'delivery_option_1_name' => 'Dhaka City',
            'delivery_option_1_charge' => '80.00',
            'delivery_option_2_name' => null,
            'delivery_option_2_charge' => null,
        ]);
        $product = $this->createProduct();

        $this->withSession(['cart' => [$product->id => 2]])
            ->post(route('checkout.place'), [
                'customer_name' => 'Customer',
                'address' => 'Dhaka',
                'mobile' => '01700000000',
                'delivery_option' => 'option_1',
                'delivery_charge' => '1.00',
            ])
            ->assertRedirect(route('checkout'));

        $order = Order::with('items')->firstOrFail();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'delivery_option_name' => 'Dhaka City',
            'delivery_charge' => '80.00',
            'total' => '120.00',
        ]);
        $this->assertSame(3, $product->fresh()->stock);
    }

    public function test_two_delivery_options_use_the_selected_server_configured_charge(): void
    {
        SiteSetting::create([
            'delivery_option_mode' => 2,
            'delivery_option_1_name' => 'Inside Dhaka',
            'delivery_option_1_charge' => '80.00',
            'delivery_option_2_name' => 'Outside Dhaka',
            'delivery_option_2_charge' => '130.00',
        ]);
        $product = $this->createProduct();

        $this->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.place'), [
                'customer_name' => 'Customer',
                'address' => 'Outside Dhaka',
                'mobile' => '01700000000',
                'delivery_option' => 'option_2',
                'delivery_charge' => '999.00',
            ])
            ->assertRedirect(route('checkout'));

        $order = Order::firstOrFail();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'delivery_option_name' => 'Outside Dhaka',
            'delivery_charge' => '130.00',
            'total' => '150.00',
        ]);
    }

    public function test_two_delivery_options_require_a_valid_available_selection(): void
    {
        SiteSetting::create([
            'delivery_option_mode' => 2,
            'delivery_option_1_name' => 'Inside Dhaka',
            'delivery_option_1_charge' => '80.00',
            'delivery_option_2_name' => 'Outside Dhaka',
            'delivery_option_2_charge' => '130.00',
        ]);
        $product = $this->createProduct();

        $this->withSession(['cart' => [$product->id => 1]])
            ->from(route('checkout'))
            ->post(route('checkout.place'), [
                'customer_name' => 'Customer',
                'address' => 'Dhaka',
                'mobile' => '01700000000',
                'delivery_option' => 'option_3',
            ])
            ->assertRedirect(route('checkout'))
            ->assertSessionHasErrors('delivery_option');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(5, $product->fresh()->stock);
    }

    public function test_two_delivery_options_require_a_selection(): void
    {
        SiteSetting::create([
            'delivery_option_mode' => 2,
            'delivery_option_1_name' => 'Inside Dhaka',
            'delivery_option_1_charge' => '80.00',
            'delivery_option_2_name' => 'Outside Dhaka',
            'delivery_option_2_charge' => '130.00',
        ]);
        $product = $this->createProduct();

        $this->withSession(['cart' => [$product->id => 1]])
            ->from(route('checkout'))
            ->post(route('checkout.place'), [
                'customer_name' => 'Customer',
                'address' => 'Dhaka',
                'mobile' => '01700000000',
            ])
            ->assertRedirect(route('checkout'))
            ->assertSessionHasErrors('delivery_option');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(5, $product->fresh()->stock);
    }

    public function test_existing_order_keeps_its_delivery_snapshot_after_settings_change(): void
    {
        $settings = SiteSetting::create([
            'delivery_option_mode' => 2,
            'delivery_option_1_name' => 'Inside Dhaka',
            'delivery_option_1_charge' => '80.00',
            'delivery_option_2_name' => 'Outside Dhaka',
            'delivery_option_2_charge' => '130.00',
        ]);
        $product = $this->createProduct();

        $this->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.place'), [
                'customer_name' => 'Customer',
                'address' => 'Outside Dhaka',
                'mobile' => '01700000000',
                'delivery_option' => 'option_2',
            ])
            ->assertRedirect(route('checkout'));

        $order = Order::firstOrFail();

        $settings->update([
            'delivery_option_2_name' => 'Changed Area',
            'delivery_option_2_charge' => '250.00',
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'delivery_option_name' => 'Outside Dhaka',
            'delivery_charge' => '130.00',
            'total' => '150.00',
        ]);
        $this->assertSame('Changed Area', $settings->fresh()->delivery_option_2_name);
    }

    private function createProduct(): Product
    {
        return Product::create([
            'name' => 'Test Product',
            'short_description' => 'Test',
            'description' => 'Test',
            'price' => '20.00',
            'stock' => 5,
            'is_active' => true,
        ]);
    }
}
