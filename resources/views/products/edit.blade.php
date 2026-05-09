@extends('layouts.main')

@section('content')

<div class="max-w-3xl mx-auto py-10 px-4">

    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        ✏️ Edit Product
    </h2>

    <div class="bg-white shadow-md rounded-xl p-6 border border-pink-100">

        <form action="/products/{{ $product->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Name</label>
                <input type="text" name="name" value="{{ $product->name }}"
                    class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-400">
            </div>

            <!-- Category -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Category</label>
                <select name="category_id"
                    class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-400">
                    
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ $product->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <!-- Price -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Price</label>
                <input type="text" name="price" value="{{ $product->price }}"
                    class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-400">
            </div>

            <!-- Stock -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Stock Quantity</label>
                <input type="number" name="stock" value="{{ $product->stock }}"
                    class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-400">
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Description</label>
                <textarea name="description" rows="3"
                    class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-400">{{ $product->description }}</textarea>
            </div>

            <!-- Image -->
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-1">Upload Image</label>
                <input type="file" name="image"
                    class="w-full border rounded-md px-3 py-2">
            </div>

            <!-- Submit -->
            <div class="flex justify-end">
                <button type="submit"
                    class="bg-pink-500 text-white px-6 py-2 rounded-lg hover:bg-pink-600 shadow">
                    Update Product
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
