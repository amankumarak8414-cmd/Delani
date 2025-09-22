<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $order = Order::first();       // Pehla order
        $product = Product::first();   // Pehla product

        if (!$order || !$product) {
            $this->command->info('No orders or products found.');
            return;
        }

        OrderItem::create([
            'order_id'   => $order->id,
            'product_id' => $product->id,
            'quantity'   => 1,
            'price'      => $product->selling_price,
        ]);



        $this->command->info('1 Order item inserted successfully.');
    }
}
