@extends('layouts.main')

@section('content')

    <!-- HERO SECTION -->
    <div class="relative overflow-hidden bg-white mb-12 border-b border-gray-100">
        <div class="absolute inset-0 bg-gradient-to-br from-pink-50 to-violet-50 opacity-50"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10 text-center">
            <h1 class="text-5xl md:text-6xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-pink-600 to-violet-600 mb-6 tracking-tight">
                Gifts that speak louder than words
            </h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto font-medium">
                Discover our curated collection of premium gifts for your loved ones. Delivered with care and a touch of magic. ✨
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        <!-- CATEGORIES -->
        <div class="mb-12">
            <div class="flex flex-nowrap overflow-x-auto gap-4 pb-4 scrollbar-hide -mx-4 px-4 sm:mx-0 sm:px-0">
                <a href="/" class="flex-shrink-0 bg-white border {{ request()->is('category/*') ? 'border-gray-200 text-gray-600' : 'border-pink-500 text-pink-600 shadow-md shadow-pink-100' }} px-6 py-3 rounded-full font-semibold hover:border-pink-500 hover:text-pink-600 transition-all">
                    All
                </a>
                @foreach($categories as $category)
                    <a href="/category/{{ $category->id }}"
                    class="flex-shrink-0 bg-white border {{ request()->is('category/'.$category->id) ? 'border-pink-500 text-pink-600 shadow-md shadow-pink-100' : 'border-gray-200 text-gray-600' }} px-6 py-3 rounded-full font-semibold hover:border-pink-500 hover:text-pink-600 transition-all">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>

        @auth
        @if(auth()->user()->is_admin)
        <div class="flex gap-4 mb-8">
            <a href="/products/create" class="bg-white border-2 border-dashed border-pink-300 text-pink-600 px-6 py-3 rounded-xl font-semibold hover:bg-pink-50 transition-colors flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" /></svg>
                Add Product
            </a>
            <a href="/admin/orders" class="bg-gray-900 text-white px-6 py-3 rounded-xl font-semibold hover:bg-gray-800 transition-colors flex items-center gap-2 shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z" /><path fill-rule="evenodd" d="M3 8h14v7a2 2 0 01-2 2H5a2 2 0 01-2-2V8zm5 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" clip-rule="evenodd" /></svg>
                Manage Orders
            </a>
        </div>
        @endif
        @endauth

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach($products as $product)
            <div class="group bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-2xl hover:shadow-pink-100/50 transition-all duration-300 flex flex-col">
                <!-- Image -->
                <a href="/product/{{ $product->id }}" class="relative w-full aspect-[4/3] bg-gray-50 overflow-hidden block">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-300 font-medium bg-gray-100">
                            No Image
                        </div>
                    @endif
                    <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-bold text-gray-900 shadow-sm">
                        ₹{{ number_format($product->price, 2) }}
                    </div>
                </a>

                <!-- Content -->
                <div class="p-6 flex flex-col flex-grow">
                    <div class="mb-2 flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-pink-500">{{ $product->category->name ?? 'Gift' }}</span>
                        @if($product->stock <= 0)
                            <span class="text-xs font-bold text-red-500 bg-red-50 px-2 py-1 rounded">Out of Stock</span>
                        @endif
                    </div>
                    
                    <a href="/product/{{ $product->id }}" class="hover:text-pink-600 transition-colors block mb-2">
                        <h4 class="text-lg font-bold text-gray-900 leading-tight">
                            {{ $product->name }}
                        </h4>
                    </a>
                    
                    <p class="text-sm text-gray-500 mb-6 flex-grow line-clamp-2">
                        {{ $product->description }}
                    </p>

                    <!-- Add to Cart (ONLY USER) -->
                    @auth
                        @if(!auth()->user()->is_admin)
                            <form action="/cart/add/{{ $product->id }}" method="POST" class="mt-auto">
                                @csrf
                                <button type="submit" @if($product->stock <= 0) disabled @endif
                                    class="w-full py-3 rounded-xl font-bold text-sm transition-all shadow-md {{ $product->stock > 0 ? 'bg-gradient-to-r from-pink-500 to-violet-500 text-white hover:shadow-lg hover:opacity-90 transform hover:-translate-y-0.5' : 'bg-gray-100 text-gray-400 cursor-not-allowed shadow-none' }}">
                                    {{ $product->stock > 0 ? 'Add to Cart' : 'Out of Stock' }}
                                </button>
                            </form>
                        @endif
                    @endauth

                    <!-- ADMIN ACTIONS -->
                    @auth
                    @if(auth()->user()->is_admin)
                        <div class="mt-auto grid grid-cols-2 gap-2 border-t border-gray-100 pt-4">
                            <a href="/products/{{ $product->id }}/edit" class="flex justify-center items-center py-2 text-sm font-semibold text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                                Edit
                            </a>
                            <form action="/products/{{ $product->id }}" method="POST" class="w-full">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure?')" class="w-full flex justify-center items-center py-2 text-sm font-semibold text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                                    Delete
                                </button>
                            </form>
                        </div>
                    @endif
                    @endauth
                </div>
            </div>
            @endforeach
        </div>
        
        @if($products->isEmpty())
            <div class="text-center py-20 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                <p class="text-lg text-gray-500 font-medium">No products found in this category. 😔</p>
                <a href="/" class="inline-block mt-4 text-pink-500 font-bold hover:underline">View all products</a>
            </div>
        @endif
    </div>
@endsection