<?php

namespace Database\Seeders;

use App\Models\Subcategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubcategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run()
{
    $subcategories = ['Mobiles', 'Laptops', 'Chairs', 'T-Shirts', 'Fiction'];
    foreach ($subcategories as $index => $name) {
        Subcategory::create([
            'name' => $name,
            'category_id' => ($index % 5) + 1  // Assigning to category 1–5
        ]);
    }
}
}
