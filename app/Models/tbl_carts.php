<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tbl_carts extends Model
{
    use HasFactory;
    protected $table = 'tbl_carts';

    protected $fillable = ['user_id'];

    public function items()
    {
        return $this->hasMany(tbl_cart_items::class, 'cart_id', 'id')->with('product');
    }
}
