<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_meta_tags_use_the_category_and_configured_company(): void
    {
        $category = Category::create([
            'name' => 'Nursery Bedding',
            'slug' => 'nursery-bedding',
            'description' => 'Soft bedding for comfortable sleep.',
            'is_active' => true,
        ]);
        SiteSetting::create(['company_name' => 'Bright Start Baby Shop']);

        $this->get(route('categories.show', $category))
            ->assertOk()
            ->assertSee('<title>Nursery Bedding | Bright Start Baby Shop</title>', false)
            ->assertSee(
                '<meta name="description" content="Nursery Bedding. Soft bedding for comfortable sleep. Shop online at Bright Start Baby Shop.">',
                false
            )
            ->assertSee(
                '<meta name="keywords" content="Nursery Bedding, Nursery Bedding online, Bright Start Baby Shop">',
                false
            );
    }

    public function test_admin_can_create_categories_with_unique_slugs_and_a_subcategory_parent(): void
    {
        $this->actingAsAdmin()
            ->post(route('admin.categories.store'), [
                'name' => 'Baby Feeding Bottles',
                'parent_id' => '',
                'description' => 'Bottles for little ones.',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.categories'));

        $mainCategory = Category::where('name', 'Baby Feeding Bottles')->firstOrFail();

        $this->actingAsAdmin()
            ->post(route('admin.categories.store'), [
                'name' => 'Baby Feeding Bottles',
                'parent_id' => $mainCategory->id,
                'description' => null,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.categories'));

        $this->actingAsAdmin()
            ->post(route('admin.categories.store'), [
                'name' => 'PPSU Feeding Bottles',
                'parent_id' => $mainCategory->id,
                'description' => null,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.categories'));

        $this->assertDatabaseHas('categories', [
            'name' => 'Baby Feeding Bottles',
            'slug' => 'baby-feeding-bottles-2',
            'parent_id' => $mainCategory->id,
        ]);
        $this->assertDatabaseHas('categories', [
            'name' => 'PPSU Feeding Bottles',
            'parent_id' => $mainCategory->id,
        ]);
        $this->assertDatabaseHas('categories', [
            'name' => 'Baby Feeding Bottles',
            'parent_id' => null,
        ]);
    }

    public function test_category_management_requires_the_existing_admin_session(): void
    {
        $this->get(route('admin.categories'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.categories.create'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_the_category_hierarchy_and_category_forms(): void
    {
        $mainCategory = $this->createCategory(['name' => 'Feeding']);
        $subcategory = $this->createCategory([
            'name' => 'Glass bottles',
            'parent_id' => $mainCategory->id,
        ]);
        $this->createProduct([
            'name' => 'Glass bottle product',
            'category_id' => $subcategory->id,
        ]);

        $this->actingAsAdmin()
            ->get(route('admin.categories'))
            ->assertOk()
            ->assertSee($mainCategory->name)
            ->assertSee($subcategory->name)
            ->assertSee($subcategory->slug)
            ->assertSee('1 product');

        $this->actingAsAdmin()
            ->get(route('admin.categories.create'))
            ->assertOk()
            ->assertSee('None — this is a main category');

        $this->actingAsAdmin()
            ->get(route('admin.categories.edit', $subcategory))
            ->assertOk()
            ->assertSee('value="'.$mainCategory->id.'"', false)
            ->assertSee('selected', false);
    }

    public function test_category_parent_must_be_a_main_category_and_cannot_be_itself(): void
    {
        $mainCategory = $this->createCategory();
        $subcategory = $this->createCategory(['parent_id' => $mainCategory->id]);
        $otherMainCategory = $this->createCategory();

        $this->actingAsAdmin()
            ->post(route('admin.categories.store'), [
                'name' => 'Invalid third level',
                'parent_id' => $subcategory->id,
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('parent_id');

        $this->actingAsAdmin()
            ->put(route('admin.categories.update', $otherMainCategory), [
                'name' => $otherMainCategory->name,
                'parent_id' => $otherMainCategory->id,
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('parent_id');
    }

    public function test_category_status_controls_navigation_and_subcategory_activation(): void
    {
        $mainCategory = $this->createCategory([
            'name' => 'Status main category',
            'is_active' => false,
        ]);
        $subcategory = $this->createCategory([
            'name' => 'Status subcategory',
            'parent_id' => $mainCategory->id,
            'is_active' => false,
        ]);

        $this->actingAsAdmin()
            ->patch(route('admin.categories.status', $subcategory))
            ->assertSessionHasErrors('category');

        $this->actingAsAdmin()
            ->patch(route('admin.categories.status', $mainCategory))
            ->assertRedirect();

        $this->actingAsAdmin()
            ->patch(route('admin.categories.status', $subcategory))
            ->assertRedirect();

        $this->assertDatabaseHas('categories', ['id' => $mainCategory->id, 'is_active' => true]);
        $this->assertDatabaseHas('categories', ['id' => $subcategory->id, 'is_active' => true]);
        $this->get(route('home'))->assertSee('Status main category')->assertSee('Status subcategory');
    }

    public function test_category_deletion_is_blocked_until_products_and_subcategories_are_removed(): void
    {
        $mainCategory = $this->createCategory();
        $subcategory = $this->createCategory(['parent_id' => $mainCategory->id]);
        $product = $this->createProduct(['category_id' => $subcategory->id]);

        $this->actingAsAdmin()
            ->delete(route('admin.categories.delete', $mainCategory))
            ->assertSessionHasErrors('category');

        $this->actingAsAdmin()
            ->delete(route('admin.categories.delete', $subcategory))
            ->assertSessionHasErrors('category');

        $product->delete();

        $this->actingAsAdmin()
            ->delete(route('admin.categories.delete', $subcategory))
            ->assertRedirect(route('admin.categories'));

        $this->actingAsAdmin()
            ->delete(route('admin.categories.delete', $mainCategory))
            ->assertRedirect(route('admin.categories'));

        $this->assertDatabaseMissing('categories', ['id' => $mainCategory->id]);
        $this->assertDatabaseMissing('categories', ['id' => $subcategory->id]);
    }

    public function test_public_navigation_is_dynamic_and_main_category_includes_active_subcategory_products(): void
    {
        $mainCategory = $this->createCategory([
            'name' => 'Feeding Bottles',
            'description' => 'Bottles for everyday feeding.',
        ]);
        $subcategory = $this->createCategory([
            'name' => 'Glass Bottles',
            'parent_id' => $mainCategory->id,
        ]);
        $inactiveSubcategory = $this->createCategory([
            'name' => 'Hidden Bottles',
            'parent_id' => $mainCategory->id,
            'is_active' => false,
        ]);
        $inactiveMainCategory = $this->createCategory([
            'name' => 'Hidden Main Category',
            'is_active' => false,
        ]);
        $otherCategory = $this->createCategory(['name' => 'Baby Gifts']);

        $directProduct = $this->createProduct([
            'name' => 'Main category product',
            'category_id' => $mainCategory->id,
        ]);
        $subcategoryProduct = $this->createProduct([
            'name' => 'Subcategory product',
            'category_id' => $subcategory->id,
        ]);
        $inactiveProduct = $this->createProduct([
            'name' => 'Inactive subcategory product',
            'category_id' => $inactiveSubcategory->id,
        ]);
        $otherProduct = $this->createProduct([
            'name' => 'Other category product',
            'category_id' => $otherCategory->id,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Feeding Bottles')
            ->assertSee('Glass Bottles')
            ->assertDontSee('Hidden Main Category')
            ->assertDontSee('Hidden Bottles');

        $this->get(route('categories.show', ['category' => $mainCategory->slug]))
            ->assertOk()
            ->assertSee($mainCategory->description)
            ->assertSee($directProduct->name)
            ->assertSee($subcategoryProduct->name)
            ->assertDontSee($inactiveProduct->name)
            ->assertDontSee($otherProduct->name);

        $this->get(route('categories.show', ['category' => $subcategory->slug]))
            ->assertOk()
            ->assertSee($subcategoryProduct->name)
            ->assertDontSee($directProduct->name)
            ->assertDontSee($otherProduct->name);

        $this->get(route('categories.show', ['category' => $inactiveMainCategory->slug]))
            ->assertNotFound();
    }

    public function test_products_can_be_assigned_to_active_leaf_categories_but_not_a_main_category_with_children(): void
    {
        $mainCategory = $this->createCategory(['name' => 'Feeding']);
        $subcategory = $this->createCategory([
            'name' => 'Glass',
            'parent_id' => $mainCategory->id,
        ]);
        $otherSubcategory = $this->createCategory([
            'name' => 'PPSU',
            'parent_id' => $mainCategory->id,
        ]);
        $directMainCategory = $this->createCategory(['name' => 'Direct assignment category']);
        $productData = [
            'name' => 'Glass feeding bottle',
            'short_description' => 'A lightweight bottle.',
            'description' => 'A glass feeding bottle.',
            'price' => '12.50',
            'stock' => 4,
        ];

        $this->actingAsAdmin()
            ->from(route('admin.products'))
            ->post(route('admin.products.store'), [
                ...$productData,
                'category_id' => $mainCategory->id,
            ])
            ->assertRedirect(route('admin.products'))
            ->assertSessionHasErrors('category_id');

        $this->actingAsAdmin()
            ->post(route('admin.products.store'), [
                ...$productData,
                'category_id' => $subcategory->id,
            ])
            ->assertRedirect();

        $product = Product::where('name', $productData['name'])->firstOrFail();
        $this->assertSame($subcategory->id, $product->category_id);

        $this->actingAsAdmin()
            ->post(route('admin.products.store'), [
                ...$productData,
                'name' => 'Directly assigned product',
                'category_id' => $directMainCategory->id,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('products', [
            'name' => 'Directly assigned product',
            'category_id' => $directMainCategory->id,
        ]);

        $this->actingAsAdmin()
            ->get(route('admin.products'))
            ->assertOk()
            ->assertSee('value="'.$subcategory->id.'"', false)
            ->assertSee('selected', false)
            ->assertSee('Feeding › Glass');

        $this->actingAsAdmin()
            ->put(route('admin.products.update', $product), [
                ...$productData,
                'category_id' => $otherSubcategory->id,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'category_id' => $otherSubcategory->id,
        ]);
    }

    public function test_category_image_replacement_and_deletion_use_public_storage(): void
    {
        Storage::fake('public');

        $this->actingAsAdmin()
            ->post(route('admin.categories.store'), [
                'name' => 'Photo category',
                'parent_id' => '',
                'is_active' => '1',
                'image' => UploadedFile::fake()->image('first.png'),
            ])
            ->assertRedirect(route('admin.categories'));

        $category = Category::where('name', 'Photo category')->firstOrFail();
        $oldImage = $category->image;
        Storage::disk('public')->assertExists($oldImage);

        $this->actingAsAdmin()
            ->put(route('admin.categories.update', $category), [
                'name' => 'Photo category',
                'parent_id' => '',
                'is_active' => '1',
                'image' => UploadedFile::fake()->image('replacement.png'),
            ])
            ->assertRedirect(route('admin.categories'));

        $category->refresh();
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($category->image);

        $this->actingAsAdmin()
            ->delete(route('admin.categories.delete', $category))
            ->assertRedirect(route('admin.categories'));

        Storage::disk('public')->assertMissing($category->image);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createCategory(array $attributes = []): Category
    {
        $name = $attributes['name'] ?? 'Test category';

        return Category::create([
            'name' => $name,
            'slug' => Str::slug($name).'-'.(Category::count() + 1),
            'description' => null,
            'image' => null,
            'parent_id' => null,
            'is_active' => true,
            ...$attributes,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createProduct(array $attributes = []): Product
    {
        return Product::create([
            'name' => 'Test product',
            'short_description' => 'A sample product description.',
            'description' => 'A full sample product description.',
            'price' => '9.99',
            'stock' => 5,
            'is_active' => true,
            'category_id' => null,
            ...$attributes,
        ]);
    }
}
