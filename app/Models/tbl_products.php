<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_products extends Model
{
    use HasFactory;

    protected $table = 'tbl_products';

      protected $fillable = [
        'name',
        'sku',
        'price',
        'stock',
        'is_active',
    ];

    public function cartItems()
    {
        return $this->hasMany(tbl_cart_items::class);
    }
}
