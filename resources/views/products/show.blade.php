@extends('layouts.main')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <!-- Breadcrumb -->
    <nav class="flex mb-8" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="/" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-pink-600 transition-colors">
                    Home
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                    </svg>
                    <a href="/category/{{ $product->category_id }}" class="ms-1 text-sm font-medium text-gray-500 hover:text-pink-600 md:ms-2 transition-colors">{{ $product->category->name ?? 'Category' }}</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center">
                    <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                    </svg>
                    <span class="ms-1 text-sm font-medium text-gray-800 md:ms-2">{{ $product->name }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Product Details Section -->
    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden mb-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-0">
            <!-- Product Image -->
            <div class="relative w-full h-full min-h-[400px] bg-gray-50 flex items-center justify-center border-b md:border-b-0 md:border-r border-gray-100 p-8">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-auto object-contain rounded-2xl shadow-sm max-h-[600px] hover:scale-105 transition-transform duration-500 cursor-zoom-in">
                @else
                    <div class="text-gray-400 text-lg font-medium">No Image Available</div>
                @endif
                
                @if($product->stock <= 0)
                    <div class="absolute top-6 left-6 bg-red-500 text-white px-4 py-1.5 rounded-full text-sm font-bold shadow-lg">
                        Out of Stock
                    </div>
                @endif
            </div>

            <!-- Product Info -->
            <div class="p-8 md:p-12 flex flex-col justify-center">
                <div class="mb-4">
                    <span class="inline-block px-3 py-1 bg-pink-50 text-pink-600 rounded-full text-xs font-bold uppercase tracking-wider mb-4 border border-pink-100">
                        {{ $product->category->name ?? 'Gift' }}
                    </span>
                    <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 mb-4 tracking-tight leading-tight">{{ $product->name }}</h1>
                    
                    <div class="text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-pink-600 to-violet-600 mb-6">
                        ₹{{ number_format($product->price, 2) }}
                    </div>
                </div>

                <div class="prose prose-pink text-gray-600 mb-10 text-lg leading-relaxed border-t border-gray-100 pt-6">
                    {{ $product->description }}
                </div>

                <!-- Action Buttons -->
                @auth
                    @if(!auth()->user()->is_admin)
                        <div class="flex flex-col sm:flex-row gap-4 mt-auto">
                            <!-- Add to Cart -->
                            <form action="/cart/add/{{ $product->id }}" method="POST" class="flex-1">
                                @csrf
                                <button type="submit" @if($product->stock <= 0) disabled @endif
                                    class="w-full py-4 rounded-xl font-bold text-lg transition-all shadow-md flex items-center justify-center gap-2 {{ $product->stock > 0 ? 'bg-white border-2 border-pink-500 text-pink-600 hover:bg-pink-50' : 'bg-gray-100 border-2 border-gray-200 text-gray-400 cursor-not-allowed shadow-none' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                    {{ $product->stock > 0 ? 'Add to Cart' : 'Out of Stock' }}
                                </button>
                            </form>

                            <!-- Buy Now -->
                            <form action="/cart/add/{{ $product->id }}" method="POST" class="flex-1">
                                @csrf
                                <input type="hidden" name="buy_now" value="1">
                                <button type="submit" @if($product->stock <= 0) disabled @endif
                                    class="w-full py-4 rounded-xl font-bold text-lg transition-all shadow-lg flex items-center justify-center gap-2 {{ $product->stock > 0 ? 'bg-gradient-to-r from-pink-500 to-violet-500 text-white hover:shadow-xl hover:opacity-90 transform hover:-translate-y-0.5' : 'bg-gray-200 text-gray-500 cursor-not-allowed shadow-none' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                    Buy Now
                                </button>
                            </form>
                        </div>
                        <p class="text-sm text-gray-400 mt-4 text-center">Secure checkout powered by GiftSwift</p>
                    @else
                        <div class="p-4 bg-blue-50 text-blue-700 rounded-xl border border-blue-200">
                            <strong>Admin Note:</strong> You are viewing this page as an Admin. Purchasing is disabled for admin accounts.
                            <div class="mt-4 flex gap-4">
                                <a href="/products/{{ $product->id }}/edit" class="bg-white text-blue-600 px-4 py-2 rounded shadow-sm border border-blue-100 hover:bg-blue-100 font-semibold text-sm">Edit Product</a>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="p-6 bg-gray-50 rounded-2xl border border-gray-100 text-center">
                        <p class="text-gray-600 mb-4 font-medium">Please log in to add items to your cart and make a purchase.</p>
                        <a href="{{ route('login') }}" class="inline-block bg-gradient-to-r from-pink-500 to-violet-500 text-white px-8 py-3 rounded-full font-bold shadow-md hover:shadow-lg transition-all">Log In / Register</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    <!-- Similar Products Section -->
    @if($similarProducts->count() > 0)
    <div>
        <h2 class="text-2xl font-extrabold text-gray-900 mb-8 border-b border-gray-200 pb-4">You might also like</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($similarProducts as $similar)
            <a href="/product/{{ $similar->id }}" class="group bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-xl hover:shadow-pink-100/50 transition-all duration-300 flex flex-col cursor-pointer">
                <!-- Image -->
                <div class="relative w-full aspect-[4/3] bg-gray-50 overflow-hidden">
                    @if($similar->image)
                        <img src="{{ asset('storage/' . $similar->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @endif
                    <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-bold text-gray-900 shadow-sm">
                        ₹{{ number_format($similar->price, 2) }}
                    </div>
                </div>
                <!-- Content -->
                <div class="p-5 flex flex-col flex-grow">
                    <h4 class="text-md font-bold text-gray-900 mb-1 leading-tight group-hover:text-pink-600 transition-colors">
                        {{ $similar->name }}
                    </h4>
                    <p class="text-xs text-gray-500 line-clamp-1">{{ $similar->description }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>

@endsection
