<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Discount;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::withCount('products')->get();
        $selectedCategory = $request->get('category');

        $query = Product::with('category')->where('available', true);

        if ($selectedCategory) {
            $query->where('category_id', $selectedCategory);
        }

        // Sorting
        switch ($request->get('sort')) {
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
        
        // Haal actieve kortingen op, geindexeerd op product_id
        $discounts = Discount::where('active', true)
            ->whereNotNull('product_id')
            ->get()
            ->keyBy('product_id');

        return view('customer.index', compact('products', 'categories', 'selectedCategory', 'cart', 'discounts'));
    }

    public function addToCart(Request $request, Product $product)
    {
        $cart = session('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity']++;
        } else {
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

    public function updateCart(Request $request, $productId)
    {
        $cart = session('cart', []);
        $action = $request->input('action');

        if (isset($cart[$productId])) {
            if ($action === 'increase') {
                $cart[$productId]['quantity']++;
            } elseif ($action === 'decrease') {
                $cart[$productId]['quantity']--;
                if ($cart[$productId]['quantity'] <= 0) {
                    unset($cart[$productId]);
                }
            }
        }

        session(['cart' => $cart]);

        return redirect()->back();
    }

    public function removeFromCart($productId)
    {
        $cart = session('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
        }

        session(['cart' => $cart]);

        return redirect()->back()->with('info', 'Product verwijderd uit winkelwagen');
    }

    public function clearCart()
    {
        session()->forget('cart');

        return redirect()->back();
    }

    public function showCart()
    {
        $cart = session('cart', []);

        return view('customer.cart', compact('cart'));
    }

    public function checkout()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('customer.index')->with('error', 'Uw winkelwagen is leeg');
        }

        $total = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        $stores = Store::where('is_active', true)->orderBy('city')->orderBy('name')->get();

        return view('customer.checkout', compact('cart', 'total', 'stores'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'store_id' => 'required|exists:stores,id',
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Uw winkelwagen is leeg');
        }

        $total = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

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

        foreach ($cart as $item) {
            \App\Models\OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        session()->forget('cart');

        return redirect()->route('home')->with('success', 'Bedankt voor je bestelling! Je ontvangt een bevestiging per e-mail.');
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json(['products' => []]);
        }

        $products = Product::where('available', true)
            ->where(function($q) use ($query) {
                $q->where('name', 'like', '%' . $query . '%')
                  ->orWhere('description', 'like', '%' . $query . '%');
            })
            ->with('category')
            ->limit(10)
            ->get()
            ->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => number_format($product->price, 2, ',', '.'),
                    'image' => $product->image_url,
                    'category' => $product->category->name ?? 'Overig',
                    'url' => route('products.index', ['category' => $product->category_id]),
                ];
            });

        return response()->json(['products' => $products]);
    }
}


