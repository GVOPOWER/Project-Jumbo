<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $rules = [
            'store_id' => 'required|exists:stores,id',
        ];

        if (!Auth::check()) {
            $rules['customer_name'] = 'required|string|min:2|max:255';
        }

        $request->validate($rules, [
            'customer_name.required' => 'Voer uw naam in',
            'customer_name.min' => 'Naam moet minimaal 2 karakters bevatten',
            'store_id.required' => 'Selecteer een afhaallocatie',
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('customer.index')->with('error', 'Uw winkelwagen is leeg');
        }

        if (Auth::check()) {
            $customerName = Auth::user()->name;
            $userId = Auth::id();
        } else {
            $customerName = strip_tags($request->customer_name);
            $customerName = preg_replace('/[<>]/', '', $customerName);
            $userId = null;
        }

        $total = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        $order = Order::create([
            'customer_name' => $customerName,
            'status' => 'pending',
            'total' => $total,
            'user_id' => $userId,
            'store_id' => $request->store_id,
        ]);

        foreach ($cart as $productId => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'quantity' => $item['quantity'],
            ]);
        }

        session()->forget('cart');

        $store = Store::find($request->store_id);
        $message = "Bestelling geplaatst! Afhalen bij: {$store->name}, {$store->city}";

        return redirect()->route('customer.index')->with('success', $message);
    }

    public function userOrders()
    {
        $orders = Order::with(['items.product', 'store'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('customer.orders', compact('orders'));
    }

    public function index()
    {
        $orders = Order::with(['items.product', 'store'])
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderBy('created_at', 'desc')
            ->get();

        return view('employee.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['items.product', 'store', 'user']);

        return view('employee.orders.show', compact('order'));
    }

    public function toggleStatus(Order $order)
    {
        $order->status = $order->status === 'pending' ? 'completed' : 'pending';
        $order->save();

        $message = $order->status === 'completed' ? 'Bestelling voltooid' : 'Bestelling terug naar in behandeling';

        return redirect()->back()->with('success', $message);
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('employee.orders.index')->with('success', 'Bestelling verwijderd');
    }
}
