<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request, $id) {
        if (auth()->user()->is_admin) {
            abort(403); 
        }
        $product = \App\Models\Product::findOrFail($id);

        if ($product->stock <= 0) {
            return redirect()->back()->with('error', 'Product is out of stock.');
        }

        $userId = auth()->id();
    
        $existing = Cart::where('user_id', $userId)
                        ->where('product_id', $id)
                        ->first();

        if ($existing) {
            if ($existing->quantity + 1 > $product->stock) {
                return redirect()->back()->with('error', 'Cannot add more than available stock.');
            }
            $existing->quantity += 1;
            $existing->save();
        } else {
            Cart::create([
                'user_id' => $userId,
                'product_id' => $id,
                'quantity' => 1,
            ]);
        }
        if ($request->has('buy_now')) {
            return redirect('/cart');
        }
        return redirect()->back()->with('success', 'Added to cart!');
    }

    public function index() {
        $cartItems = Cart::with('product')
                        ->where('user_id', auth()->id())
                        ->get();

        return view('cart.index', compact('cartItems'));
    }

    public function remove($id) {
        $cartItem = Cart::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();

    $cartItem->delete();

    return redirect()->back();
    }

    public function increase($id) {
    $item = Cart::with('product')->where('id', $id)
                ->where('user_id', auth()->id())
                ->firstOrFail();

    if ($item->quantity + 1 > $item->product->stock) {
        return response()->json([
            'error' => 'Cannot exceed available stock'
        ], 400);
    }

    $item->quantity += 1;
    $item->save();

    return response()->json([
        'quantity' => $item->quantity,
        'itemTotal' => $item->product->price * $item->quantity
    ]);
    }

    public function decrease($id) {
    $item = Cart::with('product')->where('id', $id)
                ->where('user_id', auth()->id())
                ->firstOrFail();

    if ($item->quantity > 1) {
        $item->quantity -= 1;
        $item->save();
        }

    return response()->json([
        'quantity' => $item->quantity,
        'itemTotal' => $item->product->price * $item->quantity
    ]);
    }
}
