<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_log_in_from_the_main_login_form(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'store-admin@example.test',
            'password' => 'OldAdminPassword123!',
        ]);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'OldAdminPassword123!',
        ]);

        $response->assertRedirect('/admin');
        $this->assertTrue(session('is_admin'));
        $this->get('/')
            ->assertSee('Dashboard')
            ->assertSee('data-store-dashboard-link', false)
            ->assertSee(route('admin.dashboard'), false)
            ->assertSee('Logout')
            ->assertDontSee('>Admin</a>');
    }

    public function test_admin_login_form_authenticates_an_admin_account_from_the_database(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin-login@example.test',
            'password' => 'SecureAdminPassword123!',
        ]);

        $this->post(route('admin.authenticate'), [
            'email' => $admin->email,
            'password' => 'SecureAdminPassword123!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertTrue(session('is_admin'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_attempts_are_rate_limited_per_email_and_ip(): void
    {
        $credentials = [
            'email' => 'unknown-admin@example.test',
            'password' => 'InvalidAdminPassword123!',
        ];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('admin.authenticate'), $credentials)->assertRedirect();
        }

        $this->post(route('admin.authenticate'), $credentials)->assertTooManyRequests();
    }

    public function test_admin_can_be_created_with_a_hashed_password_from_artisan(): void
    {
        $password = '12345678';

        $this->artisan('admin:create', [
            '--email' => 'admin@gmail.com',
            '--name' => 'Admin',
        ])
            ->expectsQuestion('Admin password (minimum 8 characters)', $password)
            ->expectsQuestion('Confirm admin password', $password)
            ->expectsOutput('Admin account created.')
            ->assertExitCode(0);

        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $this->assertTrue($admin->is_admin);
        $this->assertTrue(Hash::check($password, $admin->getRawOriginal('password')));
    }

    public function test_additional_admin_accounts_require_a_password_of_at_least_twelve_characters(): void
    {
        User::factory()->admin()->create();

        $this->artisan('admin:create', [
            '--email' => 'another-admin@example.test',
            '--name' => 'Another Admin',
        ])
            ->expectsQuestion('Admin password (minimum 12 characters)', '12345678')
            ->expectsQuestion('Confirm admin password', '12345678')
            ->expectsOutputToContain('at least 12 characters')
            ->assertExitCode(1);

        $this->assertDatabaseMissing('users', ['email' => 'another-admin@example.test']);
    }

    public function test_regular_users_cannot_access_admin_routes_even_with_an_admin_session_flag(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['is_admin' => true])
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_the_store_from_the_admin_header(): void
    {
        $this->actingAsAdmin()
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('data-admin-view-store', false)
            ->assertSee('View store')
            ->assertSee(route('home'), false);
    }

    public function test_regular_user_can_log_in_but_cannot_access_the_dashboard(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/');
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/')->assertSee('Logout')->assertDontSee('Dashboard')->assertDontSee('>Admin</a>');
    }

    public function test_logout_clears_an_admin_session(): void
    {
        $this->actingAsAdmin()->post('/logout')->assertRedirect('/');

        $this->assertFalse(session()->has('is_admin'));
        $this->get('/')->assertSee('Login')->assertDontSee('Logout');
    }

    public function test_admin_can_change_password_after_confirming_current_password(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => 'OldAdminPassword123!',
        ]);

        $this->actingAs($admin)
            ->withSession(['is_admin' => true])
            ->put(route('admin.password.update'), [
                'current_password' => 'OldAdminPassword123!',
                'password' => 'NewAdminPassword456!',
                'password_confirmation' => 'NewAdminPassword456!',
            ])
            ->assertRedirect(route('admin.password.edit'))
            ->assertSessionHas('success', 'Admin password updated successfully.');

        $admin->refresh();
        $this->assertTrue(Hash::check('NewAdminPassword456!', $admin->password));
        $this->assertFalse(Hash::check('OldAdminPassword123!', $admin->password));
    }

    public function test_admin_password_change_rejects_an_incorrect_current_password(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => 'OldAdminPassword123!',
        ]);

        $this->actingAs($admin)
            ->withSession(['is_admin' => true])
            ->put(route('admin.password.update'), [
                'current_password' => 'WrongCurrentPassword!',
                'password' => 'NewAdminPassword456!',
                'password_confirmation' => 'NewAdminPassword456!',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('OldAdminPassword123!', $admin->fresh()->password));
    }

    public function test_admin_password_change_requires_a_confirmed_password_of_at_least_twelve_characters(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => 'OldAdminPassword123!',
        ]);

        $this->actingAs($admin)
            ->withSession(['is_admin' => true])
            ->put(route('admin.password.update'), [
                'current_password' => 'OldAdminPassword123!',
                'password' => 'short',
                'password_confirmation' => 'different',
            ])
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('OldAdminPassword123!', $admin->fresh()->password));
    }

    public function test_admin_can_open_each_order_status_page(): void
    {
        foreach (['new', 'shipped', 'confirmed', 'cancelled', 'complete'] as $status) {
            Order::create([
                'customer_name' => 'Test Customer',
                'address' => 'Test address',
                'mobile' => '0123456789',
                'total' => 10,
                'status' => $status,
            ]);
        }

        foreach (['new', 'shipping', 'confirmed', 'cancelled', 'complete'] as $page) {
            $this->actingAsAdmin()
                ->get('/admin/orders/'.$page)
                ->assertOk();
        }
    }

    public function test_admin_can_complete_an_order_and_view_it_on_the_complete_page(): void
    {
        $order = Order::create([
            'customer_name' => 'Completed Customer',
            'address' => 'Test address',
            'mobile' => '0123456789',
            'total' => 10,
            'status' => 'shipped',
        ]);
        Order::create([
            'customer_name' => 'Pending Customer',
            'address' => 'Test address',
            'mobile' => '0123456789',
            'total' => 10,
            'status' => 'new',
        ]);

        $this->actingAsAdmin()
            ->get('/admin')
            ->assertOk()
            ->assertSee('Completed orders');

        $this->actingAsAdmin()
            ->put(route('admin.orders.status', $order), ['status' => 'complete'])
            ->assertRedirect();

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'complete']);

        $this->actingAsAdmin()
            ->get(route('admin.orders.complete'))
            ->assertOk()
            ->assertSee('Completed Customer')
            ->assertDontSee('Pending Customer');
    }
}
