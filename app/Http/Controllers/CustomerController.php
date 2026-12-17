<?php

/**
 * CustomerController.php - Controller voor de klant-zijde van de webshop
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Discount;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;

/**
 * Controller klasse voor klantfunctionaliteit: producten bekijken, winkelwagen en bestellen
 */
class CustomerController extends Controller
{
    /**
     * Toon de productenpagina met categorieën, sortering en kortingen
     *
     * @param Request $request Het HTTP-verzoek met optionele filters
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Tel alleen het aanbod dat de klant in de lijst kan zien.
        $categories = Category::withCount([
            'products' => fn ($query) => $query->where('available', true),
        ])->get();
        $selectedCategory = $request->get('category');

        // Haal beschikbare producten op met categorie
        $query = Product::with('category')->where('available', true);

        // Filter op geselecteerde categorie
        if ($selectedCategory)
        {
            $query->where('category_id', $selectedCategory);
        }

        // Sorteer producten op basis van keuze
        switch ($request->get('sort'))
        {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(20);
        $cart = session('cart', []);

        // Haal actieve kortingen op, geïndexeerd op product_id
        $discounts = Discount::where('active', true)
            ->whereNotNull('product_id')
            ->get()
            ->keyBy('product_id');

        return view('customer.index', compact('products', 'categories', 'selectedCategory', 'cart', 'discounts'));
    }

    /**
     * Voeg een product toe aan de winkelwagen
     *
     * @param Request $request Het HTTP-verzoek
     * @param Product $product Het product om toe te voegen
     * @return \Illuminate\Http\RedirectResponse
     */
    public function addToCart(Request $request, Product $product)
    {
        $cart = session('cart', []);

        // Verhoog aantal als product al in winkelwagen zit
        if (isset($cart[$product->id]))
        {
            $cart[$product->id]['quantity']++;
        }
        else
        {
            $cart[$product->id] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'quantity' => 1,
            ];
        }

        session(['cart' => $cart]);

        return redirect()->back()->with('success', $product->name . ' toegevoegd aan winkelwagen');
    }

    /**
     * Werk de hoeveelheid van een product in de winkelwagen bij
     *
     * @param Request $request Het HTTP-verzoek met actie (increase/decrease)
     * @param int $productId Het product ID
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateCart(Request $request, $productId)
    {
        $cart = session('cart', []);
        $action = $request->input('action');

        if (isset($cart[$productId]))
        {
            // Verhoog of verlaag het aantal
            if ($action === 'increase')
            {
                $cart[$productId]['quantity']++;
            }
            elseif ($action === 'decrease')
            {
                $cart[$productId]['quantity']--;

                // Verwijder product als aantal 0 of minder is
                if ($cart[$productId]['quantity'] <= 0)
                {
                    unset($cart[$productId]);
                }
            }
        }

        session(['cart' => $cart]);

        return redirect()->back();
    }

    /**
     * Verwijder een product volledig uit de winkelwagen
     *
     * @param int $productId Het product ID om te verwijderen
     * @return \Illuminate\Http\RedirectResponse
     */
    public function removeFromCart($productId)
    {
        $cart = session('cart', []);

        if (isset($cart[$productId]))
        {
            unset($cart[$productId]);
        }

        session(['cart' => $cart]);

        return redirect()->back()->with('info', 'Product verwijderd uit winkelwagen');
    }

    /**
     * Maak de winkelwagen volledig leeg
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function clearCart()
    {
        session()->forget('cart');

        return redirect()->back();
    }

    /**
     * Toon de winkelwagenpagina
     *
     * @return \Illuminate\View\View
     */
    public function showCart()
    {
        $cart = session('cart', []);

        return view('customer.cart', compact('cart'));
    }

    /**
     * Toon de afrekenpagina met totaalprijs en winkellocaties
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function checkout()
    {
        $cart = session('cart', []);

        // Redirect als winkelwagen leeg is
        if (empty($cart))
        {
            return redirect()->route('customer.index')->with('error', 'Uw winkelwagen is leeg');
        }

        // Bereken totaalprijs
        $total = collect($cart)->sum(function ($item)
        {
            return $item['price'] * $item['quantity'];
        });

        $stores = Store::where('is_active', true)->orderBy('city')->orderBy('name')->get();

        return view('customer.checkout', compact('cart', 'total', 'stores'));
    }

    /**
     * Plaats een bestelling met de producten uit de winkelwagen
     *
     * @param Request $request Het HTTP-verzoek met klantgegevens
     * @return \Illuminate\Http\RedirectResponse
     */
    public function placeOrder(Request $request)
    {
        // Valideer klantgegevens
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'store_id' => 'required|exists:stores,id',
        ]);

        $cart = session('cart', []);

        if (empty($cart))
        {
            return redirect()->route('home')->with('error', 'Uw winkelwagen is leeg');
        }

        // Bereken totaalprijs van de bestelling
        $total = collect($cart)->sum(function ($item)
        {
            return $item['price'] * $item['quantity'];
        });

        // Maak de bestelling aan in de database
        $order = \App\Models\Order::create([
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'notes' => $request->notes,
            'total' => $total,
            'status' => 'pending',
            'user_id' => auth()->id(),
            'store_id' => $request->store_id,
        ]);

        // Voeg elk product als orderregel toe
        foreach ($cart as $item)
        {
            \App\Models\OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        // Leeg de winkelwagen na succesvolle bestelling
        session()->forget('cart');

        return redirect()->route('home')->with('success', 'Bedankt voor je bestelling! Je ontvangt een bevestiging per e-mail.');
    }
}
