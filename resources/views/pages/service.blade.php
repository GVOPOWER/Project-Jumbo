@extends('layouts.app')

@section('title', 'Service - Jumbo Bakkerij')

@section('content')
<div class="bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 py-12">
        <!-- Header -->
        <div class="text-center mb-12">
            <p class="text-gray-500 italic mb-2">Hallo</p>
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Waarmee kunnen we je <span class="font-black">helpen?</span></h1>
            <div class="mt-4 text-6xl">😊</div>
        </div>

        <!-- Snelle Hulp -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 mb-8">
            <div class="grid md:grid-cols-2">
                <a href="#" class="flex items-center justify-between p-5 border-b md:border-r border-gray-200 hover:bg-gray-50 transition group">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">📞</span>
                        <span class="font-medium text-gray-800">Product niet ontvangen, wel betaald</span>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="#" class="flex items-center justify-between p-5 border-b border-gray-200 hover:bg-gray-50 transition group">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">😕</span>
                        <span class="font-medium text-gray-800">Iets anders mis met geleverde bestelling</span>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="#" class="flex items-center justify-between p-5 md:border-r border-gray-200 hover:bg-gray-50 transition group">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">📦</span>
                        <span class="font-medium text-gray-800">Bestelling aanpassen of annuleren</span>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="#" class="flex items-center justify-between p-5 hover:bg-gray-50 transition group">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">💰</span>
                        <span class="font-medium text-gray-800">Statiegeld niet goed verrekend</span>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Vind zelf je antwoord -->
        <h2 class="text-xl font-bold text-gray-900 mb-4">Vind zelf je antwoord</h2>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 mb-8">
            <div class="grid md:grid-cols-2">
                <a href="#" class="flex items-center justify-between p-5 border-b md:border-r border-gray-200 hover:bg-gray-50 transition group">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">👤</span>
                        <span class="font-medium text-gray-800">Account en inloggen</span>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="#" class="flex items-center justify-between p-5 border-b border-gray-200 hover:bg-gray-50 transition group">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">🏷️</span>
                        <span class="font-medium text-gray-800">Assortiment en aanbiedingen</span>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="#" class="flex items-center justify-between p-5 border-b md:border-r border-gray-200 hover:bg-gray-50 transition group">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">🛒</span>
                        <span class="font-medium text-gray-800">Hoe werkt boodschappen bestellen?</span>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="#" class="flex items-center justify-between p-5 border-b border-gray-200 hover:bg-gray-50 transition group">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">🚚</span>
                        <span class="font-medium text-gray-800">Bezorgen, ophalen en betalen</span>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="#" class="flex items-center justify-between p-5 border-b md:border-r border-gray-200 hover:bg-gray-50 transition group">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">⚠️</span>
                        <span class="font-medium text-gray-800">Probleem met geleverde bestelling</span>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="#" class="flex items-center justify-between p-5 border-b border-gray-200 hover:bg-gray-50 transition group">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">🎁</span>
                        <span class="font-medium text-gray-800">Spaaracties en Jumbo Extra's</span>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="#" class="flex items-center justify-between p-5 md:border-r border-gray-200 hover:bg-gray-50 transition group">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">🏪</span>
                        <span class="font-medium text-gray-800">Winkels</span>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="#" class="flex items-center justify-between p-5 hover:bg-gray-50 transition group">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">📄</span>
                        <span class="font-medium text-gray-800">Over Jumbo</span>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Liever contact -->
        <div class="bg-jumbo-yellow/20 rounded-2xl p-8 text-center">
            <div class="inline-block bg-jumbo-yellow text-jumbo-dark font-bold px-6 py-2 rounded-lg transform -rotate-2 mb-4">
                LIEVER CONTACT?
            </div>
            <p class="text-gray-600 mb-6">We helpen je graag!</p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="tel:0800-0226" class="inline-flex items-center justify-center gap-2 bg-white border-2 border-gray-900 text-gray-900 font-bold px-6 py-3 rounded-full hover:bg-gray-900 hover:text-white transition">
                    <span>📞</span> Bel 0800-0226
                </a>
                <a href="mailto:klantenservice@jumbo.nl" class="inline-flex items-center justify-center gap-2 bg-jumbo-dark text-white font-bold px-6 py-3 rounded-full hover:bg-gray-800 transition">
                    <span>✉️</span> Stuur een e-mail
                </a>
            </div>
            
            <p class="text-sm text-gray-500 mt-4">Bereikbaar van maandag t/m zaterdag van 08:00 tot 22:00</p>
        </div>
    </div>
</div>
@endsection
