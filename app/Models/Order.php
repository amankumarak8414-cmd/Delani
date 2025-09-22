<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'price',
        'total_amount',
        'email',
        'phone',
        'order_number',
        'payment_method',
        'payment_status',
        'order_status',
        'shipping_address',
        'city',
        'state',
        'pin_code',
        'country',
        'transaction_id',
        'notes',
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
