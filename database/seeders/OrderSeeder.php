<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
 public function run(): void
    {
        Order::create([
            'user_id' => 1, // ya null bhi de sakta hai
            'email' => 'testuser@example.com',
            'phone' => '9876543210',

            'order_number' => 'ORD' . strtoupper(Str::random(6)) . now()->format('His'),
            'total_amount' => 2499.00,
            'payment_method' => 'cod',
            'payment_status' => 'pending',

            'shipping_address' => '123, Gandhi Nagar',
            'city' => 'Patna',
            'state' => 'Bihar',
            'pin_code' => '800001',
            'country' => 'India',

            'order_status' => 'pending',
            'transaction_id' => null,
            'notes' => 'Seeder test order',
        ]);
    }
}
