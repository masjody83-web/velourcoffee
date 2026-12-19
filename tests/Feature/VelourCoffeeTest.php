<?php

namespace Tests\Feature;

use App\Models\Feedback;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VelourCoffeeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_landing_page_loads_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Velour Coffee');
        $response->assertSee('Cafe Latte');
    }

    public function test_admin_can_login_and_access_admin_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@velourcoffee.my.id',
            'password' => 'password',
            'portal' => 'admin',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertStatus(200);
        $this->get(route('admin.menus'))->assertStatus(200);
    }

    public function test_kasir_can_login_and_access_pos_but_not_admin_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'kasir@velourcoffee.my.id',
            'password' => 'password',
            'portal' => 'kasir',
        ]);

        $response->assertRedirect(route('kasir.pos'));
        $this->get(route('kasir.pos'))->assertStatus(200);
        $this->get(route('admin.dashboard'))->assertRedirect(route('kasir.pos'));
    }

    public function test_customer_can_submit_feedback_and_online_order(): void
    {
        $this->post('/feedback', [
            'name' => 'Andi',
            'email' => 'andi@example.com',
            'rating' => 5,
            'message' => 'Kopinya sangat enak!',
        ])->assertRedirect('/#kritik-saran');

        $this->assertDatabaseHas('feedbacks', ['email' => 'andi@example.com']);

        $menu = Menu::first();
        $this->postJson('/order-online', [
            'customer_name' => 'Dewi',
            'customer_phone' => '08123456789',
            'payment_method' => 'qris',
            'items' => [
                ['menu_id' => $menu->id, 'quantity' => 2],
            ],
        ])->assertStatus(201);

        $this->assertDatabaseHas('orders', [
            'customer_name' => 'Dewi',
            'order_type' => 'online',
            'total_amount' => $menu->price * 2,
        ]);
    }
}
