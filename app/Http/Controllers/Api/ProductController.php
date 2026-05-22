<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function index(): JsonResponse
    {
        $products = Product::with('inventory')
            ->where('is_active', true)
            ->get()
            ->map(fn($product) => [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'regular_price' => $product->regular_price,
                'flash_sale_price' => $product->flash_sale_price,
                'is_on_flash_sale' => $product->isOnFlashSale(),
                'active_price' => $product->getActivePrice(),
                'inventory_quantity' => $product->inventory?->quantity ?? 0,
            ]);

        return response()->json(['data' => $products], 200);
    }

    public function show(int $id): JsonResponse
    {
        $product = Product::with('inventory')->find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json([
            'data' => [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'regular_price' => $product->regular_price,
                'flash_sale_price' => $product->flash_sale_price,
                'is_on_flash_sale' => $product->isOnFlashSale(),
                'active_price' => $product->getActivePrice(),
                'inventory_quantity' => $product->inventory?->quantity ?? 0,
            ]
        ], 200);
    }

    public function inventory(int $productId): JsonResponse
    {
        $inventory = Product::with('inventory')->find($productId)?->inventory;

        if (!$inventory) {
            return response()->json(['message' => 'Inventory not found'], 404);
        }

        return response()->json([
            'data' => [
                'product_id' => $productId,
                'quantity' => $inventory->quantity,
                'available_quantity' => $inventory->getAvailableQuantityAttribute(),
            ]
        ], 200);
    }

    public function flashSales(): JsonResponse
    {
        $products = Product::with('inventory')
            ->where('is_active', true)
            ->get()
            ->filter(fn($product) => $product->isOnFlashSale())
            ->map(fn($product) => [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'regular_price' => $product->regular_price,
                'flash_sale_price' => $product->flash_sale_price,
                'flash_sale_starts_at' => $product->flash_sale_starts_at,
                'flash_sale_ends_at' => $product->flash_sale_ends_at,
                'discount_percentage' => round(((float)$product->regular_price - (float)$product->flash_sale_price) / (float)$product->regular_price * 100, 2),
                'inventory_quantity' => $product->inventory?->quantity ?? 0,
            ])
            ->values();

        return response()->json(['data' => $products], 200);
    }
}
