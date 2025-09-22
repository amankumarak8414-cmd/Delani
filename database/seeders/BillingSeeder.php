<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class BillingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run()
{
    DB::table('billings')->insert([
       'user_id' => Auth::id() ?? null,
        'full_name' => 'Aman Kumar',
        'phone' => '9876543210',
        'address_line1' => 'Patna Main Road',
        'address_line2' => 'Near Station',
        'landmark' => 'Big Bazaar',
        'city' => 'Patna',
        'state' => 'Bihar',
        'pin_code' => '800001',
        'country' => 'India',
        'payment_method' => 'cod',
        'transaction_id' => Str::random(10),
        'payment_status' => 'paid',
        'total_amount' => 1500.00,
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
    ]);
}
}
