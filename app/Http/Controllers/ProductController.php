<?php

/**
 * ProductController.php - Controller voor productbeheer
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Controller klasse voor CRUD-operaties op producten (medewerker)
 */
class ProductController extends Controller
{
    /**
     * Toon een overzicht van alle producten met categorie
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $products = Product::with('category')->get();

        return view('employee.products.index', compact('products'));
    }

    /**
     * Toon het formulier om een nieuw product aan te maken
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function create()
    {
        $categories = Category::all();

        // Controleer of er categorieën bestaan
        if ($categories->isEmpty())
        {
            return redirect()->route('employee.products.index')
                ->with('error', 'Voeg eerst een categorie toe');
        }

        return view('employee.products.create', compact('categories'));
    }

    /**
     * Sla een nieuw product op in de database
     *
     * @param Request $request Het HTTP-verzoek met productgegevens
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Valideer invoer
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0.01|max:9999.99',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'available' => 'sometimes|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image_url' => 'nullable|url|max:500',
        ]);

        // Strip HTML-tags ter bescherming tegen XSS
        $productName = strip_tags($request->name);
        $productDescription = $request->description ? strip_tags($request->description) : null;

        // Verwerk afbeelding upload of URL
        $imagePath = null;
        if ($request->hasFile('image'))
        {
            $imagePath = $request->file('image')->store('products', 'public');
        }
        elseif ($request->filled('image_url'))
        {
            $imagePath = $request->image_url;
        }

        // Maak product aan
        Product::create([
            'available' => $request->boolean('available', true),
            'name' => $productName,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'description' => $productDescription,
            'image' => $imagePath,
        ]);

        return redirect()->route('employee.products.index')->with('success', 'Product toegevoegd');
    }

    /**
     * Toon het bewerkformulier voor een bestaand product
     *
     * @param Product $product Het te bewerken product
     * @return \Illuminate\View\View
     */
    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('employee.products.edit', compact('product', 'categories'));
    }

    /**
     * Werk een bestaand product bij in de database
     *
     * @param Request $request Het HTTP-verzoek met nieuwe productgegevens
     * @param Product $product Het te bewerken product
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Product $product)
    {
        // Valideer invoer
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0.01|max:9999.99',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'available' => 'sometimes|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image_url' => 'nullable|url|max:500',
        ]);

        // Strip HTML-tags ter bescherming tegen XSS
        $productName = strip_tags($request->name);
        $productDescription = $request->description ? strip_tags($request->description) : null;

        $imagePath = $product->image;

        // Verwijder afbeelding als dat gevraagd wordt
        if ($request->has('remove_image') && $request->remove_image)
        {
            if ($product->image && !$product->isExternalImage())
            {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = null;
        }

        // Verwerk nieuwe afbeelding upload
        if ($request->hasFile('image'))
        {
            // Verwijder oude afbeelding als die lokaal is
            if ($product->image && !$product->isExternalImage())
            {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }
        elseif ($request->filled('image_url') && $request->image_url !== $product->image)
        {
            // Verwijder oude lokale afbeelding bij nieuwe URL
            if ($product->image && !$product->isExternalImage())
            {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->image_url;
        }

        // Werk product bij
        $product->update([
            'available' => $request->boolean('available', $product->available),
            'name' => $productName,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'description' => $productDescription,
            'image' => $imagePath,
        ]);

        return redirect()->route('employee.products.index')->with('success', 'Product bijgewerkt');
    }

    /**
     * Verwijder een product en de bijbehorende afbeelding
     *
     * @param Product $product Het te verwijderen product
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Product $product)
    {
        // Verwijder lokale afbeelding als die bestaat
        if ($product->image && !$product->isExternalImage())
        {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('employee.products.index')->with('success', 'Product verwijderd');
    }
}
