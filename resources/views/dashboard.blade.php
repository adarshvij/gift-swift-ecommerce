<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-pink-500 to-pink-400 p-4 rounded-lg text-white shadow">
            <h2 class="text-2xl font-bold">
                🎁 Welcome to GiftSwift
            </h2>
            <p class="text-sm mt-1">Deliver happiness in minutes 💝</p>
        </div>
    </x-slot>

    <div class="py-12 bg-pink-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- 🔹 Navigation Section -->
            <div class="bg-white shadow-md rounded-xl p-6 border border-pink-100">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    Navigation
                </h3>

                <!-- Main Actions -->
                <div class="mt-4 flex flex-wrap gap-3">
                    <a href="/products"
                       class="px-4 py-2 text-sm bg-pink-500 text-white rounded-md hover:bg-pink-600 transition">
                        View Products
                    </a>

                    @if(auth()->user()->is_admin)
                        <a href="/products/create"
                           class="px-4 py-2 text-sm bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition shadow">
                            Add Product
                        </a>

                        <a href="/admin/orders"
                           class="px-4 py-2 text-sm bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition shadow"> 
                            Manage Orders
                        </a>
                    @endif
                </div>
            </div>

            <!-- Featured Products -->
            <div class="bg-white rounded-xl shadow-md p-6 border border-pink-100 hover:shadow-lg transition">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    Featured Products
                </h3>

                <div class="mt-6 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">

                    @foreach($products as $product)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition border border-pink-100">

                            <!-- Image -->
                            <div class="w-full h-40 overflow-hidden">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                    class="w-full h-full object-cover hover:scale-105 transition duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">
                                        No Image
                                    </div>
                                @endif
                            </div>

                            <!-- Content -->
                            <div class="p-4">
                            <h4 class="text-sm font-semibold text-gray-800 truncate">
                                    {{ $product->name }}
                                </h4>

                                <p class="text-pink-500 font-bold mt-1">
                                    ₹{{ $product->price }}
                                </p>
                                <form action="/cart/add/{{ $product->id }}" method="POST" class="mt-3">
                                    @csrf
                                    <button class="w-full bg-pink-500 text-white py-1 rounded-md hover:bg-pink-600">
                                        Add to Cart
                                    </button>
                                </form>
                            </div>

                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</x-app-layout>