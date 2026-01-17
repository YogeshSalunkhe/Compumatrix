<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\tbl_carts as Cart;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function checkout()
    {
        $cart = Cart::with('items.product')
            ->where('user_id', auth()->id())
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json([
                'message' => 'Cart is empty'
            ], 400);
        }

        // Check stock
        foreach ($cart->items as $item) {
            if ($item->qty > $item->product->stock) {
                return response()->json([
                    'message' => "{$item->product->name} has insufficient stock"
                ], 422);
            }
        }

        DB::transaction(function () use ($cart) {
            // Deduct stock
            foreach ($cart->items as $item) {
                $item->product->decrement('stock', $item->qty);
            }

            // Clear cart
            $cart->items()->delete();
        });

        return response()->json([
            'message' => 'Checkout successful'
        ]);
    }
    
}
