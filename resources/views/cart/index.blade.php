@extends('layouts.main')

@section('content')
<div class="max-w-5xl mx-auto py-12 px-4 sm:px-6 lg:px-8">

    <div class="flex items-center gap-3 mb-8">
        <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Your Shopping Cart</h2>
        <span class="bg-pink-100 text-pink-600 py-1 px-3 rounded-full text-sm font-bold">{{ $cartItems->count() }} items</span>
    </div>

    @if($cartItems->count() > 0)
    
        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Items List -->
            <div class="w-full lg:w-2/3 space-y-4">
                @foreach($cartItems as $item)
                    <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100 flex flex-col sm:flex-row items-center gap-6 hover:shadow-md transition-shadow">
                        
                        <!-- Image -->
                        <div class="w-24 h-24 flex-shrink-0 bg-gray-50 rounded-xl overflow-hidden border border-gray-100">
                            @if($item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-300 text-xs font-medium">No Image</div>
                            @endif
                        </div>

                        <!-- Product Info -->
                        <div class="flex-grow text-center sm:text-left">
                            <h3 class="font-bold text-gray-900 text-lg mb-1">{{ $item->product->name }}</h3>
                            <p class="text-sm text-gray-500 line-clamp-1 mb-2">{{ $item->product->description }}</p>
                            <div class="text-pink-500 font-bold">₹{{ number_format($item->product->price, 2) }}</div>
                        </div>

                        <!-- Quantity Controls -->
                        <div class="flex items-center gap-3 bg-gray-50 p-2 rounded-xl border border-gray-100">
                            <button onclick="updateQuantity({{ $item->id }}, 'decrease')"
                                class="w-8 h-8 flex items-center justify-center bg-white rounded-lg shadow-sm hover:text-pink-500 hover:shadow transition-all text-gray-600 font-medium">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" /></svg>
                            </button>
                            <span id="qty-{{ $item->id }}" class="w-8 text-center font-bold text-gray-900">
                                {{ $item->quantity }}
                            </span>
                            <button onclick="updateQuantity({{ $item->id }}, 'increase')"
                                class="w-8 h-8 flex items-center justify-center bg-white rounded-lg shadow-sm hover:text-pink-500 hover:shadow transition-all text-gray-600 font-medium">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                            </button>
                        </div>

                        <!-- Total & Remove -->
                        <div class="flex sm:flex-col items-center sm:items-end justify-between sm:justify-center w-full sm:w-auto gap-4 sm:gap-2">
                            <div class="text-lg font-bold text-gray-900">
                                ₹<span id="price-{{ $item->id }}">{{ number_format($item->product->price * $item->quantity, 2) }}</span>
                            </div>
                            <form action="/cart/remove/{{ $item->id }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-gray-400 hover:text-red-500 flex items-center gap-1 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    Remove
                                </button>
                            </form>
                        </div>

                    </div>
                @endforeach
            </div>

            <!-- Summary -->
            <div class="w-full lg:w-1/3">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-28">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 pb-4 border-b border-gray-100">Order Summary</h3>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span class="font-medium text-gray-900">₹<span id="cart-subtotal">{{ number_format($cartItems->sum(fn($item) => $item->product->price * $item->quantity), 2) }}</span></span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Shipping</span>
                            <span class="font-medium text-green-500">Free</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mb-6 pt-4 border-t border-gray-100">
                        <span class="text-base font-bold text-gray-900">Total</span>
                        <span class="text-2xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-violet-500">
                            ₹<span id="cart-total">{{ number_format($cartItems->sum(fn($item) => $item->product->price * $item->quantity), 2) }}</span>
                        </span>
                    </div>

                    <form action="/place-order" method="POST">
                        @csrf
                        <button class="w-full bg-gradient-to-r from-pink-500 to-violet-500 text-white font-bold py-4 rounded-xl shadow-md hover:shadow-lg hover:opacity-90 transition-all transform hover:-translate-y-0.5 flex justify-center items-center gap-2">
                            Proceed to Checkout
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                        </button>
                    </form>
                    
                    <div class="mt-4 flex items-center justify-center gap-2 text-sm text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                        Secure Checkout
                    </div>
                </div>
            </div>

        </div>

    @else
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center max-w-2xl mx-auto mt-8">
            <div class="w-24 h-24 bg-pink-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-pink-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Your cart is empty</h3>
            <p class="text-gray-500 mb-8 max-w-md mx-auto">Looks like you haven't added any gifts to your cart yet. Discover our amazing collection!</p>
            <a href="/" class="inline-flex items-center justify-center px-8 py-3 bg-gray-900 text-white font-bold rounded-xl hover:bg-gray-800 transition-colors shadow-sm gap-2">
                Start Shopping
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
            </a>
        </div>
    @endif

</div>
@endsection