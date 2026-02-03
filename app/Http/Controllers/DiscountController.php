<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DiscountController extends Controller
{
    public function index()
    {
        $discounts = Discount::with('product')->orderBy('created_at', 'desc')->get();
        return view('employee.discounts.index', compact('discounts'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        $discountTypes = Discount::discountTypes();
        return view('employee.discounts.create', compact('products', 'discountTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'name' => 'nullable|string|max:255',
            'discount_type' => 'required|string',
            'discount_value' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'original_price' => 'nullable|numeric|min:0.01',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image_url' => 'nullable|url|max:500',
            'valid_until' => 'nullable|date',
        ]);

        $product = $request->product_id ? Product::find($request->product_id) : null;
        
        $originalPrice = $request->original_price ?? ($product?->price ?? 0);
        
        $discountPrice = $this->calculateDiscountPrice(
            $originalPrice,
            $request->discount_type,
            $request->discount_value
        );

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('discounts', 'public');
        } elseif ($request->filled('image_url')) {
            $imagePath = $request->image_url;
        }

        $label = $this->getDiscountLabel($request->discount_type, $request->discount_value);

        Discount::create([
            'product_id' => $request->product_id,
            'name' => $request->name ?? $product?->name,
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'label' => $label,
            'description' => $request->description ? strip_tags($request->description) : $product?->description,
            'original_price' => $originalPrice,
            'discount_price' => $discountPrice,
            'discount_percentage' => $label,
            'image' => $imagePath,
            'valid_until' => $request->valid_until,
            'active' => $request->has('active'),
        ]);

        return redirect()->route('employee.discounts.index')->with('success', 'Korting toegevoegd');
    }

    public function edit(Discount $discount)
    {
        $products = Product::orderBy('name')->get();
        $discountTypes = Discount::discountTypes();
        return view('employee.discounts.edit', compact('discount', 'products', 'discountTypes'));
    }

    public function update(Request $request, Discount $discount)
    {
        $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'name' => 'nullable|string|max:255',
            'discount_type' => 'required|string',
            'discount_value' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'original_price' => 'nullable|numeric|min:0.01',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image_url' => 'nullable|url|max:500',
            'valid_until' => 'nullable|date',
        ]);

        $product = $request->product_id ? Product::find($request->product_id) : null;
        
        $originalPrice = $request->original_price ?? ($product?->price ?? $discount->original_price);
        
        $discountPrice = $this->calculateDiscountPrice(
            $originalPrice,
            $request->discount_type,
            $request->discount_value
        );

        $imagePath = $discount->image;

        if ($request->hasFile('image')) {
            if ($discount->image && !$discount->isExternalImage()) {
                Storage::disk('public')->delete($discount->image);
            }
            $imagePath = $request->file('image')->store('discounts', 'public');
        } elseif ($request->filled('image_url') && $request->image_url !== $discount->image) {
            if ($discount->image && !$discount->isExternalImage()) {
                Storage::disk('public')->delete($discount->image);
            }
            $imagePath = $request->image_url;
        }

        $label = $this->getDiscountLabel($request->discount_type, $request->discount_value);

        $discount->update([
            'product_id' => $request->product_id,
            'name' => $request->name ?? $product?->name ?? $discount->name,
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'label' => $label,
            'description' => $request->description ? strip_tags($request->description) : $product?->description,
            'original_price' => $originalPrice,
            'discount_price' => $discountPrice,
            'discount_percentage' => $label,
            'image' => $imagePath,
            'valid_until' => $request->valid_until,
            'active' => $request->has('active'),
        ]);

        return redirect()->route('employee.discounts.index')->with('success', 'Korting bijgewerkt');
    }

    public function destroy(Discount $discount)
    {
        if ($discount->image && !$discount->isExternalImage()) {
            Storage::disk('public')->delete($discount->image);
        }
        $discount->delete();
        return redirect()->route('employee.discounts.index')->with('success', 'Korting verwijderd');
    }

    private function calculateDiscountPrice(float $originalPrice, string $type, ?float $value): float
    {
        return match($type) {
            'percentage' => $originalPrice * (1 - (($value ?? 0) / 100)),
            'fixed' => max(0, $originalPrice - ($value ?? 0)),
            default => $originalPrice,
        };
    }

    private function getDiscountLabel(string $type, ?float $value): string
    {
        return match($type) {
            'percentage' => "-{$value}%",
            'fixed' => "-EUR " . number_format($value ?? 0, 2, ',', '.'),
            '1+1' => '1+1 GRATIS',
            '2e_helft' => '2e HALVE PRIJS',
            '2e_gratis' => '2e GRATIS',
            '3_halen_2_betalen' => '3 HALEN 2 BETALEN',
            default => '',
        };
    }
}
