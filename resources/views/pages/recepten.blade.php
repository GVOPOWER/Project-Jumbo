@extends('layouts.app')

@section('title', 'Recepten - Jumbo Bakkerij')

@section('content')
<div class="bg-white min-h-screen">
    <!-- Hero Banner -->
    <div class="relative py-16 overflow-hidden" style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="flex-1 text-center md:text-left">
                    <h1 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">RECEPTEN</h1>
                    <p class="text-3xl md:text-4xl font-light italic text-gray-700">voor iedere dag</p>
                </div>
                <div class="flex gap-4">
                    <img src="https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=150&h=150&fit=crop" class="w-32 h-32 rounded-full object-cover shadow-lg" alt="Recept">
                    <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?w=150&h=150&fit=crop" class="w-32 h-32 rounded-full object-cover shadow-lg -mt-8" alt="Recept">
                    <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=150&h=150&fit=crop" class="w-32 h-32 rounded-full object-cover shadow-lg" alt="Recept">
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-12">
        <!-- Title -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-900"><span class="font-black">Recepten</span> voor iedere dag</h2>
        </div>

        <!-- Search Bar -->
        <div class="max-w-2xl mx-auto mb-8">
            <div class="relative">
                <input type="text" placeholder="Welk recept of ingrediënt zoek je?" 
                       class="w-full border-2 border-gray-300 rounded-full px-6 py-4 pr-12 focus:outline-none focus:border-jumbo-yellow text-lg">
                <button class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Filter Pills -->
        <div class="flex flex-wrap gap-3 mb-12 justify-center">
            <a href="#" class="flex items-center gap-2 px-5 py-2.5 bg-white border-2 border-gray-200 text-gray-700 font-semibold rounded-full hover:border-jumbo-yellow transition">
                <span>❤️</span> Favoriete recepten
            </a>
            <a href="#" class="flex items-center gap-2 px-5 py-2.5 bg-white border-2 border-gray-200 text-gray-700 font-semibold rounded-full hover:border-jumbo-yellow transition">
                <span>📅</span> Weekmenu
            </a>
            <a href="#" class="flex items-center gap-2 px-5 py-2.5 bg-jumbo-yellow border-2 border-jumbo-yellow text-jumbo-dark font-semibold rounded-full">
                <span>📋</span> Alle recepten
            </a>
            <a href="#" class="flex items-center gap-2 px-5 py-2.5 bg-white border-2 border-gray-200 text-gray-700 font-semibold rounded-full hover:border-jumbo-yellow transition">
                <span>⏱️</span> Klaar in 20 minuten
            </a>
            <a href="#" class="flex items-center gap-2 px-5 py-2.5 bg-white border-2 border-gray-200 text-gray-700 font-semibold rounded-full hover:border-jumbo-yellow transition">
                <span>💰</span> Budget koken
            </a>
        </div>

        <!-- Recepten Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6 mb-12">
            @foreach($recepten as $recept)
            <a href="{{ route('recept.show', $recept['slug']) }}" class="group">
                <div class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition">
                    <div class="aspect-square relative overflow-hidden">
                        <img src="{{ $recept['image'] }}" alt="{{ $recept['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <div class="absolute bottom-2 left-2 bg-white/90 backdrop-blur px-2 py-1 rounded-full text-sm font-medium flex items-center gap-1">
                            <span>⏱️</span> {{ $recept['tijd'] }}
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 mb-1 line-clamp-2">{{ $recept['name'] }}</h3>
                        <p class="text-sm text-gray-500">{{ $recept['ingredienten'] }} ingrediënten</p>
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        <!-- Tip van Jumbo -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-12">
            <div class="flex flex-col lg:flex-row">
                <div class="lg:w-1/3">
                    <div class="relative h-64 lg:h-full">
                        <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?w=600&h=400&fit=crop" alt="Tip van Jumbo" class="w-full h-full object-cover">
                        <div class="absolute top-4 left-4 bg-jumbo-yellow text-jumbo-dark font-bold px-4 py-2 rounded-lg transform -rotate-3">
                            TIP VAN JUMBO
                        </div>
                    </div>
                </div>
                <div class="lg:w-2/3 p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $tipRecept['name'] }}</h2>
                    <p class="text-gray-500 mb-4 flex items-center gap-2">
                        <span>🍽️</span> Wat eten we
                    </p>
                    <p class="text-gray-600 mb-6">{{ $tipRecept['description'] }}</p>
                    
                    <div class="flex items-center gap-6 mb-6 text-sm text-gray-500">
                        <span class="flex items-center gap-1"><span>⏱️</span> {{ $tipRecept['tijd'] }} bereiden</span>
                        <span class="flex items-center gap-1"><span>🍴</span> {{ $tipRecept['type'] }}</span>
                        <span class="flex items-center gap-1"><span>👥</span> {{ $tipRecept['personen'] }} personen</span>
                    </div>
                    
                    <div class="flex items-center gap-2 mb-6">
                        <span class="text-yellow-500">★★★★</span><span class="text-gray-300">★</span>
                        <span class="text-gray-500">({{ $tipRecept['reviews'] }})</span>
                    </div>
                    
                    <a href="{{ route('recept.show', $tipRecept['slug']) }}" class="inline-block bg-white border-2 border-gray-900 text-gray-900 font-bold px-6 py-3 rounded-full hover:bg-gray-900 hover:text-white transition">
                        Bekijk het volledige recept
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
