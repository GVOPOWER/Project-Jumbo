<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();

        return view('employee.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();

        if ($categories->isEmpty()) {
            return redirect()->route('employee.products.index')
                ->with('error', 'Voeg eerst een categorie toe');
        }

        return view('employee.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0.01|max:9999.99',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image_url' => 'nullable|url|max:500',
        ]);

        $name = strip_tags($request->name);
        $description = $request->description ? strip_tags($request->description) : null;

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->image_url;
        }

        Product::create([
            'name' => $name,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'description' => $description,
            'image' => $imagePath,
        ]);

        return redirect()->route('employee.products.index')->with('success', 'Product toegevoegd');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('employee.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0.01|max:9999.99',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image_url' => 'nullable|url|max:500',
        ]);

        $name = strip_tags($request->name);
        $description = $request->description ? strip_tags($request->description) : null;

        $imagePath = $product->image;

        if ($request->has('remove_image') && $request->remove_image) {
            if ($product->image && !$product->isExternalImage()) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            if ($product->image && !$product->isExternalImage()) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        } elseif ($request->filled('image_url') && $request->image_url !== $product->image) {
            if ($product->image && !$product->isExternalImage()) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->image_url;
        }

        $product->update([
            'name' => $name,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'description' => $description,
            'image' => $imagePath,
        ]);

        return redirect()->route('employee.products.index')->with('success', 'Product bijgewerkt');
    }

    public function destroy(Product $product)
    {
        if ($product->image && !$product->isExternalImage()) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('employee.products.index')->with('success', 'Product verwijderd');
    }
}
