<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'session_id', 'customer_name', 'customer_email',
        'customer_phone', 'shipping_address', 'city', 'pincode', 'total', 'status'
    ];

    protected $casts = ['total' => 'decimal:2'];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
