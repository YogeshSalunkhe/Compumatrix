<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_cart_items extends Model
{
    use HasFactory;

    protected $table = 'tbl_cart_items';

        protected $fillable = [
        'cart_id',
        'product_id',
        'qty',
        'price_at_time'
    ];

    public function product()
    {
        return $this->belongsTo(tbl_products::class);
    }
}
