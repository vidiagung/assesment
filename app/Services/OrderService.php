<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Inventory;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class OrderService
{
    /**
     * Memproses pembuatan order dengan proteksi race condition.
     *
     * @param array $data [
     *   'customer_email' => string,
     *   'items' => [
     *     ['product_id' => int, 'quantity' => int],
     *     ...
     *   ]
     * ]
     * @return Order
     * @throws \Exception
     */
    public function processOrder(array $data): Order
    {
        return DB::transaction(function () use ($data) {
            $order = Order::create([
                'customer_email' => $data['customer_email'],
                'status' => 'pending',
                'total_amount' => 0,
            ]);

            $totalAmount = 0;

            foreach ($data['items'] as $item) {
                $productId = $item['product_id'];
                $quantity = (int) $item['quantity'];

                $inventory = Inventory::where('product_id', $productId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($inventory->quantity < $quantity) {
                    throw new \Exception(
                        "Stok tidak mencukupi untuk produk ID: {$productId}. "
                        . "Tersedia: {$inventory->quantity}, Diminta: {$quantity}"
                    );
                }

                $product = Product::findOrFail($productId);
                $unitPrice = $product->getActivePrice();

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                ]);

                $inventory->decrement('quantity', $quantity);

                $totalAmount += $unitPrice * $quantity;
            }

            $order->update(['total_amount' => $totalAmount]);

            return $order->load('items.product');
        });
    }
}
