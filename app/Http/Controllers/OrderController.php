<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;

class OrderController extends Controller
{
    public function store() {
        // 1. Get logged in user
        $user = Auth::user();

        // 2. Get cart items
        $cartItems = Cart::with('product')->where('user_id', $user->id)->get();

        if ($cartItems->isEmpty()) {
            return redirect('/cart')->with('error', 'Your cart is empty.');
        }

        // 3. Calculate total price and check stock
        $total = 0;
        foreach ($cartItems as $item) {
            if ($item->quantity > $item->product->stock) {
                return redirect('/cart')->with('error', 'Not enough stock for ' . $item->product->name);
            }
            $total += $item->product->price * $item->quantity;
        }

        // 4. Create order
        $order = Order::create([
            'user_id' => $user->id,
            'total_price' => $total,
            'status' => 'pending',
        ]);

        // 5. Store order items & decrement stock
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);

            // Decrement stock
            $product = $item->product;
            $product->stock -= $item->quantity;
            $product->save();
        }

        // 6. Clear cart
        Cart::where('user_id', $user->id)->delete();

        // 7. Redirect
        return redirect('/')->with('success', 'Order placed successfully!');
    }

    public function index() {
        $orders = Order::where('user_id', auth()->id())
                        ->with('items.product')
                        ->latest()
                        ->get();

        return view('orders.index', compact('orders'));
    }

    public function adminIndex() {
        $orders = Order::with('user', 'items.product')
                        ->latest()
                        ->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $order->status = $request->status;
        $order->save();

        return back();
    }   
}
