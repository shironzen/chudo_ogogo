<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'manufacturer_id', 'name',
        'image', 'composition', 'description', 'price',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function manufacturer()
    {
        return $this->belongsTo(Manufacturer::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }
}