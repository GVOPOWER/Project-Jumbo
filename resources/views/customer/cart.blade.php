@extends('layouts.app')

@section('title', 'Je mandje - Jumbo Bakkerij')

@section('content')
<div class="bg-white min-h-screen">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Je mandje</h1>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Cart Items -->
            <div class="flex-1">
                @if(count($cart) > 0)
                    @php 
                        $total = 0;
                        // Group by category (simplified - just show all)
                    @endphp
                    
                    <p class="text-sm font-semibold text-gray-700 mb-4">Brood en gebak</p>
                    
                    <div class="space-y-3">
                        @foreach($cart as $productId => $item)
                            @php
                                $subtotal = $item['price'] * $item['quantity'];
                                $total += $subtotal;
                            @endphp
                            <div class="bg-white border border-gray-200 rounded-lg p-4 flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <!-- Quantity Circle -->
                                    <div class="w-10 h-10 rounded-full border-2 border-green-500 flex items-center justify-center text-sm font-medium">
                                        {{ $item['quantity'] }}
                                    </div>
                                    <!-- Product Image -->
                                    <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center">
                                        <span class="text-2xl">🥖</span>
                                    </div>
                                    <!-- Product Name -->
                                    <span class="font-medium text-gray-800">{{ $item['name'] }}</span>
                                </div>
                                
                                <div class="flex items-center space-x-4">
                                    <!-- Price -->
                                    <div class="text-right">
                                        <span class="font-bold text-gray-800">{{ number_format($subtotal, 2, ',', '.') }}</span>
                                    </div>
                                    <!-- Delete Button -->
                                    <form action="{{ route('cart.remove', $productId) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-gray-400 hover:text-gray-600 transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <p class="text-xs text-gray-500 mt-4">Onze prijzen zijn inclusief BTW en kunnen nog veranderen. <a href="#" class="underline">Lees meer</a></p>
                    
                    <button class="mt-4 flex items-center space-x-2 text-gray-600 border border-gray-300 rounded-full px-4 py-2 hover:bg-gray-50 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        <span class="text-sm">Alle producten verwijderen</span>
                    </button>
                    
                @else
                    <!-- Empty Cart - Jumbo Style -->
                    <div class="text-center py-12">
                        <img src="https://www.jumbo.com/dam/illustrations/svg/basket.svg" alt="Leeg mandje" class="w-48 h-48 mx-auto mb-6" onerror="this.outerHTML='<div class=\'text-8xl mb-6\'>🛒</div>'">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Tijd om je mandje te vullen</h2>
                        @guest
                            <a href="{{ route('login') }}" class="inline-block border-2 border-gray-300 rounded-full px-8 py-3 font-medium text-gray-700 hover:bg-gray-50 transition">
                                Inloggen
                            </a>
                        @else
                            <a href="{{ route('home') }}" class="inline-block border-2 border-gray-300 rounded-full px-8 py-3 font-medium text-gray-700 hover:bg-gray-50 transition">
                                Bekijk producten
                            </a>
                        @endguest
                    </div>
                @endif
            </div>
            
            <!-- Sidebar -->
            <div class="lg:w-80 space-y-4">
                <!-- Totaal & Checkout -->
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    @if(count($cart) > 0)
                        <div class="flex justify-between items-center mb-4">
                            <span class="font-bold text-gray-800">Totaal</span>
                            <span class="text-2xl font-bold text-gray-800">{{ number_format($total, 2, ',', '.') }}</span>
                        </div>
                    @endif
                    
                    @auth
                        <a href="{{ route('checkout') }}" class="block w-full bg-jumbo-yellow text-center text-jumbo-dark font-bold py-4 rounded-full hover:bg-yellow-400 transition">
                            Kies een bezorg- of ophaalmoment
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="block w-full bg-jumbo-yellow text-center text-jumbo-dark font-bold py-4 rounded-full hover:bg-yellow-400 transition">
                            Kies een bezorg- of ophaalmoment
                        </a>
                    @endauth
                    
                    <p class="text-center text-sm text-gray-500 mt-3">Bezorgen kan vanaf 50 euro</p>
                </div>
                
                <!-- Voordelen -->
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Voordelen van bestellen</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm text-gray-700">Gratis bezorging met onze <a href="#" class="underline">aanbiedingen</a></span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm text-gray-700">Pas je bestelling aan zovaak je wilt</span>
                        </li>
                        <li class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm text-gray-700">Vers is ook écht vers</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
