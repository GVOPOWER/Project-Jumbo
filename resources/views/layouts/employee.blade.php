<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Jumbo Bakkerij Beheer</title>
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
                        'jumbo-darker': '#0f0f0f',
                        'jumbo-card': '#1e1e1e',
                    },
                    fontFamily: {
                        'nunito': ['Nunito', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Nunito', sans-serif; }
    </style>
</head>
<body class="bg-jumbo-darker min-h-screen font-nunito">
    <!-- Top Bar - Admin Info -->
    <div class="bg-jumbo-dark border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-8 text-xs text-gray-400">
                <div class="flex items-center space-x-6">
                    <span class="flex items-center"><span class="text-jumbo-yellow mr-1">&#9679;</span> Beheerdersmodus actief</span>
                    <span class="flex items-center"><span class="text-green-500 mr-1">&#10003;</span> Database verbonden</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span>{{ now()->format('d-m-Y H:i') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header class="bg-jumbo-dark border-b border-gray-800 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <a href="{{ route('employee.dashboard') }}" class="flex items-center">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/8d/Jumbo_Logo.svg/3840px-Jumbo_Logo.svg.png" 
                         alt="Jumbo" class="h-10">
                </a>

                <!-- Search Bar -->
                <div class="flex-1 max-w-xl mx-8">
                    <div class="relative">
                        <input type="text" placeholder="Zoek producten, bestellingen..."
                               class="w-full bg-gray-800 border-2 border-gray-700 rounded-lg px-4 py-3 pr-12 text-white placeholder-gray-500 focus:outline-none focus:border-jumbo-yellow">
                        <button class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-jumbo-yellow">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Right Side -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2 bg-jumbo-yellow px-4 py-2 rounded-full hover:bg-yellow-400 transition shadow-md">
                        <svg class="w-5 h-5 text-jumbo-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span class="font-bold text-jumbo-dark">Naar Winkel</span>
                    </a>
                    
                    <div class="flex items-center space-x-2 text-gray-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span class="font-medium">{{ Auth::user()->name }}</span>
                    </div>
                    
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-500 hover:text-red-400 text-sm transition">
                            Uitloggen
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="border-t border-gray-800">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex items-center space-x-8 h-12">
                    <a href="{{ route('employee.dashboard') }}" class="text-white font-semibold hover:text-jumbo-yellow transition flex items-center gap-2 {{ request()->routeIs('employee.dashboard') ? 'text-jumbo-yellow' : '' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        Dashboard
                    </a>
                    <a href="{{ route('employee.products.index') }}" class="text-gray-400 hover:text-jumbo-yellow transition flex items-center gap-2 {{ request()->routeIs('employee.products.*') ? 'text-jumbo-yellow' : '' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        Producten
                    </a>
                    <a href="{{ route('employee.categories.index') }}" class="text-gray-400 hover:text-jumbo-yellow transition flex items-center gap-2 {{ request()->routeIs('employee.categories.*') ? 'text-jumbo-yellow' : '' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                        Categorieen
                    </a>
                    <a href="{{ route('employee.orders.index') }}" class="text-gray-400 hover:text-jumbo-yellow transition flex items-center gap-2 {{ request()->routeIs('employee.orders.*') ? 'text-jumbo-yellow' : '' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        Bestellingen
                    </a>
                    <a href="{{ route('employee.discounts.index') }}" class="text-gray-400 hover:text-jumbo-yellow transition flex items-center gap-2 {{ request()->routeIs('employee.discounts.*') ? 'text-jumbo-yellow' : '' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        Kortingen
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-green-900/50 border border-green-500 text-green-300 px-4 py-3 rounded-lg relative flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-red-900/50 border border-red-500 text-red-300 px-4 py-3 rounded-lg relative flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                {{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-jumbo-dark text-white mt-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center text-gray-400 text-sm">
                <p>&copy; {{ date('Y') }} Jumbo Supermarkten - Beheer Dashboard</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="{{ route('home') }}" class="hover:text-jumbo-yellow transition">Terug naar winkel</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>