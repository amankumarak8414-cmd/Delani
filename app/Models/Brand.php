<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $fillable = ['name'];

    /**
     * Get the products associated with the brand.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get the subcategories associated with the brand.
     */
    public function subcategories()
    {
        return $this->hasMany(SubCategory::class);
    }
}
