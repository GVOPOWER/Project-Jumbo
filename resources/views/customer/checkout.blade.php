@extends('layouts.app')

@section('title', 'Afrekenen - Jumbo Bakkerij')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">💳 Afrekenen</h1>

    <div class="grid md:grid-cols-2 gap-8">
        <!-- Order Summary -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Bestelling</h2>
            <div class="space-y-3">
                @php $total = 0; @endphp
                @foreach($cart as $item)
                    @php $total += $item['price'] * $item['quantity']; @endphp
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <div>
                            <span class="font-medium">{{ $item['name'] }}</span>
                            <span class="text-gray-500 text-sm ml-2">x{{ $item['quantity'] }}</span>
                        </div>
                        <span class="font-semibold">€{{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 pt-4 border-t-2 border-gray-200 flex justify-between items-center">
                <span class="text-lg font-bold">Totaal:</span>
                <span class="text-2xl font-bold text-jumbo-dark">€{{ number_format($total, 2, ',', '.') }}</span>
            </div>
        </div>

        <!-- Checkout Form -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Ophaalgegevens</h2>
            
            <form action="{{ route('checkout.place') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Naam</label>
                    <input type="text" name="customer_name" value="{{ Auth::user()->name }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">E-mail</label>
                    <input type="email" name="customer_email" value="{{ Auth::user()->email }}" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Telefoon</label>
                    <input type="tel" name="customer_phone" value="{{ Auth::user()->phone ?? '' }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow"
                           placeholder="Optioneel">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Kies een Jumbo winkel</label>
                    <select name="store_id" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
                        <option value="">Selecteer een winkel...</option>
                        @foreach($stores as $store)
                            <option value="{{ $store->id }}">
                                {{ $store->name }} - {{ $store->city }}
                            </option>
                        @endforeach
                    </select>
                    @error('store_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Opmerkingen</label>
                    <textarea name="notes" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow"
                              placeholder="Bijv. gewenste ophaaltijd..."></textarea>
                </div>

                <button type="submit" 
                        class="w-full bg-jumbo-yellow text-jumbo-dark font-bold py-3 px-8 rounded-lg hover:bg-yellow-400 transition">
                    ✓ Bestelling plaatsen
                </button>
            </form>
        </div>
    </div>

    <div class="mt-6">
        <a href="{{ route('cart.show') }}" class="text-jumbo-dark hover:underline font-medium">
            ← Terug naar winkelwagen
        </a>
    </div>
</div>
@endsection
