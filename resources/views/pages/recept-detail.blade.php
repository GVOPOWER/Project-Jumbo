@extends('layouts.app')

@section('title', $recept['name'] . ' - Recepten - Jumbo Bakkerij')

@section('content')
<div class="bg-white min-h-screen">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-jumbo-dark">Home</a>
            <span class="mx-2">›</span>
            <a href="{{ route('recepten') }}" class="hover:text-jumbo-dark">Recepten</a>
            <span class="mx-2">›</span>
            <span class="text-gray-800">{{ $recept['name'] }}</span>
        </nav>

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">{{ $recept['name'] }}</h1>
            
            <div class="flex flex-wrap items-center gap-4 text-gray-600 mb-6">
                <span class="flex items-center gap-2 bg-gray-100 px-3 py-1 rounded-full">
                    <span>⏱️</span> {{ $recept['tijd'] }}
                </span>
                <span class="flex items-center gap-2 bg-gray-100 px-3 py-1 rounded-full">
                    <span>👥</span> {{ $recept['personen'] }} personen
                </span>
                <span class="flex items-center gap-2 bg-gray-100 px-3 py-1 rounded-full">
                    <span>📊</span> {{ $recept['moeilijkheid'] }}
                </span>
            </div>
            
            <p class="text-lg text-gray-600">{{ $recept['description'] }}</p>
        </div>

        <!-- Image -->
        <div class="rounded-2xl overflow-hidden mb-8">
            <img src="{{ $recept['image'] }}" alt="{{ $recept['name'] }}" class="w-full h-64 md:h-96 object-cover">
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Ingrediënten -->
            <div class="md:col-span-1">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Ingrediënten</h2>
                <ul class="space-y-3">
                    @foreach($recept['ingredienten_lijst'] as $ingredient)
                    <li class="flex items-start gap-3 pb-3 border-b border-gray-100">
                        <span class="text-jumbo-yellow">•</span>
                        <span class="text-gray-700">{{ $ingredient }}</span>
                    </li>
                    @endforeach
                </ul>
                
                <!-- Add all to cart -->
                <button class="mt-6 w-full bg-jumbo-yellow text-jumbo-dark font-bold py-3 px-6 rounded-full hover:bg-yellow-400 transition flex items-center justify-center gap-2">
                    <span>🛒</span> Voeg alles toe aan winkelwagen
                </button>
            </div>

            <!-- Bereidingswijze -->
            <div class="md:col-span-2">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Bereidingswijze</h2>
                <p class="text-gray-600 mb-6">Zet in {{ count($recept['stappen']) }} stappen deze heerlijke {{ $recept['name'] }} op tafel.</p>
                
                <ol class="space-y-6">
                    @foreach($recept['stappen'] as $index => $stap)
                    <li class="flex gap-4">
                        <div class="flex-shrink-0 w-8 h-8 bg-jumbo-yellow rounded-full flex items-center justify-center font-bold text-jumbo-dark">
                            {{ $index + 1 }}
                        </div>
                        <div class="flex-1 pt-1">
                            <p class="text-gray-700">{{ $stap }}</p>
                        </div>
                    </li>
                    @endforeach
                </ol>
            </div>
        </div>

        <!-- Tips -->
        @if(isset($recept['tips']))
        <div class="mt-12 bg-jumbo-yellow/10 rounded-2xl p-6 border-2 border-jumbo-yellow">
            <h3 class="text-lg font-bold text-gray-900 mb-3 flex items-center gap-2">
                <span>💡</span> Tip van de bakker
            </h3>
            <p class="text-gray-700">{{ $recept['tips'] }}</p>
        </div>
        @endif

        <!-- Back button -->
        <div class="mt-8">
            <a href="{{ route('recepten') }}" class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Terug naar recepten
            </a>
        </div>
    </div>
</div>
@endsection
