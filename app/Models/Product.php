<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'sku',
        'short_description',
        'full_description',
        'main_image',
        'gallery_images',
        'mrp',
        'selling_price',
        'stock_quantity',
        'category_id',
        'subcategory_id',
        'brand_id',
        'color',
        'size',
        'variant',
        'tags',
        'return_policy',
        'cod_available',
        'warranty_info',
        'is_featured',
        'is_trending',
        'is_new',
        'status',
    ];
}
