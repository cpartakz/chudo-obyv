<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'category', 'subcategory', 'manufacturer', 'image', 'composition', 'description', 'price'
    ];

    public function sizes()
    {
        return $this->hasMany(ProductSize::class);
    }

    public function totalQuantity()
    {
        return $this->sizes()->sum('quantity');
    }
}