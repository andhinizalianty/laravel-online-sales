<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminOrderStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_get_order_statistics(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        Sanctum::actingAs($admin);

        $response = $this->getJson('/api/v1/admin/orders/stats');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'total_orders',
                    'total_revenue',
                    'orders_by_status' => [
                        'pending',
                        'confirmed',
                        'processed',
                        'shipped',
                        'completed',
                        'cancelled',
                    ],
                ],
            ]);
    }

    public function test_customer_cannot_access_order_statistics(): void
    {
        $customer = User::factory()->create([
            'role' => 'customer',
        ]);

        Sanctum::actingAs($customer);

        $response = $this->getJson('/api/v1/admin/orders/stats');

        $response->assertStatus(403);
    }

    public function test_unauthenticated_user_cannot_access_order_statistics(): void
    {
        $response = $this->getJson('/api/v1/admin/orders/stats');

        $response->assertStatus(401);
    }
}