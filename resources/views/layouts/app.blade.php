<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Jumbo Bakkerij')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'jumbo-yellow': '#FFC917',
                        'jumbo-dark': '#1a1a1a',
                        'jumbo-gray': '#f5f5f5',
                    },
                    fontFamily: {
                        'nunito': ['Nunito', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Nunito', sans-serif;
        }
        .jumbo-logo {
            font-family: 'Arial Black', sans-serif;
            font-weight: 900;
            color: #1a1a1a;
            font-size: 2rem;
            letter-spacing: -1px;
        }
        .jumbo-dots {
            color: #e30613;
        }
    </style>
</head>
<body class="bg-white min-h-screen font-nunito">
    <!-- Top Bar - USPs -->
    <div class="bg-jumbo-gray border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-8 text-xs text-gray-600">
                <div class="flex items-center space-x-6">
                    <span class="flex items-center"><span class="text-green-600 mr-1">✓</span> Grootste keus, laagste prijs</span>
                    <span class="flex items-center"><span class="text-green-600 mr-1">✓</span> Gratis bezorging bij bepaalde aanbiedingen</span>
                    <span class="flex items-center"><span class="text-green-600 mr-1">✓</span> Vers is ook écht vers</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span>Winkels & openingstijden</span>
                    <span class="flex items-center">🇳🇱 Nederland</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/8d/Jumbo_Logo.svg/3840px-Jumbo_Logo.svg.png" 
                         alt="Jumbo" class="h-10">
                </a>
                
                <!-- Search Bar -->
                <div class="flex-1 max-w-xl mx-8">
                    <div class="relative" id="search-container">
                        <input type="text" 
                               id="search-input"
                               placeholder="Welke boodschappen zoek je?" 
                               class="w-full border-2 border-gray-300 rounded-lg px-4 py-3 pr-12 focus:outline-none focus:border-jumbo-yellow"
                               autocomplete="off">
                        <button class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                        
                        <!-- Search Results Dropdown -->
                        <div id="search-results" class="absolute top-full left-0 right-0 mt-2 bg-white border border-gray-300 rounded-lg shadow-lg hidden z-50 max-h-96 overflow-y-auto">
                            <!-- Results will be inserted here -->
                        </div>
                    </div>
                </div>
                
                <!-- Right Side -->
                <div class="flex items-center space-x-4">
                    @auth
                        <div class="flex items-center space-x-3">
                            @if(Auth::user()->isAdmin() || Auth::user()->isEmployee())
                                <a href="{{ route('employee.dashboard') }}" class="flex items-center space-x-2 bg-jumbo-dark text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <span class="font-medium">Beheer</span>
                                </a>
                            @endif
                            <a href="{{ route('user.profile') }}" class="flex items-center space-x-2 text-gray-700 hover:text-jumbo-dark">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                <span class="font-medium">{{ Auth::user()->name }}</span>
                            </a>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-gray-500 hover:text-gray-700 text-sm">
                                    Uitloggen
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="flex items-center space-x-2 text-gray-700 hover:text-jumbo-dark">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span class="font-medium">Inloggen</span>
                        </a>
                    @endauth
                    
                    <!-- Cart Button (Yellow Circle with Total) -->
                    @php
                        $cartItems = collect(session('cart', []));
                        $cartCount = $cartItems->sum('quantity');
                        $cartTotal = $cartItems->sum(fn($item) => $item['price'] * $item['quantity']);
                    @endphp
                    <a href="{{ route('cart.show') }}" class="flex items-center space-x-2 bg-jumbo-yellow px-4 py-2 rounded-full hover:bg-yellow-400 transition shadow-md">
                        <svg class="w-6 h-6 text-jumbo-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        @if($cartCount > 0)
                            <span class="font-bold text-jumbo-dark">€{{ number_format($cartTotal, 2, ',', '.') }}</span>
                            <span class="bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">
                                {{ $cartCount }}
                            </span>
                        @else
                            <span class="font-bold text-jumbo-dark">€0,00</span>
                        @endif
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Navigation Menu -->
        <nav class="border-t border-gray-100">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex items-center space-x-8 h-12">
                    <a href="{{ route('home') }}" class="text-gray-800 font-semibold hover:text-jumbo-dark transition">Producten</a>
                    <a href="{{ route('aanbiedingen') }}" class="text-gray-600 hover:text-jumbo-dark transition">Aanbiedingen & acties</a>
                    <a href="{{ route('recepten') }}" class="text-gray-600 hover:text-jumbo-dark transition">Recepten</a>
                    <a href="{{ route('service') }}" class="text-gray-600 hover:text-jumbo-dark transition">Service</a>
                    @auth
                        <a href="{{ route('user.orders') }}" class="text-gray-600 hover:text-jumbo-dark transition">Mijn Bestellingen</a>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-jumbo-dark text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <!-- Logo & Info -->
                <div>
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/30/Jumbo_Logo.svg/2560px-Jumbo_Logo.svg.png" alt="Jumbo" class="h-10 mb-4">
                    <p class="text-gray-400 text-sm">Jumbo Bakkerij Demo - Vers gebakken brood en gebak, elke dag!</p>
                </div>

                <!-- Links -->
                <div>
                    <h4 class="font-bold text-white mb-4">Producten</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="{{ route('products.index') }}" class="hover:text-white transition">Alle producten</a></li>
                        <li><a href="{{ route('products.index', ['category' => 1]) }}" class="hover:text-white transition">Brood</a></li>
                        <li><a href="{{ route('products.index', ['category' => 2]) }}" class="hover:text-white transition">Gebak</a></li>
                    </ul>
                </div>

                <!-- Service -->
                <div>
                    <h4 class="font-bold text-white mb-4">Service</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="{{ route('cart.show') }}" class="hover:text-white transition">Winkelwagen</a></li>
                        @auth
                        <li><a href="{{ route('user.orders') }}" class="hover:text-white transition">Mijn bestellingen</a></li>
                        <li><a href="{{ route('user.profile') }}" class="hover:text-white transition">Mijn profiel</a></li>
                        @endauth
                    </ul>
                </div>

                <!-- Volg ons -->
                <div>
                    <h4 class="font-bold text-white mb-4">Volg ons</h4>
                    <div class="flex space-x-4">
                        <a href="https://www.facebook.com/jumbosupermarkten" target="_blank" class="text-gray-400 hover:text-white transition text-2xl">📘</a>
                        <a href="https://www.instagram.com/jumbo/" target="_blank" class="text-gray-400 hover:text-white transition text-2xl">📷</a>
                        <a href="https://www.youtube.com/user/JumboSupermarkten" target="_blank" class="text-gray-400 hover:text-white transition text-2xl">🎬</a>
                    </div>
                </div>
            </div>

            <hr class="border-gray-700 mb-6">

            <div class="flex flex-col md:flex-row justify-between items-center text-gray-400 text-sm">
                <p>© {{ date('Y') }} Jumbo Supermarkten - Demo Applicatie</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="{{ route('login') }}" class="hover:text-white transition">Voor medewerkers</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Search functionality
        const searchInput = document.getElementById('search-input');
        const searchResults = document.getElementById('search-results');
        const searchContainer = document.getElementById('search-container');
        let searchTimeout;

        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                const query = e.target.value.trim();
                
                // Clear previous timeout
                clearTimeout(searchTimeout);
                
                // Hide results if query is empty
                if (query.length < 2) {
                    searchResults.classList.add('hidden');
                    return;
                }
                
                // Debounce search requests
                searchTimeout = setTimeout(async function() {
                    try {
                        const response = await fetch('{{ route("products.search") }}?q=' + encodeURIComponent(query));
                        const data = await response.json();
                        
                        if (data.products && data.products.length > 0) {
                            let html = '';
                            data.products.forEach(product => {
                                html += `
                                    <a href="${product.url}?search=${encodeURIComponent(query)}" class="block px-4 py-3 hover:bg-gray-100 border-b border-gray-100 last:border-b-0 transition">
                                        <div class="flex items-center gap-3">
                                            ${product.image ? `<img src="${product.image}" alt="${product.name}" class="w-10 h-10 object-cover rounded">` : '<div class="w-10 h-10 bg-gray-200 rounded flex items-center justify-center">📦</div>'}
                                            <div class="flex-1">
                                                <div class="font-semibold text-gray-900">${product.name}</div>
                                                <div class="text-sm text-gray-600">${product.category} • €${product.price}</div>
                                            </div>
                                        </div>
                                    </a>
                                `;
                            });
                            
                            searchResults.innerHTML = html;
                            searchResults.classList.remove('hidden');
                        } else {
                            searchResults.innerHTML = '<div class="px-4 py-3 text-gray-500 text-center">Geen producten gevonden</div>';
                            searchResults.classList.remove('hidden');
                        }
                    } catch (error) {
                        console.error('Search error:', error);
                        searchResults.innerHTML = '<div class="px-4 py-3 text-red-500 text-center">Zoeken niet beschikbaar</div>';
                        searchResults.classList.remove('hidden');
                    }
                }, 300);
            });
            
            // Hide results when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchContainer.contains(e.target)) {
                    searchResults.classList.add('hidden');
                }
            });
            
            // Show results when focusing input (if there's text)
            searchInput.addEventListener('focus', function() {
                if (this.value.trim().length >= 2 && !searchResults.classList.contains('hidden')) {
                    searchResults.classList.remove('hidden');
                }
            });
        }
    </script>
