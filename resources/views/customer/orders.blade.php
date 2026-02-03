@extends('layouts.app')

@section('title', 'Mijn Bestellingen - Jumbo Bakkerij')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">📦 Mijn Bestellingen</h1>

    @if($orders->count() > 0)
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="font-bold text-lg text-gray-800">Bestelling #{{ $order->id }}</h3>
                            <p class="text-gray-500 text-sm">{{ $order->created_at->format('d-m-Y H:i') }}</p>
                            @if($order->store)
                                <p class="text-gray-600 text-sm mt-1">
                                    📍 {{ $order->store->name }} - {{ $order->store->city }}
                                </p>
                            @endif
                        </div>
                        <span class="px-3 py-1 rounded-full text-sm font-semibold
                            {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 
                               ($order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                            {{ $order->status === 'completed' ? 'Voltooid' : 
                               ($order->status === 'pending' ? 'In afwachting' : 'In behandeling') }}
                        </span>
                    </div>

                    <div class="border-t border-gray-100 pt-4">
                        <div class="space-y-2">
                            @foreach($order->items as $item)
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-gray-700">
                                        {{ $item->product->name ?? 'Product verwijderd' }} 
                                        <span class="text-gray-400">x{{ $item->quantity }}</span>
                                    </span>
                                    <span class="font-medium">€{{ number_format($item->price * $item->quantity, 2, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-200 flex justify-between items-center">
                            <span class="font-semibold">Totaal:</span>
                            <span class="font-bold text-lg text-jumbo-dark">€{{ number_format($order->total, 2, ',', '.') }}</span>
                        </div>
                    </div>

                    @if($order->notes)
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <p class="text-gray-600 text-sm"><strong>Opmerkingen:</strong> {{ $order->notes }}</p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-xl shadow-md p-12 text-center">
            <span class="text-6xl mb-4 block">📦</span>
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Nog geen bestellingen</h2>
            <p class="text-gray-500 mb-6">Je hebt nog geen bestellingen geplaatst</p>
            <a href="{{ route('home') }}" class="bg-jumbo-yellow text-jumbo-dark font-bold py-3 px-8 rounded-lg hover:bg-yellow-400 transition inline-block">
                Bekijk producten
            </a>
        </div>
    @endif
</div>
@endsection
