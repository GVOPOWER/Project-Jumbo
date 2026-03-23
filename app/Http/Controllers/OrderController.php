<?php

/**
 * OrderController.php - Controller voor bestellingenbeheer
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller klasse voor het aanmaken, bekijken en beheren van bestellingen
 */
class OrderController extends Controller
{
    /**
     * Maak een nieuwe bestelling aan vanuit de winkelwagen
     *
     * @param Request $request Het HTTP-verzoek met klant- en winkelgegevens
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $rules = [
            'store_id' => 'required|exists:stores,id',
        ];

        // Vraag klantnaam alleen als gebruiker niet ingelogd is
        if (!Auth::check())
        {
            $rules['customer_name'] = 'required|string|min:2|max:255';
        }

        $request->validate($rules, [
            'customer_name.required' => 'Voer uw naam in',
            'customer_name.min' => 'Naam moet minimaal 2 karakters bevatten',
            'store_id.required' => 'Selecteer een afhaallocatie',
        ]);

        $cart = session('cart', []);

        // Controleer of winkelwagen niet leeg is
        if (empty($cart))
        {
            return redirect()->route('customer.index')->with('error', 'Uw winkelwagen is leeg');
        }

        // Bepaal klantnaam en gebruiker-ID
        if (Auth::check())
        {
            $customerName = Auth::user()->name;
            $userId = Auth::id();
        }
        else
        {
            // Strip HTML-tags voor beveiliging (OWASP)
            $customerName = strip_tags($request->customer_name);
            $customerName = preg_replace('/[<>]/', '', $customerName);
            $userId = null;
        }

        // Bereken totaalprijs
        $total = collect($cart)->sum(function ($item)
        {
            return $item['price'] * $item['quantity'];
        });

        // Maak de bestelling aan
        $order = Order::create([
            'customer_name' => $customerName,
            'status' => 'pending',
            'total' => $total,
            'user_id' => $userId,
            'store_id' => $request->store_id,
        ]);

        // Voeg orderregels toe voor elk product in de winkelwagen
        foreach ($cart as $productId => $item)
        {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'quantity' => $item['quantity'],
            ]);
        }

        // Leeg de winkelwagen
        session()->forget('cart');

        $store = Store::find($request->store_id);
        $message = "Bestelling geplaatst! Afhalen bij: {$store->name}, {$store->city}";

        return redirect()->route('customer.index')->with('success', $message);
    }

    /**
     * Toon de bestellingen van de ingelogde gebruiker
     *
     * @return \Illuminate\View\View
     */
    public function userOrders()
    {
        $orders = Order::with(['items.product', 'store'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('customer.orders', compact('orders'));
    }

    /**
     * Toon een overzicht van alle bestellingen voor medewerkers
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Sorteer op status: openstaande bestellingen eerst
        $orders = Order::with(['items.product', 'store'])
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderBy('created_at', 'desc')
            ->get();

        return view('employee.orders.index', compact('orders'));
    }

    /**
     * Toon de details van een specifieke bestelling
     *
     * @param Order $order De bestelling om te tonen
     * @return \Illuminate\View\View
     */
    public function show(Order $order)
    {
        $order->load(['items.product', 'store', 'user']);

        return view('employee.orders.show', compact('order'));
    }

    /**
     * Wissel de status van een bestelling tussen pending en completed
     *
     * @param Order $order De bestelling om de status van te wisselen
     * @return \Illuminate\Http\RedirectResponse
     */
    public function toggleStatus(Order $order)
    {
        $order->status = $order->status === 'pending' ? 'completed' : 'pending';
        $order->save();

        $message = $order->status === 'completed' ? 'Bestelling voltooid' : 'Bestelling terug naar in behandeling';

        return redirect()->back()->with('success', $message);
    }

    /**
     * Verwijder een bestelling uit de database
     *
     * @param Order $order De te verwijderen bestelling
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('employee.orders.index')->with('success', 'Bestelling verwijderd');
    }
}
