<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_company_descriptions_and_social_links(): void
    {
        $this->withSession(['is_admin' => true])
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

    public function test_admin_can_remove_all_social_links(): void
    {
        SiteSetting::create([
            'social_links' => [
                ['name' => 'Facebook', 'url' => 'https://facebook.com/nest'],
            ],
        ]);

        $this->withSession(['is_admin' => true])
            ->from(route('admin.products'))
            ->put(route('admin.settings.update'), [
                'social_links_present' => '1',
            ])
            ->assertRedirect(route('admin.products'));

        $this->assertSame([], SiteSetting::firstOrFail()->social_links);
    }

    public function test_social_links_reject_unsafe_urls_and_unexpected_fields(): void
    {
        SiteSetting::create([
            'social_links' => [
                ['name' => 'Facebook', 'url' => 'https://facebook.com/nest'],
            ],
        ]);

        $this->withSession(['is_admin' => true])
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

        $this->withSession(['is_admin' => true])
            ->get(route('admin.products'))
            ->assertOk()
            ->assertSee('Header company description')
            ->assertSee('Footer company description')
            ->assertSee('Add social link')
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
