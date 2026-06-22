<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::where('user_id', auth()->id())
                    ->with('items.product')
                    ->first();
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $product = Product::findOrFail($request->product_id);

        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);

        $item = CartItem::where('cart_id', $cart->id)
                        ->where('product_id', $product->id)
                        ->first();

        if ($item) {
            $item->increment('quantity');
        } else {
            CartItem::create([
                'cart_id'    => $cart->id,
                'product_id' => $product->id,
                'quantity'   => 1,
            ]);
        }

        return response()->json([
            'message' => 'Cart mein add ho gaya',
            'count'   => $cart->items()->count(),
        ]);
    }

    public function update(Request $request, CartItem $item)
    {
        if ($request->quantity < 1) {
            $item->delete();
        } else {
            $item->update(['quantity' => $request->quantity]);
        }

        $cart = Cart::with('items.product')->find($item->cart_id);

        return response()->json([
            'total' => $cart->total,
            'count' => $cart->items()->count(),
        ]);
    }

    public function remove(CartItem $item)
    {
        $cart_id = $item->cart_id;
        $item->delete();

        $cart = Cart::with('items.product')->find($cart_id);

        return response()->json([
            'message' => 'Remove ho gaya',
            'total'   => $cart ? $cart->total : 0,
            'count'   => $cart ? $cart->items()->count() : 0,
        ]);
    }
}