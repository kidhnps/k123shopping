<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            // Upload image to public/products folder for simplicity in this setup
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('products'), $imageName);
            $validated['image'] = 'products/' . $imageName;
        }

        $validated['status'] = $request->has('status'); // Checkbox handing

        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', '商品上架成功');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists and not dummy
            if ($product->image && file_exists(public_path($product->image)) && strpos($product->image, 'dummy') === false) {
                 @unlink(public_path($product->image));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('products'), $imageName);
            $validated['image'] = 'products/' . $imageName;
        }

        $validated['status'] = $request->has('status');

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', '商品更新成功');
    }

    public function destroy(Product $product)
    {
         if ($product->image && file_exists(public_path($product->image)) && strpos($product->image, 'dummy') === false) {
             @unlink(public_path($product->image));
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', '商品已刪除');
    }
}
