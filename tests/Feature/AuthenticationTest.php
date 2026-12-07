<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_log_in_from_the_main_login_form(): void
    {
        $response = $this->post('/login', [
            'email' => 'test@gmail.com',
            'password' => '12345678',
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

    public function test_admin_can_view_the_store_from_the_admin_header(): void
    {
        $this->withSession(['is_admin' => true])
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
        $this->withSession(['is_admin' => true])->post('/logout')->assertRedirect('/');

        $this->assertFalse(session()->has('is_admin'));
        $this->get('/')->assertSee('Login')->assertDontSee('Logout');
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
            $this->withSession(['is_admin' => true])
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

        $this->withSession(['is_admin' => true])
            ->get('/admin')
            ->assertOk()
            ->assertSee('Completed orders');

        $this->withSession(['is_admin' => true])
            ->put(route('admin.orders.status', $order), ['status' => 'complete'])
            ->assertRedirect();

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'complete']);

        $this->withSession(['is_admin' => true])
            ->get(route('admin.orders.complete'))
            ->assertOk()
            ->assertSee('Completed Customer')
            ->assertDontSee('Pending Customer');
    }
}
