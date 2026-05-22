<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Inventory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create regular products
        $laptop = Product::create([
            'name' => 'Gaming Laptop',
            'sku' => 'LAPTOP-001',
            'regular_price' => 1200.00,
            'is_active' => true,
        ]);
        Inventory::create(['product_id' => $laptop->id, 'quantity' => 50]);

        $phone = Product::create([
            'name' => 'Smartphone',
            'sku' => 'PHONE-001',
            'regular_price' => 800.00,
            'is_active' => true,
        ]);
        Inventory::create(['product_id' => $phone->id, 'quantity' => 100]);

        // Create flash sale products
        $flashSaleProduct = Product::create([
            'name' => 'Wireless Earbuds',
            'sku' => 'EARBUDS-001',
            'regular_price' => 150.00,
            'flash_sale_price' => 75.00,
            'flash_sale_starts_at' => now()->subHour(),
            'flash_sale_ends_at' => now()->addHours(3),
            'is_active' => true,
        ]);
        Inventory::create(['product_id' => $flashSaleProduct->id, 'quantity' => 200]);

        // Create another flash sale product
        $tablet = Product::create([
            'name' => 'Tablet 10"',
            'sku' => 'TABLET-001',
            'regular_price' => 500.00,
            'flash_sale_price' => 350.00,
            'flash_sale_starts_at' => now()->subMinutes(30),
            'flash_sale_ends_at' => now()->addHours(2),
            'is_active' => true,
        ]);
        Inventory::create(['product_id' => $tablet->id, 'quantity' => 75]);

        // Create past flash sale product
        $expiredFlashSale = Product::create([
            'name' => 'USB-C Hub',
            'sku' => 'USBHUB-001',
            'regular_price' => 50.00,
            'flash_sale_price' => 30.00,
            'flash_sale_starts_at' => now()->subHours(2),
            'flash_sale_ends_at' => now()->subHour(),
            'is_active' => true,
        ]);
        Inventory::create(['product_id' => $expiredFlashSale->id, 'quantity' => 500]);

        // Create future flash sale product
        $futureFlashSale = Product::create([
            'name' => 'Mechanical Keyboard',
            'sku' => 'KEYBOARD-001',
            'regular_price' => 120.00,
            'flash_sale_price' => 80.00,
            'flash_sale_starts_at' => now()->addHour(),
            'flash_sale_ends_at' => now()->addHours(5),
            'is_active' => true,
        ]);
        Inventory::create(['product_id' => $futureFlashSale->id, 'quantity' => 300]);
    }
}

