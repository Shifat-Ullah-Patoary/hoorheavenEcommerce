<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_manual_order_automatically_uses_one_delivery_option(): void
    {
        SiteSetting::create([
            'delivery_option_mode' => 1,
            'delivery_option_1_name' => 'Dhaka City',
            'delivery_option_1_charge' => '80.00',
        ]);
        $product = $this->createProduct();

        $this->withSession(['is_admin' => true])
            ->post(route('admin.orders.store'), [
                'customer_name' => 'Website Customer',
                'address' => 'Dhaka',
                'mobile' => '01700000000',
                'source' => 'whatsapp',
                'status' => 'new',
                'delivery_option' => 'option_1',
                'delivery_charge' => '999.00',
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 1],
                ],
            ])
            ->assertRedirect(route('admin.orders.new'));

        $this->assertDatabaseHas('orders', [
            'delivery_option_name' => 'Dhaka City',
            'delivery_charge' => '80.00',
            'total' => '100.00',
        ]);
    }

    public function test_legacy_order_displays_a_safe_delivery_fallback(): void
    {
        $product = $this->createProduct();
        $order = Order::create([
            'customer_name' => 'Legacy Customer',
            'address' => 'Dhaka',
            'mobile' => '01700000000',
            'total' => '20.00',
            'status' => 'new',
            'source' => 'website',
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => '20.00',
            'quantity' => 1,
        ]);

        $this->withSession(['is_admin' => true])
            ->get(route('admin.orders.new'))
            ->assertOk()
            ->assertSee('Delivery 0.00');
    }

    public function test_admin_manual_order_uses_the_selected_two_option_charge(): void
    {
        SiteSetting::create([
            'delivery_option_mode' => 2,
            'delivery_option_1_name' => 'Inside Dhaka',
            'delivery_option_1_charge' => '80.00',
            'delivery_option_2_name' => 'Outside Dhaka',
            'delivery_option_2_charge' => '130.00',
        ]);
        $product = $this->createProduct(['stock' => 8]);

        $this->withSession(['is_admin' => true])
            ->post(route('admin.orders.store'), [
                'customer_name' => 'Outside Customer',
                'address' => 'Comilla',
                'mobile' => '01700000000',
                'source' => 'whatsapp',
                'status' => 'new',
                'delivery_option' => 'option_2',
                'delivery_charge' => '1.00',
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 2],
                ],
            ])
            ->assertRedirect(route('admin.orders.new'));

        $order = Order::firstOrFail();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'delivery_option_name' => 'Outside Dhaka',
            'delivery_charge' => '130.00',
            'total' => '170.00',
        ]);
        $this->assertSame(6, $product->fresh()->stock);
    }

    public function test_admin_manual_order_rejects_an_unavailable_delivery_option(): void
    {
        SiteSetting::create([
            'delivery_option_mode' => 2,
            'delivery_option_1_name' => 'Inside Dhaka',
            'delivery_option_1_charge' => '80.00',
            'delivery_option_2_name' => 'Outside Dhaka',
            'delivery_option_2_charge' => '130.00',
        ]);
        $product = $this->createProduct();

        $this->withSession(['is_admin' => true])
            ->from(route('admin.orders.create'))
            ->post(route('admin.orders.store'), [
                'customer_name' => 'Outside Customer',
                'address' => 'Dhaka',
                'mobile' => '01700000000',
                'source' => 'whatsapp',
                'status' => 'new',
                'delivery_option' => 'option_3',
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 1],
                ],
            ])
            ->assertRedirect(route('admin.orders.create'))
            ->assertSessionHasErrors('delivery_option');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(5, $product->fresh()->stock);
    }

    public function test_admin_can_create_an_outside_order_and_reduce_product_stock(): void
    {
        $product = $this->createProduct(['stock' => 8]);

        $this->withSession(['is_admin' => true])
            ->get(route('admin.orders.create'))
            ->assertOk()
            ->assertSee('Add an outside order')
            ->assertSee('WhatsApp');

        $response = $this->withSession(['is_admin' => true])
            ->post(route('admin.orders.store'), [
                'customer_name' => 'WhatsApp Customer',
                'address' => 'Dhaka',
                'mobile' => '01700000000',
                'source' => 'whatsapp',
                'status' => 'new',
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 2],
                ],
            ]);

        $response->assertRedirect(route('admin.orders.new'));
        $order = Order::with('items')->firstOrFail();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'customer_name' => 'WhatsApp Customer',
            'source' => 'whatsapp',
            'status' => 'new',
            'total' => '40.00',
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => '20.00',
            'quantity' => 2,
        ]);
        $this->assertSame(6, $product->fresh()->stock);

        $this->withSession(['is_admin' => true])
            ->get(route('admin.orders.new'))
            ->assertOk()
            ->assertSee('WhatsApp');
    }

    public function test_admin_cannot_create_an_outside_order_with_more_than_available_stock(): void
    {
        $product = $this->createProduct(['stock' => 1]);

        $this->withSession(['is_admin' => true])
            ->from(route('admin.orders.create'))
            ->post(route('admin.orders.store'), [
                'customer_name' => 'Phone Customer',
                'address' => 'Dhaka',
                'mobile' => '01700000000',
                'source' => 'whatsapp',
                'status' => 'new',
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 2],
                ],
            ])
            ->assertRedirect(route('admin.orders.create'))
            ->assertSessionHasErrors('items.0.quantity');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, $product->fresh()->stock);
    }

    public function test_other_order_source_requires_a_description(): void
    {
        $product = $this->createProduct();

        $this->withSession(['is_admin' => true])
            ->from(route('admin.orders.create'))
            ->post(route('admin.orders.store'), [
                'customer_name' => 'Other Channel Customer',
                'address' => 'Dhaka',
                'mobile' => '01700000000',
                'source' => 'other',
                'status' => 'new',
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 1],
                ],
            ])
            ->assertRedirect(route('admin.orders.create'))
            ->assertSessionHasErrors('source_details');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_cancelling_a_manual_order_restores_stock_and_reopening_checks_availability(): void
    {
        $product = $this->createProduct(['stock' => 5]);

        $this->withSession(['is_admin' => true])
            ->post(route('admin.orders.store'), [
                'customer_name' => 'Phone Customer',
                'address' => 'Dhaka',
                'mobile' => '01700000000',
                'source' => 'whatsapp',
                'status' => 'new',
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 2],
                ],
            ])
            ->assertRedirect(route('admin.orders.new'));

        $order = Order::firstOrFail();
        $this->assertSame(3, $product->fresh()->stock);

        $this->withSession(['is_admin' => true])
            ->put(route('admin.orders.status', $order), ['status' => 'cancelled'])
            ->assertRedirect();
        $this->assertSame(5, $product->fresh()->stock);

        $product->update(['stock' => 1]);
        $this->withSession(['is_admin' => true])
            ->from(route('admin.orders.cancelled'))
            ->put(route('admin.orders.status', $order), ['status' => 'new'])
            ->assertRedirect(route('admin.orders.cancelled'))
            ->assertSessionHasErrors('status');
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'cancelled']);
        $this->assertSame(1, $product->fresh()->stock);

        $product->update(['stock' => 3]);
        $this->withSession(['is_admin' => true])
            ->put(route('admin.orders.status', $order), ['status' => 'new'])
            ->assertRedirect();
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'new']);
        $this->assertSame(1, $product->fresh()->stock);
    }

    public function test_admin_dashboard_reports_all_sources_and_best_selling_products(): void
    {
        $topProduct = $this->createProduct(['name' => 'Top product']);
        $secondProduct = $this->createProduct(['name' => 'Second product']);
        $cancelledProduct = $this->createProduct(['name' => 'Cancelled product']);
        $newProduct = $this->createProduct(['name' => 'New product']);

        $this->createOrder('complete', 'whatsapp', $topProduct, 5);
        $this->createOrder('shipped', null, $topProduct, 2);
        $this->createOrder('confirmed', 'phone', $secondProduct, 3);
        $this->createOrder('cancelled', 'other', $cancelledProduct, 10);
        $this->createOrder('new', 'website', $newProduct, 11);

        $response = $this->withSession(['is_admin' => true])
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('orderCount', 5)
            ->assertViewHas('pendingCount', 1)
            ->assertViewHas('confirmedCount', 1)
            ->assertViewHas('shippingCount', 1)
            ->assertViewHas('completeCount', 1)
            ->assertViewHas('cancelledCount', 1)
            ->assertViewHas('sourceCounts', function ($sourceCounts): bool {
                return (int) $sourceCounts->get('website') === 2
                    && (int) $sourceCounts->get('whatsapp') === 1
                    && (int) $sourceCounts->get('phone') === 1
                    && (int) $sourceCounts->get('other') === 1;
            })
            ->assertViewHas('bestSellingProducts', function ($products): bool {
                return $products->pluck('product_name')->all() === [
                    'Top product',
                    'Second product',
                ] && (int) $products->first()->units_sold === 7;
            });

        $response->assertSee('Top product')
            ->assertSee('Second product')
            ->assertDontSee('Cancelled product')
            ->assertDontSee('New product');
    }

    public function test_manual_order_management_requires_the_existing_admin_session(): void
    {
        $this->get(route('admin.orders.create'))
            ->assertRedirect(route('admin.login'));

        $this->post(route('admin.orders.store'), [])
            ->assertRedirect(route('admin.login'));
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createProduct(array $attributes = []): Product
    {
        return Product::create([
            'name' => 'CRM test product',
            'short_description' => 'A sample product description.',
            'description' => 'A full sample product description.',
            'price' => '20.00',
            'stock' => 5,
            'is_active' => true,
            ...$attributes,
        ]);
    }

    private function createOrder(string $status, ?string $source, Product $product, int $quantity): Order
    {
        $orderAttributes = [
            'customer_name' => 'Dashboard Customer',
            'address' => 'Dhaka',
            'mobile' => '01700000000',
            'total' => $product->current_price * $quantity,
            'status' => $status,
        ];

        if ($source !== null) {
            $orderAttributes['source'] = $source;
        }

        $order = Order::create($orderAttributes);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => $product->current_price,
            'quantity' => $quantity,
        ]);

        return $order;
    }
}
