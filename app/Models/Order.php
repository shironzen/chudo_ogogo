<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'customer_last_name', 'customer_first_name',
        'customer_middle_name', 'total_amount',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}