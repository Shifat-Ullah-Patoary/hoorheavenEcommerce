<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CategoryCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_filters_available_sale_products_and_sorts_by_current_price(): void
    {
        $category = $this->createCategory('Baby Care');
        $saleProduct = $this->createProduct($category, [
            'name' => 'Discounted baby lotion',
            'price' => '20.00',
            'sale_price' => '12.00',
        ]);
        $regularProduct = $this->createProduct($category, [
            'name' => 'Everyday baby cream',
            'price' => '15.00',
        ]);
        $outOfStockProduct = $this->createProduct($category, [
            'name' => 'Sold out baby balm',
            'price' => '10.00',
            'sale_price' => '8.00',
            'stock' => 0,
        ]);
        $otherCategory = $this->createCategory('Toys');
        $this->createProduct($otherCategory, [
            'name' => 'Unrelated toy',
            'price' => '5.00',
        ]);

        $this->get(route('categories.show', [
            'category' => $category->slug,
            'available' => 1,
            'on_sale' => 1,
            'sort' => 'price_low',
        ]))
            ->assertOk()
            ->assertSee($saleProduct->name)
            ->assertDontSee($regularProduct->name)
            ->assertDontSee($outOfStockProduct->name)
            ->assertDontSee('Unrelated toy')
            ->assertSee('Apply filters');

        $response = $this->get(route('categories.show', [
            'category' => $category->slug,
            'sort' => 'price_low',
        ]))->assertOk();

        $content = $response->getContent();
        $this->assertLessThan(
            strpos($content, $regularProduct->name),
            strpos($content, $saleProduct->name)
        );
    }

    public function test_invalid_category_sort_values_are_rejected(): void
    {
        $category = $this->createCategory('Baby Care');

        $this->from(route('categories.show', $category->slug))
            ->get(route('categories.show', [
                'category' => $category->slug,
                'sort' => 'random',
            ]))
            ->assertRedirect(route('categories.show', $category->slug))
            ->assertSessionHasErrors(['sort' => 'The selected sort is invalid.']);
    }

    public function test_storefront_header_and_mobile_navigation_are_shared_across_pages(): void
    {
        $category = $this->createCategory('Baby Care');
        $product = $this->createProduct($category);
        $pages = [
            route('home'),
            route('categories.show', $category->slug),
            route('products.show', $product),
            route('checkout'),
        ];

        foreach ($pages as $page) {
            $this->get($page)
                ->assertOk()
                ->assertSee('header-category-toggle', false)
                ->assertSee('mobile-category-drawer', false)
                ->assertSee(route('login'), false)
                ->assertSee('Login / Sign up')
                ->assertSee('Mobile navigation')
                ->assertSee('name="search"', false);
        }
    }

    private function createCategory(string $name): Category
    {
        return Category::create([
            'name' => $name,
            'slug' => Str::slug($name),
            'is_active' => true,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createProduct(Category $category, array $attributes = []): Product
    {
        return Product::create([
            'name' => 'Sample baby product',
            'short_description' => 'A thoughtful everyday essential.',
            'description' => 'A thoughtful everyday essential for little ones.',
            'price' => '19.99',
            'stock' => 5,
            'is_active' => true,
            'category_id' => $category->id,
            ...$attributes,
        ]);
    }
}
