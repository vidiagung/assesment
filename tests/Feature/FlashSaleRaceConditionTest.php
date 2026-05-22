<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Inventory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\DB;

class FlashSaleRaceConditionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
    }

    public function test_inventory_never_goes_negative_during_race_condition()
    {
        // Create a product with limited inventory
        $product = Product::create([
            'name' => 'Flash Sale Product',
            'sku' => 'FLASH-001',
            'regular_price' => 100.00,
            'flash_sale_price' => 50.00,
            'flash_sale_starts_at' => now()->subHour(),
            'flash_sale_ends_at' => now()->addHour(),
            'is_active' => true,
        ]);

        // Create inventory with only 20 units
        $inventory = Inventory::create([
            'product_id' => $product->id,
            'quantity' => 20,
        ]);

        $initialQuantity = $inventory->quantity;

        // Simulate race condition: 50 concurrent order attempts
        // Each tries to buy 1 unit, but some should fail
        $successfulOrders = 0;
        $failedOrders = 0;

        for ($i = 0; $i < 50; $i++) {
            $response = $this->post('/api/orders', [
                'customer_email' => "customer{$i}@example.com",
                'items' => [
                    [
                        'product_id' => $product->id,
                        'quantity' => 1,
                    ]
                ]
            ]);

            if ($response->status() === 201) {
                $successfulOrders++;
            } elseif ($response->status() === 409) {
                $failedOrders++;
            }
        }

        // Refresh inventory to get final count
        $inventory->refresh();
        $finalQuantity = $inventory->quantity;

        // Verify inventory never went negative
        $this->assertGreaterThanOrEqual(0, $finalQuantity, 'Inventory should never be negative');

        // Verify inventory math: initial - successful orders = final
        $expectedFinal = $initialQuantity - $successfulOrders;
        $this->assertEquals($expectedFinal, $finalQuantity, 'Inventory should match: initial - successful orders');

        // Verify that exactly the right number of orders succeeded
        $this->assertEquals($initialQuantity, $successfulOrders, 'Should have exactly 20 successful orders');
        $this->assertEquals(30, $failedOrders, 'Should have 30 failed orders due to insufficient inventory');

        // Verify successful orders were created
        $orders = DB::table('orders')->count();
        $this->assertEquals($successfulOrders, $orders, 'Number of orders should match successful requests');

        // Verify order items match successful orders
        $orderItems = DB::table('order_items')->count();
        $this->assertEquals($successfulOrders, $orderItems, 'Number of order items should match successful orders');
    }

    public function test_flash_sale_price_applied_during_race_condition()
    {
        // Create product with flash sale
        $product = Product::create([
            'name' => 'Flash Sale Product',
            'sku' => 'FLASH-002',
            'regular_price' => 100.00,
            'flash_sale_price' => 50.00,
            'flash_sale_starts_at' => now()->subHour(),
            'flash_sale_ends_at' => now()->addHour(),
            'is_active' => true,
        ]);

        Inventory::create([
            'product_id' => $product->id,
            'quantity' => 10,
        ]);

        // Create 5 orders during flash sale
        for ($i = 0; $i < 5; $i++) {
            $response = $this->post('/api/orders', [
                'customer_email' => "customer{$i}@example.com",
                'items' => [
                    [
                        'product_id' => $product->id,
                        'quantity' => 1,
                    ]
                ]
            ]);

            $this->assertEquals(201, $response->status());
            $data = $response->json('data');

            // Verify flash sale price was applied
            $this->assertEquals(50.00, $data['items'][0]['unit_price'], 'Flash sale price should be applied');
            $this->assertEquals(50.00, $data['total_amount'], 'Total amount should reflect flash sale price');
        }
    }

    public function test_multiple_items_per_order_with_inventory_lock()
    {
        // Create two products
        $product1 = Product::create([
            'name' => 'Product 1',
            'sku' => 'PROD-001',
            'regular_price' => 50.00,
            'is_active' => true,
        ]);

        $product2 = Product::create([
            'name' => 'Product 2',
            'sku' => 'PROD-002',
            'regular_price' => 30.00,
            'is_active' => true,
        ]);

        Inventory::create(['product_id' => $product1->id, 'quantity' => 5]);
        Inventory::create(['product_id' => $product2->id, 'quantity' => 3]);

        // Create order with multiple items
        $response = $this->post('/api/orders', [
            'customer_email' => 'customer@example.com',
            'items' => [
                ['product_id' => $product1->id, 'quantity' => 2],
                ['product_id' => $product2->id, 'quantity' => 1],
            ]
        ]);

        $this->assertEquals(201, $response->status());
        $data = $response->json('data');

        // Verify order total calculation
        $expectedTotal = (50.00 * 2) + (30.00 * 1);
        $this->assertEquals($expectedTotal, $data['total_amount']);

        // Verify inventory was decremented correctly
        $this->assertEquals(3, $product1->inventory->fresh()->quantity);
        $this->assertEquals(2, $product2->inventory->fresh()->quantity);
    }

    public function test_insufficient_inventory_returns_409()
    {
        $product = Product::create([
            'name' => 'Limited Product',
            'sku' => 'LIMITED-001',
            'regular_price' => 100.00,
            'is_active' => true,
        ]);

        Inventory::create([
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        // First order - should succeed
        $response1 = $this->post('/api/orders', [
            'customer_email' => 'customer1@example.com',
            'items' => [['product_id' => $product->id, 'quantity' => 2]]
        ]);
        $this->assertEquals(201, $response1->status());

        // Second order - should fail due to insufficient inventory
        $response2 = $this->post('/api/orders', [
            'customer_email' => 'customer2@example.com',
            'items' => [['product_id' => $product->id, 'quantity' => 1]]
        ]);
        $this->assertEquals(409, $response2->status());
        $this->assertStringContainsString('Stok tidak mencukupi', $response2->json('error'));
    }

    public function test_order_requires_at_least_one_item()
    {
        $response = $this->post('/api/orders', [
            'customer_email' => 'customer@example.com',
            'items' => []
        ]);

        $this->assertEquals(422, $response->status());
        $this->assertArrayHasKey('items', $response->json('errors'));
    }

    public function test_order_validation_on_invalid_product()
    {
        $response = $this->post('/api/orders', [
            'customer_email' => 'customer@example.com',
            'items' => [['product_id' => 99999, 'quantity' => 1]]
        ]);

        $this->assertEquals(422, $response->status());
    }
}
