<?php

namespace Tests\Feature;

use App\Models\HeroSlide;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_configure_one_delivery_option(): void
    {
        $this->actingAsAdmin()
            ->from(route('admin.products'))
            ->put(route('admin.settings.update'), [
                'delivery_option_mode' => 1,
                'delivery_option_1_name' => 'Dhaka City',
                'delivery_option_1_charge' => '80.00',
            ])
            ->assertRedirect(route('admin.products'));

        $settings = SiteSetting::firstOrFail();

        $this->assertSame(1, $settings->delivery_option_mode);
        $this->assertSame('Dhaka City', $settings->delivery_option_1_name);
        $this->assertSame('80.00', $settings->delivery_option_1_charge);
        $this->assertSame('80.00', $settings->delivery_charge);
    }

    public function test_admin_can_configure_two_delivery_options(): void
    {
        $this->actingAsAdmin()
            ->from(route('admin.products'))
            ->put(route('admin.settings.update'), [
                'delivery_option_mode' => 2,
                'delivery_option_1_name' => 'Inside Dhaka',
                'delivery_option_1_charge' => '80.00',
                'delivery_option_2_name' => 'Outside Dhaka',
                'delivery_option_2_charge' => '130.00',
            ])
            ->assertRedirect(route('admin.products'));

        $settings = SiteSetting::firstOrFail();

        $this->assertSame(2, $settings->delivery_option_mode);
        $this->assertSame('Inside Dhaka', $settings->delivery_option_1_name);
        $this->assertSame('80.00', $settings->delivery_option_1_charge);
        $this->assertSame('Outside Dhaka', $settings->delivery_option_2_name);
        $this->assertSame('130.00', $settings->delivery_option_2_charge);
    }

    public function test_two_delivery_options_require_both_names_and_charges(): void
    {
        $this->actingAsAdmin()
            ->from(route('admin.products'))
            ->put(route('admin.settings.update'), [
                'delivery_option_mode' => 2,
                'delivery_option_1_name' => 'Inside Dhaka',
                'delivery_option_1_charge' => '80.00',
            ])
            ->assertRedirect(route('admin.products'))
            ->assertSessionHasErrors([
                'delivery_option_2_name',
                'delivery_option_2_charge',
            ]);

        $this->assertDatabaseCount('site_settings', 0);
    }

    public function test_admin_can_update_company_descriptions_and_social_links(): void
    {
        $this->actingAsAdmin()
            ->from(route('admin.products'))
            ->put(route('admin.settings.update'), [
                'company_name' => 'Nest & Co.',
                'header_description' => 'Thoughtful baby care',
                'footer_description' => 'Made with care for every family.',
                'social_links_present' => '1',
                'social_links' => [
                    ['name' => 'Facebook', 'url' => 'https://facebook.com/nest'],
                    ['name' => 'Instagram', 'url' => 'https://instagram.com/nest'],
                ],
            ])
            ->assertRedirect(route('admin.products'));

        $settings = SiteSetting::firstOrFail();

        $this->assertSame('Nest & Co.', $settings->company_name);
        $this->assertSame('Thoughtful baby care', $settings->header_description);
        $this->assertSame('Made with care for every family.', $settings->footer_description);
        $this->assertSame([
            ['name' => 'Facebook', 'url' => 'https://facebook.com/nest'],
            ['name' => 'Instagram', 'url' => 'https://instagram.com/nest'],
        ], $settings->social_links);
    }

    public function test_homepage_meta_uses_configured_company_name_and_footer_description(): void
    {
        SiteSetting::create([
            'company_name' => 'Bright Start Baby Shop',
            'footer_description' => 'Gentle essentials for little ones.',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<title>Bright Start Baby Shop | Baby Products &amp; Essentials</title>', false)
            ->assertSee(
                '<meta name="description" content="Gentle essentials for little ones. Shop online at Bright Start Baby Shop.">',
                false
            )
            ->assertSee(
                '<meta name="keywords" content="Bright Start Baby Shop, baby products, baby essentials, online baby store">',
                false
            );
    }

    public function test_admin_can_remove_all_social_links(): void
    {
        SiteSetting::create([
            'social_links' => [
                ['name' => 'Facebook', 'url' => 'https://facebook.com/nest'],
            ],
        ]);

        $this->actingAsAdmin()
            ->from(route('admin.products'))
            ->put(route('admin.settings.update'), [
                'social_links_present' => '1',
            ])
            ->assertRedirect(route('admin.products'));

        $this->assertSame([], SiteSetting::firstOrFail()->social_links);
    }

    public function test_admin_can_manage_homepage_banner_images(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('hero/first.jpg', 'first image');
        Storage::disk('public')->put('hero/second.jpg', 'second image');
        Storage::disk('public')->put('hero/third.jpg', 'third image');

        $firstSlide = HeroSlide::create([
            'image' => 'hero/first.jpg',
            'sort_order' => 0,
            'is_active' => true,
        ]);
        $secondSlide = HeroSlide::create([
            'image' => 'hero/second.jpg',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $thirdSlide = HeroSlide::create([
            'image' => 'hero/third.jpg',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $this->actingAsAdmin()
            ->from(route('admin.products'))
            ->put(route('admin.settings.update'), [
                'hero_images_manager_present' => '1',
                'existing_hero_images' => [$thirdSlide->id, $firstSlide->id],
                'existing_hero_images_active' => [$firstSlide->id],
                'hero_images' => [UploadedFile::fake()->image('new-banner.webp')],
            ])
            ->assertRedirect(route('admin.products'));

        $this->assertDatabaseHas('hero_slides', [
            'id' => $thirdSlide->id,
            'sort_order' => 0,
            'is_active' => false,
        ]);
        $this->assertDatabaseHas('hero_slides', [
            'id' => $firstSlide->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $this->assertDatabaseMissing('hero_slides', ['id' => $secondSlide->id]);
        $this->assertDatabaseCount('hero_slides', 3);

        $newSlide = HeroSlide::where('sort_order', 2)->firstOrFail();
        $this->assertDatabaseHas('hero_slides', [
            'id' => $newSlide->id,
            'is_active' => true,
        ]);
        Storage::disk('public')->assertExists(['hero/first.jpg', 'hero/third.jpg', $newSlide->image]);
        Storage::disk('public')->assertMissing('hero/second.jpg');
    }

    public function test_homepage_banner_manager_rejects_more_than_ten_images_without_changes(): void
    {
        Storage::fake('public');
        $slides = collect(range(1, 10))->map(fn (int $number): HeroSlide => HeroSlide::create([
            'image' => 'hero/slide-'.$number.'.jpg',
            'sort_order' => $number - 1,
            'is_active' => true,
        ]));
        $storedHeroFiles = Storage::disk('public')->allFiles('hero');

        $this->actingAsAdmin()
            ->from(route('admin.products'))
            ->put(route('admin.settings.update'), [
                'hero_images_manager_present' => '1',
                'existing_hero_images' => $slides->pluck('id')->all(),
                'existing_hero_images_active' => $slides->pluck('id')->all(),
                'hero_images' => [UploadedFile::fake()->image('extra-banner.jpg')],
            ])
            ->assertRedirect(route('admin.products'))
            ->assertSessionHasErrors('hero_images');

        $this->assertDatabaseCount('hero_slides', 10);
        $this->assertSame($storedHeroFiles, Storage::disk('public')->allFiles('hero'));
    }

    public function test_homepage_banner_manager_rejects_showing_an_image_marked_for_removal(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('hero/banner.jpg', 'banner image');
        $slide = HeroSlide::create([
            'image' => 'hero/banner.jpg',
            'sort_order' => 0,
            'is_active' => true,
        ]);

        $this->actingAsAdmin()
            ->from(route('admin.products'))
            ->put(route('admin.settings.update'), [
                'hero_images_manager_present' => '1',
                'existing_hero_images' => [],
                'existing_hero_images_active' => [$slide->id],
            ])
            ->assertRedirect(route('admin.products'))
            ->assertSessionHasErrors('existing_hero_images_active');

        $this->assertDatabaseHas('hero_slides', [
            'id' => $slide->id,
            'is_active' => true,
        ]);
        Storage::disk('public')->assertExists('hero/banner.jpg');
    }

    public function test_social_links_reject_unsafe_urls_and_unexpected_fields(): void
    {
        SiteSetting::create([
            'social_links' => [
                ['name' => 'Facebook', 'url' => 'https://facebook.com/nest'],
            ],
        ]);

        $this->actingAsAdmin()
            ->from(route('admin.products'))
            ->put(route('admin.settings.update'), [
                'social_links_present' => '1',
                'social_links' => [
                    [
                        'name' => 'Unsafe',
                        'url' => 'javascript:alert(1)',
                        'unexpected' => 'not allowed',
                    ],
                    ['name' => 'Missing URL'],
                    ['url' => 'https://social.example/nest'],
                ],
            ])
            ->assertRedirect(route('admin.products'))
            ->assertSessionHasErrors([
                'social_links.0',
                'social_links.0.url',
                'social_links.1.url',
                'social_links.2.name',
            ]);

        $this->assertSame(
            [['name' => 'Facebook', 'url' => 'https://facebook.com/nest']],
            SiteSetting::firstOrFail()->social_links
        );
    }

    public function test_storefront_renders_company_details_and_social_links_safely(): void
    {
        SiteSetting::create([
            'company_name' => 'Nest & Co.',
            'header_description' => 'Header <script>alert("header")</script>',
            'footer_description' => 'Footer <script>alert("footer")</script>',
            'social_links' => [
                ['name' => 'Example Social', 'url' => 'https://social.example/nest'],
            ],
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Nest &amp; Co.', false)
            ->assertSee('Header &lt;script&gt;alert(&quot;header&quot;)&lt;/script&gt;', false)
            ->assertSee('Footer &lt;script&gt;alert(&quot;footer&quot;)&lt;/script&gt;', false)
            ->assertSee('href="https://social.example/nest"', false)
            ->assertSee('aria-label="Example Social"', false)
            ->assertDontSee('<script>alert("header")</script>', false)
            ->assertDontSee('<script>alert("footer")</script>', false);
    }

    public function test_admin_can_view_company_details_and_existing_social_links(): void
    {
        SiteSetting::create([
            'company_name' => 'Nest & Co.',
            'social_links' => [
                ['name' => 'Instagram', 'url' => 'https://instagram.com/nest'],
            ],
        ]);

        $this->actingAsAdmin()
            ->get(route('admin.products'))
            ->assertOk()
            ->assertSee('Header company description')
            ->assertSee('Footer company description')
            ->assertSee('Add social link')
            ->assertSee('Homepage banner images')
            ->assertSee('No homepage banner images yet.')
            ->assertSee('name="social_links[0][name]"', false)
            ->assertSee('value="Instagram"', false)
            ->assertSee('value="https://instagram.com/nest"', false);
    }

    public function test_site_settings_updates_require_the_existing_admin_session(): void
    {
        $this->put(route('admin.settings.update'), [
            'header_description' => 'Unauthorized update',
        ])->assertRedirect(route('admin.login'));

        $this->assertDatabaseCount('site_settings', 0);
    }
}
