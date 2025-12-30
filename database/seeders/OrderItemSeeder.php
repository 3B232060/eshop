<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class OrderItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $orders   = Order::all();
        $products = Product::all();

        if ($orders->count() === 0 || $products->count() < 3) {
            return;
        }

        foreach ($orders as $order) {

            $products->random(3)->each(function ($product) use ($order) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $product->id,
                    'quantity'   => rand(1, 5),
                ]);
            });
        }
    }
}
