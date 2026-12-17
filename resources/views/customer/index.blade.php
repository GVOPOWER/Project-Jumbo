@extends('layouts.app')

@section('title', 'Producten - Jumbo Bakkerij')

@section('content')
<div class="bg-white min-h-screen">
    <div class="max-w-7xl mx-auto px-4 py-6">
        <div class="flex gap-8">
            <!-- Sidebar - Categories -->
            <aside class="w-64 flex-shrink-0 hidden lg:block">
                <div class="sticky top-24">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-bold text-gray-800">Categorieën</h2>
                        <button class="text-gray-400 hover:text-gray-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <nav class="space-y-1">
                        <a href="{{ route('products.index') }}" 
                           class="flex items-center justify-between py-2 px-3 rounded-lg transition {{ !request('category') ? 'bg-jumbo-yellow/20 text-jumbo-dark font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                            <span>Alle bakkerijproducten</span>
                            <span class="text-sm text-gray-400">({{ $categories->sum('products_count') }})</span>
                        </a>
                        
                        @foreach($categories as $category)
                            <a href="{{ route('products.index', ['category' => $category->id]) }}" 
                               class="flex items-center justify-between py-2 px-3 rounded-lg transition {{ request('category') == $category->id ? 'bg-jumbo-yellow/20 text-jumbo-dark font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                                <span>{{ $category->name }}</span>
                                <span class="text-sm text-gray-400">({{ $category->products_count }})</span>
                            </a>
                        @endforeach
                    </nav>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="flex-1">
                <!-- Page Title -->
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-900">Producten</h1>
                    <p class="text-gray-500 mt-1">{{ $products->total() }} {{ $products->total() === 1 ? 'product' : 'producten' }} gevonden</p>
                </div>

                <!-- Category Cards - Horizontal Scroll -->
                <div class="mb-8 relative">
                    <div class="flex gap-4 overflow-x-auto pb-4 scrollbar-hide">
                        <!-- Eerder gekocht -->
                        @auth
                        <a href="#" class="flex-shrink-0 w-36 p-4 bg-white border-2 border-gray-200 rounded-xl hover:border-jumbo-yellow transition text-center group">
                            <div class="w-12 h-12 mx-auto mb-2 flex items-center justify-center text-gray-400 group-hover:text-jumbo-dark">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Eerder gekocht</span>
                        </a>
                        @endauth

                        @foreach($categories as $category)
                        <a href="{{ route('products.index', ['category' => $category->id]) }}" 
                           class="flex-shrink-0 w-36 p-4 bg-white border-2 rounded-xl transition text-center group {{ request('category') == $category->id ? 'border-jumbo-yellow bg-jumbo-yellow/5' : 'border-gray-200 hover:border-jumbo-yellow' }}">
                            <div class="w-16 h-16 mx-auto mb-2 flex items-center justify-center">
                                @if($category->name == 'Brood')
                                    <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?w=100&h=100&fit=crop" alt="Brood" class="w-full h-full object-cover rounded-lg">
                                @elseif($category->name == 'Gebak')
                                    <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=100&h=100&fit=crop" alt="Gebak" class="w-full h-full object-cover rounded-lg">
                                @elseif($category->name == 'Koeken')
                                    <img src="https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=100&h=100&fit=crop" alt="Koeken" class="w-full h-full object-cover rounded-lg">
                                @else
                                    <span class="text-4xl">🥐</span>
                                @endif
                            </div>
                            <span class="text-sm font-medium text-gray-700">{{ $category->name }}</span>
                        </a>
                        @endforeach
                    </div>
                    
                    <!-- Scroll Arrow -->
                    <button class="absolute right-0 top-1/2 -translate-y-1/2 w-10 h-10 bg-white rounded-full shadow-lg flex items-center justify-center text-gray-400 hover:text-gray-600 border border-gray-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </button>
                </div>

                <!-- Sort Dropdown -->
                <div class="flex justify-end mb-6">
                    <div class="relative">
                        <select onchange="window.location.href=this.value" 
                                class="appearance-none bg-white border border-gray-300 rounded-lg px-4 py-2 pr-10 text-gray-700 focus:outline-none focus:border-jumbo-yellow cursor-pointer">
                            <option value="{{ route('products.index', array_merge(request()->query(), ['sort' => 'name'])) }}" {{ request('sort') == 'name' ? 'selected' : '' }}>Sorteren</option>
                            <option value="{{ route('products.index', array_merge(request()->query(), ['sort' => 'price_asc'])) }}" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Prijs laag-hoog</option>
                            <option value="{{ route('products.index', array_merge(request()->query(), ['sort' => 'price_desc'])) }}" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Prijs hoog-laag</option>
                            <option value="{{ route('products.index', array_merge(request()->query(), ['sort' => 'name'])) }}" {{ request('sort') == 'name' ? 'selected' : '' }}>Naam A-Z</option>
                        </select>
                        <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Section Title -->
                <h2 class="text-xl font-bold text-gray-900 mb-6">
                    @if(request('category'))
                        {{ $categories->firstWhere('id', request('category'))->name ?? 'Producten' }}
                    @else
                        Nu populair
                    @endif
                </h2>

                <!-- Products Grid -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                    @forelse($products as $product)
                    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-lg transition group relative">
                        <!-- Product Image -->
                        <div class="aspect-square bg-gray-50 flex items-center justify-center relative overflow-hidden p-4">
                            @if($product->image_url)
                                <img src="{{ $product->image_url }}" 
                                     alt="{{ $product->name }}"
                                     class="max-w-full max-h-full object-contain group-hover:scale-105 transition duration-300"
                                     onerror="this.parentElement.innerHTML='<span class=\'text-6xl\'>🥖</span>'">
                            @else
                                <span class="text-6xl">🥖</span>
                            @endif
                            
                            <!-- Badge -->
                            @if(isset($discounts[$product->id]))
                            <div class="absolute top-2 left-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded flex items-center gap-1">
                                <span>🏷️</span> {{ $discounts[$product->id]->discount_label }}
                            </div>
                            @elseif($product->created_at->diffInDays(now()) < 7)
                            <div class="absolute top-2 left-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded flex items-center gap-1">
                                <span>📺</span> Nieuw
                            </div>
                            @endif
                            
                            @if(!$product->available)
                            <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                                <span class="text-white font-bold text-sm bg-red-500 px-3 py-1 rounded-full">Uitverkocht</span>
                            </div>
                            @endif
                        </div>
                        
                        <!-- Product Info -->
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-800 text-sm mb-1 line-clamp-2 min-h-[2.5rem]">{{ $product->name }}</h3>
                            
                            @if($product->description)
                            <p class="text-xs text-gray-400 mb-2 line-clamp-1">{{ Str::limit($product->description, 30) }}</p>
                            @endif
                            
                            <!-- Price -->
                            <div class="flex items-baseline gap-1 mb-3 flex-wrap">
                                @if(isset($discounts[$product->id]))
                                    @php $discount = $discounts[$product->id]; @endphp
                                    <span class="text-xl font-bold text-red-600">{{ number_format(floor($discount->discount_price), 0) }}</span>
                                    <span class="text-sm font-bold text-red-600">{{ str_pad(($discount->discount_price * 100) % 100, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="text-sm text-gray-400 line-through ml-1">€{{ number_format($product->price, 2, ',', '.') }}</span>
                                @else
                                    <span class="text-xl font-bold text-gray-900">{{ number_format(floor($product->price), 0) }}</span>
                                    <span class="text-sm font-bold text-gray-900">{{ str_pad(($product->price * 100) % 100, 2, '0', STR_PAD_LEFT) }}</span>
                                @endif
                                @if($product->unit_price)
                                <span class="text-xs text-gray-400 ml-1">{{ $product->unit_price }}</span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="absolute bottom-4 right-4 flex items-center gap-2">
                            <!-- Favorite Button -->
                            <button class="w-10 h-10 rounded-full border border-gray-200 flex items-center justify-center text-gray-400 hover:text-red-500 hover:border-red-500 transition bg-white">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </button>
                            
                            <!-- Add to Cart Button -->
                            @if($product->available)
                            <form action="{{ route('cart.add', $product) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" 
                                        class="w-10 h-10 rounded-full bg-green-600 hover:bg-green-700 flex items-center justify-center text-white transition shadow-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                </button>
                            </form>
                            @else
                            <button disabled class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-white cursor-not-allowed">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path>
                                </svg>
                            </button>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center py-16">
                        <span class="text-8xl mb-4 block">🥖</span>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Geen producten gevonden</h3>
                        <p class="text-gray-500">Er zijn momenteel geen producten in deze categorie.</p>
                        <a href="{{ route('products.index') }}" class="inline-block mt-4 bg-jumbo-yellow text-jumbo-dark font-bold py-2 px-6 rounded-lg hover:bg-yellow-400 transition">
                            Bekijk alle producten
                        </a>
                    </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($products->hasPages())
                <div class="mt-8 flex justify-center">
                    {{ $products->withQueryString()->links() }}
                </div>
                @endif
            </main>
        </div>
    </div>
</div>

<style>
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
@endsection