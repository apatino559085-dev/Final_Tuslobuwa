<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display the admin product management page.
     */
    public function index()
    {
        $menuItems = Product::orderBy('type')->orderBy('name')->get();
        $dishTypes = Product::dishTypes();
        return view('admin.menu', compact('menuItems', 'dishTypes'));
    }

    /**
     * Store a new product.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'type' => 'required|string|in:' . implode(',', array_keys(Product::dishTypes())),
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('dishes', 'public');
        }

        Product::create($data);
        return back()->with('success', 'Product added successfully!');
    }

    /**
     * Update an existing product.
     */
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'type' => 'required|string|in:' . implode(',', array_keys(Product::dishTypes())),
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('dishes', 'public');
        }

        $product->update($data);
        return back()->with('success', 'Product updated successfully!');
    }

    /**
     * Toggle product availability (available / unavailable).
     */
    public function toggleAvailability(Product $product)
    {
        $product->update(['is_available' => !$product->is_available]);
        $status = $product->is_available ? 'available' : 'unavailable';
        return back()->with('success', "Product marked as {$status}!");
    }

    /**
     * Delete a product and its image.
     */
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return back()->with('success', 'Product deleted!');
    }
}
