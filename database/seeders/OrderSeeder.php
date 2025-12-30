<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\User;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = \App\Models\User::all();
        $allProducts = \App\Models\Product::all();

        foreach ($users as $user) {
            for ($i = 1; $i <= 3; $i++) {
                $order = \App\Models\Order::create([
                    'user_id' => $user->id,
                ]);

                // 每筆訂單需要 3 個商品
                $items = $allProducts->random(3);

                foreach ($items as $product) {
                    \App\Models\OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => rand(1, 5),
                    ]);
                }
            }
        }
    }
}
