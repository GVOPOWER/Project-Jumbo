<?php

/**
 * DiscountController.php - Controller voor kortingsbeheer
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

namespace App\Http\Controllers;

use App\Models\Discount;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Controller klasse voor CRUD-operaties op kortingen (medewerker)
 */
class DiscountController extends Controller
{
    /**
     * Toon een overzicht van alle kortingen met gekoppeld product
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $discounts = Discount::with('product')->orderBy('created_at', 'desc')->get();

        return view('employee.discounts.index', compact('discounts'));
    }

    /**
     * Toon het formulier om een nieuwe korting aan te maken
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $products = Product::orderBy('name')->get();
        $discountTypes = Discount::discountTypes();

        return view('employee.discounts.create', compact('products', 'discountTypes'));
    }

    /**
     * Sla een nieuwe korting op in de database
     *
     * @param Request $request Het HTTP-verzoek met kortingsgegevens
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Valideer invoer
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

        // Bereken de kortingsprijs
        $discountPrice = $this->calculateDiscountPrice(
            $originalPrice,
            $request->discount_type,
            $request->discount_value
        );

        // Verwerk afbeelding upload of URL
        $imagePath = null;
        if ($request->hasFile('image'))
        {
            $imagePath = $request->file('image')->store('discounts', 'public');
        }
        elseif ($request->filled('image_url'))
        {
            $imagePath = $request->image_url;
        }

        // Genereer kortingslabel
        $label = $this->getDiscountLabel($request->discount_type, $request->discount_value);

        // Maak korting aan in database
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

    /**
     * Toon het bewerkformulier voor een bestaande korting
     *
     * @param Discount $discount De te bewerken korting
     * @return \Illuminate\View\View
     */
    public function edit(Discount $discount)
    {
        $products = Product::orderBy('name')->get();
        $discountTypes = Discount::discountTypes();

        return view('employee.discounts.edit', compact('discount', 'products', 'discountTypes'));
    }

    /**
     * Werk een bestaande korting bij in de database
     *
     * @param Request $request Het HTTP-verzoek met nieuwe kortingsgegevens
     * @param Discount $discount De te bewerken korting
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Discount $discount)
    {
        // Valideer invoer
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

        // Bereken de nieuwe kortingsprijs
        $discountPrice = $this->calculateDiscountPrice(
            $originalPrice,
            $request->discount_type,
            $request->discount_value
        );

        $imagePath = $discount->image;

        // Verwerk nieuwe afbeelding upload
        if ($request->hasFile('image'))
        {
            // Verwijder oude lokale afbeelding
            if ($discount->image && !$discount->isExternalImage())
            {
                Storage::disk('public')->delete($discount->image);
            }
            $imagePath = $request->file('image')->store('discounts', 'public');
        }
        elseif ($request->filled('image_url') && $request->image_url !== $discount->image)
        {
            // Verwijder oude lokale afbeelding bij nieuwe URL
            if ($discount->image && !$discount->isExternalImage())
            {
                Storage::disk('public')->delete($discount->image);
            }
            $imagePath = $request->image_url;
        }

        // Genereer nieuw kortingslabel
        $label = $this->getDiscountLabel($request->discount_type, $request->discount_value);

        // Werk korting bij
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

    /**
     * Verwijder een korting en de bijbehorende lokale afbeelding
     *
     * @param Discount $discount De te verwijderen korting
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Discount $discount)
    {
        // Verwijder lokale afbeelding als die bestaat
        if ($discount->image && !$discount->isExternalImage())
        {
            Storage::disk('public')->delete($discount->image);
        }

        $discount->delete();

        return redirect()->route('employee.discounts.index')->with('success', 'Korting verwijderd');
    }

    /**
     * Bereken de kortingsprijs op basis van type en waarde
     *
     * @param float $originalPrice De originele prijs
     * @param string $type Het type korting
     * @param float|null $value De kortingswaarde
     * @return float De berekende kortingsprijs
     */
    private function calculateDiscountPrice(float $originalPrice, string $type, ?float $value): float
    {
        return match($type)
        {
            'percentage' => $originalPrice * (1 - (($value ?? 0) / 100)),
            'fixed' => max(0, $originalPrice - ($value ?? 0)),
            default => $originalPrice,
        };
    }

    /**
     * Genereer een leesbaar label voor het type korting
     *
     * @param string $type Het type korting
     * @param float|null $value De kortingswaarde
     * @return string Het kortingslabel
     */
    private function getDiscountLabel(string $type, ?float $value): string
    {
        return match($type)
        {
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
