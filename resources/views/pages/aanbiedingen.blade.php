@extends('layouts.app')

@section('title', 'Aanbiedingen & Acties - Jumbo Bakkerij')

@section('content')
<div class="bg-white min-h-screen">
    <!-- Hero Banner -->
    <div class="bg-gradient-to-r from-jumbo-yellow to-yellow-400 py-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-black text-jumbo-dark mb-4">Aanbiedingen & Acties</h1>
            <p class="text-xl text-jumbo-dark/80">De lekkerste deals uit onze bakkerij!</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-12">
        @if($aanbiedingen->isEmpty())
            <div class="text-center py-16">
                <span class="text-8xl mb-6 block"></span>
                <h2 class="text-2xl font-bold text-gray-700 mb-4">Geen aanbiedingen op dit moment</h2>
                <p class="text-gray-500 mb-6">Kom snel terug voor nieuwe deals!</p>
                <a href="{{ route('home') }}" class="inline-block bg-jumbo-yellow text-jumbo-dark font-bold px-6 py-3 rounded-full hover:bg-yellow-400 transition">
                    Bekijk alle producten
                </a>
            </div>
        @else
            <!-- Aanbiedingen Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                @foreach($aanbiedingen as $aanbieding)
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-2 border-jumbo-yellow relative">
                    <!-- Korting Badge -->
                    @if($aanbieding->discount_percentage)
                    <div class="absolute top-4 left-4 bg-red-600 text-white font-bold px-3 py-1 rounded-full text-sm z-10">
                        {{ $aanbieding->discount_percentage }}
                    </div>
                    @endif

                    <div class="aspect-video bg-gray-100 flex items-center justify-center">
                        @if($aanbieding->image_url)
                            <img src="{{ $aanbieding->image_url }}" alt="{{ $aanbieding->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-8xl"></span>
                        @endif
                    </div>

                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $aanbieding->name }}</h3>
                        @if($aanbieding->description)
                            <p class="text-gray-600 mb-4">{{ $aanbieding->description }}</p>
                        @endif

                        <div class="flex items-center gap-3 mb-4">
                            <span class="text-2xl font-bold text-jumbo-dark">EUR {{ number_format($aanbieding->discount_price, 2, ',', '.') }}</span>
                            <span class="text-lg text-gray-400 line-through">EUR {{ number_format($aanbieding->original_price, 2, ',', '.') }}</span>
                        </div>

                        <div class="flex items-center justify-between">
                            @if($aanbieding->valid_until)
                                <span class="text-sm text-gray-500">Geldig t/m {{ $aanbieding->valid_until->format('d M') }}</span>
                            @else
                                <span class="text-sm text-green-600 font-medium">Altijd geldig</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
