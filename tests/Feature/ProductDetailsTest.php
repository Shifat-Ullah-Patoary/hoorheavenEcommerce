<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_details_show_the_image_gallery_and_out_of_stock_state(): void
    {
        $product = $this->createProduct([
            'image_url' => 'products/cover.jpg',
            'images' => ['products/detail-one.jpg', 'products/detail-two.jpg'],
            'stock' => 0,
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee($product->name)
            ->assertSee('storage/products/cover.jpg')
            ->assertSee('storage/products/detail-one.jpg')
            ->assertSee('storage/products/detail-two.jpg')
            ->assertSee($product->short_description)
            ->assertSee($product->description)
            ->assertSee('Out of stock')
            ->assertDontSee('Stock: 0 units')
            ->assertSee('disabled', false);
    }

    public function test_product_urls_use_unique_slugs_and_redirect_legacy_numeric_urls(): void
    {
        $product = $this->createProduct(['name' => 'Cotton baby blanket']);
        $duplicateProduct = $this->createProduct(['name' => 'Cotton baby blanket']);

        $this->assertSame('cotton-baby-blanket', $product->slug);
        $this->assertSame('cotton-baby-blanket-2', $duplicateProduct->slug);
        $this->assertSame(
            url('/products/cotton-baby-blanket'),
            route('products.show', $product)
        );

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee($product->name);

        $this->get('/products/'.$product->id)
            ->assertRedirect(route('products.show', $product))
            ->assertStatus(301);
    }

    public function test_product_meta_tags_use_the_product_name_and_configured_company(): void
    {
        $category = Category::create([
            'name' => 'Nursery Bedding',
            'slug' => 'nursery-bedding',
            'is_active' => true,
        ]);
        SiteSetting::create(['company_name' => 'Bright Start Baby Shop']);
        $product = $this->createProduct([
            'name' => 'Organic Cotton Blanket',
            'short_description' => 'Soft and breathable for newborn comfort.',
            'category_id' => $category->id,
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('<title>Organic Cotton Blanket | Bright Start Baby Shop</title>', false)
            ->assertSee(
                '<meta name="description" content="Organic Cotton Blanket. Soft and breathable for newborn comfort. Shop online at Bright Start Baby Shop.">',
                false
            )
            ->assertSee(
                '<meta name="keywords" content="Organic Cotton Blanket, Nursery Bedding, Bright Start Baby Shop, buy Organic Cotton Blanket online">',
                false
            );
    }

    public function test_product_details_show_related_products_from_the_same_category(): void
    {
        $category = Category::create([
            'name' => 'Baby Care',
            'slug' => 'baby-care',
            'is_active' => true,
        ]);
        $otherCategory = Category::create([
            'name' => 'Nursery',
            'slug' => 'nursery',
            'is_active' => true,
        ]);
        $product = $this->createProduct([
            'name' => 'Gentle baby wash',
            'category_id' => $category->id,
        ]);
        $relatedProduct = $this->createProduct([
            'name' => 'Soft baby lotion',
            'category_id' => $category->id,
        ]);
        $unrelatedProduct = $this->createProduct([
            'name' => 'Nursery night light',
            'category_id' => $otherCategory->id,
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Related products')
            ->assertSee($relatedProduct->name)
            ->assertDontSee($unrelatedProduct->name);
    }

    public function test_product_list_uses_short_description_and_only_admin_sees_stock_count(): void
    {
        $product = $this->createProduct([
            'short_description' => 'Gentle and breathable for newborns.',
            'description' => 'This is the full product description with more details.',
            'stock' => 3,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Gentle and breathable for newborns.')
            ->assertDontSee('This is the full product description with more details.')
            ->assertDontSee('Stock: 3')
            ->assertDontSee('Only 3 left');

        $this->actingAsAdmin()
            ->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Stock: 3 units');
    }

    public function test_admin_can_save_a_cover_image_gallery_and_stock_count(): void
    {
        Storage::fake('public');

        $response = $this->actingAsAdmin()
            ->post(route('admin.products.store'), [
                'name' => 'Soft cotton romper',
                'short_description' => 'A soft, breathable romper for everyday comfort.',
                'description' => 'A gentle cotton outfit.',
                'price' => '24.50',
                'stock' => 4,
                'image' => UploadedFile::fake()->image('cover.png'),
                'images' => [
                    UploadedFile::fake()->image('detail-one.jpg'),
                    UploadedFile::fake()->image('detail-two.jpg'),
                ],
            ]);

        $response->assertRedirect();

        $product = Product::firstOrFail();

        $this->assertSame(4, $product->stock);
        $this->assertCount(2, $product->images);
        $this->assertNotNull($product->image_url);
        Storage::disk('public')->assertExists($product->image_url);
        Storage::disk('public')->assertExists($product->images[0]);
        Storage::disk('public')->assertExists($product->images[1]);
    }

    public function test_admin_can_replace_a_cover_and_manage_gallery_images(): void
    {
        Storage::fake('public');
        $existingImages = [
            'products/cover.jpg',
            'products/gallery-one.jpg',
            'products/gallery-two.jpg',
            'products/gallery-three.jpg',
        ];

        foreach ($existingImages as $image) {
            Storage::disk('public')->put($image, 'existing image');
        }

        $product = $this->createProduct([
            'image_url' => $existingImages[0],
            'images' => array_slice($existingImages, 1),
        ]);

        $this->actingAsAdmin()
            ->from(route('admin.products'))
            ->put(route('admin.products.update', $product), [
                'name' => 'Updated cotton blanket',
                'short_description' => 'A soft blanket for little ones.',
                'description' => 'Updated product details.',
                'price' => '21.50',
                'stock' => 6,
                'image' => UploadedFile::fake()->image('new-cover.png'),
                'images' => [UploadedFile::fake()->image('new-gallery.jpg')],
                'existing_images_present' => '1',
                'existing_images' => [$existingImages[3], $existingImages[1]],
            ])
            ->assertRedirect(route('admin.products'));

        $product->refresh();
        $this->assertSame('Updated cotton blanket', $product->name);
        $this->assertSame('updated-cotton-blanket', $product->slug);
        $this->assertSame([$existingImages[3], $existingImages[1]], array_slice($product->images, 0, 2));
        $this->assertCount(3, $product->images);
        $this->assertNotSame($existingImages[0], $product->image_url);
        Storage::disk('public')->assertExists([$product->image_url, ...$product->images]);
        Storage::disk('public')->assertMissing([$existingImages[0], $existingImages[2]]);
    }

    public function test_gallery_limit_rejects_an_update_without_storing_the_new_cover(): void
    {
        Storage::fake('public');
        $galleryImages = collect(range(1, 8))
            ->map(fn (int $number): string => 'products/gallery-'.$number.'.jpg')
            ->all();

        foreach ($galleryImages as $image) {
            Storage::disk('public')->put($image, 'existing image');
        }

        $product = $this->createProduct(['images' => $galleryImages]);
        $storedImages = Storage::disk('public')->allFiles('products');

        $this->actingAsAdmin()
            ->from(route('admin.products'))
            ->put(route('admin.products.update', $product), [
                'name' => $product->name,
                'short_description' => $product->short_description,
                'description' => $product->description,
                'price' => $product->price,
                'stock' => $product->stock,
                'image' => UploadedFile::fake()->image('rejected-cover.png'),
                'images' => [UploadedFile::fake()->image('extra-gallery.jpg')],
                'existing_images_present' => '1',
                'existing_images' => $galleryImages,
            ])
            ->assertRedirect(route('admin.products'))
            ->assertSessionHasErrors('images');

        $this->assertSame($storedImages, Storage::disk('public')->allFiles('products'));
        $this->assertSame($galleryImages, $product->fresh()->images);
    }

    public function test_out_of_stock_product_cannot_be_added_to_cart_or_bought_now(): void
    {
        $product = $this->createProduct(['stock' => 0]);

        $this->from(route('home'))
            ->post(route('cart.add', $product), ['quantity' => 1])
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors('quantity');

        $this->assertFalse(session()->has('cart'));

        $this->from(route('home'))
            ->post(route('buy.now', $product))
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors('quantity');

        $this->assertFalse(session()->has('cart'));
    }

    public function test_buy_now_checkout_contains_only_the_selected_product_and_quantity(): void
    {
        $buyNowProduct = $this->createProduct(['name' => 'Buy now blanket', 'stock' => 5]);
        $cartProduct = $this->createProduct(['name' => 'Cart toy', 'stock' => 5]);

        $this->withSession(['cart' => [$cartProduct->id => 3]])
            ->post(route('buy.now', $buyNowProduct), ['quantity' => 2])
            ->assertRedirect(route('checkout'))
            ->assertSessionHas('buy_now', [$buyNowProduct->id => 2]);

        $this->get(route('checkout'))
            ->assertOk()
            ->assertViewHas('cart', [$buyNowProduct->id => 2]);
    }

    public function test_cart_checkout_contains_all_cart_products(): void
    {
        $firstProduct = $this->createProduct(['name' => 'First product', 'stock' => 5]);
        $secondProduct = $this->createProduct(['name' => 'Second product', 'stock' => 5]);

        $this->withSession([
            'cart' => [
                $firstProduct->id => 2,
                $secondProduct->id => 1,
            ],
        ])
            ->get(route('checkout'))
            ->assertOk()
            ->assertViewHas('cart', [
                $firstProduct->id => 2,
                $secondProduct->id => 1,
            ]);
    }

    public function test_cart_drawer_can_remove_a_product(): void
    {
        $product = $this->createProduct();

        $this->withSession(['cart' => [$product->id => 2]])
            ->deleteJson(route('cart.remove', $product))
            ->assertOk()
            ->assertJson([
                'success' => true,
                'cartCount' => 0,
                'subtotal' => 0,
            ]);

        $this->assertSame([], session('cart'));
    }

    public function test_cart_drawer_can_update_quantity_and_returns_updated_cart_totals(): void
    {
        $product = $this->createProduct(['price' => '20.00']);

        $this->withSession(['cart' => [$product->id => 1]])
            ->patchJson(route('cart.item.update', $product), ['quantity' => 3])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'cartCount' => 3,
                'subtotal' => 60,
            ]);

        $this->assertSame([$product->id => 3], session('cart'));
    }

    public function test_cart_drawer_rejects_quantity_below_one_or_above_stock(): void
    {
        $product = $this->createProduct(['stock' => 2]);

        $this->withSession(['cart' => [$product->id => 1]])
            ->patchJson(route('cart.item.update', $product), ['quantity' => 0])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('quantity');

        $this->patchJson(route('cart.item.update', $product), ['quantity' => 3])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('quantity');

        $this->assertSame([$product->id => 1], session('cart'));
    }

    public function test_buy_now_order_decrements_only_the_selected_product_and_preserves_cart(): void
    {
        $buyNowProduct = $this->createProduct(['name' => 'Buy now blanket', 'stock' => 5]);
        $cartProduct = $this->createProduct(['name' => 'Cart toy', 'stock' => 5]);

        $this->withSession([
            'cart' => [$cartProduct->id => 3],
            'buy_now' => [$buyNowProduct->id => 2],
        ])
            ->post(route('checkout.place'), [
                'customer_name' => 'Test Customer',
                'address' => '12 Garden Road',
                'mobile' => '01700000000',
            ])
            ->assertRedirect(route('checkout'));

        $this->assertDatabaseHas('order_items', [
            'product_id' => $buyNowProduct->id,
            'quantity' => 2,
        ]);
        $this->assertDatabaseMissing('order_items', ['product_id' => $cartProduct->id]);
        $this->assertSame(3, $buyNowProduct->fresh()->stock);
        $this->assertSame(5, $cartProduct->fresh()->stock);
        $this->assertSame([$cartProduct->id => 3], session('cart'));
        $this->assertFalse(session()->has('buy_now'));
    }

    public function test_checkout_rejects_quantities_above_stock_without_creating_an_order(): void
    {
        $product = $this->createProduct(['stock' => 1]);

        $this->withSession(['cart' => [$product->id => 2]])
            ->from(route('checkout'))
            ->post(route('checkout.place'), [
                'customer_name' => 'Test Customer',
                'address' => '12 Garden Road',
                'mobile' => '01700000000',
            ])
            ->assertRedirect(route('checkout'))
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 1]);
    }

    public function test_successful_checkout_decreases_stock_by_the_order_quantity(): void
    {
        $product = $this->createProduct(['stock' => 2]);

        $this->withSession(['cart' => [$product->id => 2]])
            ->post(route('checkout.place'), [
                'customer_name' => 'Test Customer',
                'address' => '12 Garden Road',
                'mobile' => '01700000000',
            ])
            ->assertRedirect(route('checkout'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 0]);
        $this->assertDatabaseHas('orders', ['customer_name' => 'Test Customer']);
        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createProduct(array $attributes = []): Product
    {
        return Product::create([
            'name' => 'Cotton baby blanket',
            'short_description' => 'A soft blanket for little ones.',
            'description' => 'A soft blanket for little ones with a full product description.',
            'price' => '19.99',
            'is_active' => true,
            'stock' => 5,
            ...$attributes,
        ]);
    }
}
