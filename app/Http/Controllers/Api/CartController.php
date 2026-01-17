<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Models\tbl_carts;
use App\Models\tbl_cart_items;
use App\Models\tbl_products;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {

        $cart = tbl_carts::with('items.product')
            ->where('user_id', auth()->id())
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json([
                'items' => [],
                'total' => 0
            ]);
        }

        $total = $cart->items->sum(function ($item) {
            return $item->qty * $item->price_at_time;
        });

        return response()->json([
            'items' => $cart->items,
            'total' => $total
        ]);
    }

    public function addItem(Request $request)
    {

        $product = tbl_products::findOrFail($request->product_id);

        $cart = tbl_carts::firstOrCreate(['user_id' => auth()->id()]);

        $item = tbl_cart_items::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($item) {
            $item->qty += $request->qty;
            $item->save();
        } else {
            $item = tbl_cart_items::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'qty' => $request->qty,
                'price_at_time' => $product->price
            ]);
        }

        return response()->json([
            'message' => 'Item added to cart',
            'item' => $item
        ]);
    }

    public function updateItem(Request $request, $product_id)
    {
        $cart = tbl_carts::where('user_id', auth()->id())->firstOrFail();

        $item = tbl_cart_items::where('cart_id', $cart->id)
            ->where('product_id', $product_id)
            ->first();

        if (!$item) {
            return response()->json(['message' => 'Item not found'], 404);
        }

        $item->update(['qty' => $request->qty]);

        return response()->json([
            'message' => 'Item updated',
            'item' => $item
        ]);
    }

    public function deleteItem($product_id)
    {
        $cart = tbl_carts::where('user_id', auth()->id())->firstOrFail();

        $item = tbl_cart_items::where('cart_id', $cart->id)
            ->where('product_id', $product_id)
            ->first();

        if (!$item) {
            return response()->json(['message' => 'Item not found'], 404);
        }

        $item->delete();

        return response()->json(['message' => 'Item removed']);
    }
}
