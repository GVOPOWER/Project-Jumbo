@extends('layouts.employee')

@section('title', 'Bestelling #' . $order->id)

@section('content')
<div class="max-w-4xl">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">📦 Bestelling #{{ $order->id }}</h1>
        <a href="{{ route('employee.orders.index') }}" class="text-gray-600 hover:text-gray-800 font-medium">
            ← Terug naar overzicht
        </a>
    </div>

    <div class="grid md:grid-cols-2 gap-6 mb-8">
        <!-- Order Info -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Klantgegevens</h2>
            <div class="space-y-3">
                <div>
                    <span class="text-gray-500">Naam:</span>
                    <span class="font-medium ml-2">{{ $order->customer_name }}</span>
                </div>
                <div>
                    <span class="text-gray-500">E-mail:</span>
                    <span class="font-medium ml-2">{{ $order->customer_email }}</span>
                </div>
                @if($order->customer_phone)
                    <div>
                        <span class="text-gray-500">Telefoon:</span>
                        <span class="font-medium ml-2">{{ $order->customer_phone }}</span>
                    </div>
                @endif
                @if($order->store)
                    <div>
                        <span class="text-gray-500">Ophalen bij:</span>
                        <span class="font-medium ml-2">{{ $order->store->name }} - {{ $order->store->full_address }}</span>
                    </div>
                @endif
                @if($order->notes)
                    <div>
                        <span class="text-gray-500">Opmerkingen:</span>
                        <p class="font-medium mt-1">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Status -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Status</h2>
            <div class="space-y-3">
                <div>
                    <span class="text-gray-500">Huidige status:</span>
                    <span class="ml-2 px-3 py-1 rounded-full text-sm font-semibold
                        {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 
                           ($order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                        {{ $order->status === 'completed' ? 'Voltooid' : 
                           ($order->status === 'pending' ? 'In afwachting' : 'In behandeling') }}
                    </span>
                </div>
                <div>
                    <span class="text-gray-500">Besteld op:</span>
                    <span class="font-medium ml-2">{{ $order->created_at->format('d-m-Y H:i') }}</span>
                </div>
                <div>
                    <span class="text-gray-500">Laatst bijgewerkt:</span>
                    <span class="font-medium ml-2">{{ $order->updated_at->format('d-m-Y H:i') }}</span>
                </div>
            </div>
            
            <form action="{{ route('employee.orders.toggle-status', $order) }}" method="POST" class="mt-4">
                @csrf
                @method('PATCH')
                <button type="submit" class="bg-jumbo-yellow text-jumbo-dark font-bold py-2 px-6 rounded-lg hover:bg-yellow-400 transition">
                    @if($order->status === 'pending')
                        → Zet op In behandeling
                    @elseif($order->status === 'processing')
                        → Zet op Voltooid
                    @else
                        → Zet op In afwachting
                    @endif
                </button>
            </form>
        </div>
    </div>

    <!-- Order Items -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Bestelde producten</h2>
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aantal</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Prijs</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Subtotaal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($order->items as $item)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $item->product->name ?? 'Product verwijderd' }}</td>
                        <td class="px-4 py-3 text-center">{{ $item->quantity }}</td>
                        <td class="px-4 py-3 text-right">€{{ number_format($item->price, 2, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right font-semibold">€{{ number_format($item->price * $item->quantity, 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-gray-50">
                <tr>
                    <td colspan="3" class="px-4 py-3 text-right font-bold">Totaal:</td>
                    <td class="px-4 py-3 text-right font-bold text-xl text-jumbo-dark">€{{ number_format($order->total, 2, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
