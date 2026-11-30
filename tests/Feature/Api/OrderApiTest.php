<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Product;
use App\Models\ShippingService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    private function createOrderForCustomer(User $customer): int
    {
        Sanctum::actingAs($customer, ['customer']);

        $category = Category::firstOrCreate(
            ['slug' => 'elektronik'],
            ['name' => 'Elektronik']
        );

        $product = Product::create([
            'category_id' => $category->id,
            'sku' => 'SKU-' . uniqid(),
            'name' => 'Keyboard Mechanical',
            'slug' => 'keyboard-mechanical-' . uniqid(),
            'description' => 'Produk test order',
            'price' => 250000,
            'stock' => 10,
            'is_active' => true,
        ]);

        $shipping = ShippingService::firstOrCreate(
            ['courier' => 'JNE', 'service' => 'REG'],
            ['eta' => '2-3 hari', 'cost' => 15000, 'is_active' => true]
        );

        $response = $this->postJson('/api/v1/checkout', [
            'recipient_name' => $customer->name,
            'phone' => '081234567890',
            'address' => 'Bandung',
            'shipping_service_id' => $shipping->id,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 1],
            ],
        ]);

        $response->assertCreated();

        return (int) $response->json('data.id');
    }

    public function test_guest_cannot_access_customer_or_admin_orders(): void
    {
        $this->getJson('/api/v1/orders')->assertUnauthorized();
        $this->getJson('/api/v1/admin/orders')->assertUnauthorized();
    }

    public function test_customer_cannot_access_admin_orders(): void
    {
        $customer = User::create([
            'name' => 'Customer Biasa',
            'email' => 'customer1@example.com',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        Sanctum::actingAs($customer, ['customer']);

        $this->getJson('/api/v1/admin/orders')->assertForbidden();
    }

    public function test_customer_can_view_own_orders_list_and_detail(): void
    {
        $customer = User::create([
            'name' => 'Customer Order',
            'email' => 'customer2@example.com',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        $orderId = $this->createOrderForCustomer($customer);

        Sanctum::actingAs($customer, ['customer']);

        $this->getJson('/api/v1/orders')
            ->assertOk()
            ->assertJsonFragment(['id' => $orderId]);

        $this->getJson("/api/v1/orders/{$orderId}")
            ->assertOk()
            ->assertJsonPath('data.id', $orderId);
    }

    public function test_admin_can_confirm_order(): void
    {
        $customer = User::create([
            'name' => 'Customer For Confirm',
            'email' => 'customer3@example.com',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        $orderId = $this->createOrderForCustomer($customer);

        $admin = User::create([
            'name' => 'Admin Toko',
            'email' => 'admin@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        Sanctum::actingAs($admin, ['admin']);

        $this->patchJson("/api/v1/admin/orders/{$orderId}/confirm")
            ->assertOk();
    }
}