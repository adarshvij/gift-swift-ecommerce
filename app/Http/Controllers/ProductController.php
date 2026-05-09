<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;    

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $categories = Category::all();
        return view('products.index', compact('products','categories'));
    }

    public function create() {
        if(!auth()->user()->is_admin) {
            abort(403);
        }
        $categories = Category::all();
        return view('products.create',compact('categories'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }
        Product::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'image' => $imagePath,
            'category_id' => $validated['category_id'],
        ]);
        return redirect('/products')->with('success', 'Product created successfully.');
    }

    public function edit($id) {
        if(!auth()->user()->is_admin) {
            abort(403);
        }
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('products.edit', compact('product','categories'));
    }

    public function update(Request $request, $id) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product = Product::findOrFail($id);

        $product->name = $validated['name'];
        $product->description = $validated['description'];
        $product->price = $validated['price'];
        $product->stock = $validated['stock'];
        $product->category_id = $validated['category_id'];
        
        if ($request->hasFile('image')) {
            // Store old image path
            $oldImagePath = $product->image;

            // Upload new image
            $path = $request->file('image')->store('products', 'public');
            $product->image = $path;

            // Delete old image
            if ($oldImagePath && \Storage::disk('public')->exists($oldImagePath)) {
                \Storage::disk('public')->delete($oldImagePath);
            }
        }

        $product->save();
        return redirect('/products')->with('success', 'Product updated successfully.');
    }
    public function destroy($id) {
        if(!auth()->user()->is_admin) {
            abort(403);
        }
        $product = Product::findOrFail($id);

        // Delete image if exists
        if ($product->image && \Storage::disk('public')->exists($product->image)) {
            \Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        return redirect('/products');
    }

    public function showByCategory($id)
    {
        $products = Product::where('category_id', $id)->get();
        $categories = Category::all();

        return view('products.index', compact('products','categories'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        
        // Fetch similar products (same category, excluding the current product, limit to 4)
        $similarProducts = Product::where('category_id', $product->category_id)
                                  ->where('id', '!=', $product->id)
                                  ->inRandomOrder()
                                  ->take(4)
                                  ->get();

        return view('products.show', compact('product', 'similarProducts'));
    }
};

