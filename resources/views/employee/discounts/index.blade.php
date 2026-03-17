@extends('layouts.employee')

@section('title', 'Kortingen Beheren')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Kortingen & Aanbiedingen</h1>
    <a href="{{ route('employee.discounts.create') }}" 
       class="bg-jumbo-yellow text-jumbo-dark font-bold py-2 px-6 rounded-lg hover:bg-yellow-400 transition flex items-center gap-2">
        <span>+</span> Nieuwe Korting
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if($discounts->isEmpty())
    <div class="bg-white rounded-xl shadow-md p-12 text-center">
        <span class="text-6xl mb-4 block"></span>
        <h2 class="text-xl font-semibold text-gray-700 mb-2">Nog geen kortingen</h2>
        <p class="text-gray-500 mb-6">Voeg je eerste korting of aanbieding toe om te beginnen.</p>
        <a href="{{ route('employee.discounts.create') }}" 
           class="inline-block bg-jumbo-yellow text-jumbo-dark font-bold py-2 px-6 rounded-lg hover:bg-yellow-400 transition">
            Eerste korting toevoegen
        </a>
    </div>
@else
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prijs</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Geldig tot</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acties</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($discounts as $discount)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-12 h-12 flex-shrink-0 mr-4 bg-gray-100 rounded-lg overflow-hidden">
                                @if($discount->image_url)
                                    <img src="{{ $discount->image_url }}" alt="" class="w-full h-full object-cover">
                                @elseif($discount->product?->image_url)
                                    <img src="{{ $discount->product->image_url }}" alt="" class="w-full h-full object-cover">
                                @else
                                    <span class="flex items-center justify-center h-full text-2xl"></span>
                                @endif
                            </div>
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $discount->display_name }}</div>
                                @if($discount->product)
                                    <div class="text-xs text-gray-400">Gekoppeld product</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 text-xs font-bold rounded-full 
                            @if(in_array($discount->discount_type, ['1+1', '2e_gratis']))
                                bg-green-100 text-green-800
                            @elseif($discount->discount_type == '2e_helft')
                                bg-blue-100 text-blue-800
                            @else
                                bg-red-100 text-red-800
                            @endif
                        ">
                            {{ $discount->discount_label }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm">
                            <span class="text-gray-400 line-through">EUR {{ number_format($discount->original_price, 2, ',', '.') }}</span>
                            <span class="ml-2 font-bold text-green-600">EUR {{ number_format($discount->discount_price, 2, ',', '.') }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $discount->valid_until ? $discount->valid_until->format('d-m-Y') : 'Onbeperkt' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($discount->active)
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Actief</span>
                        @else
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">Inactief</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="{{ route('employee.discounts.edit', $discount) }}" class="text-blue-600 hover:text-blue-900 mr-4">Bewerken</a>
                        <form action="{{ route('employee.discounts.destroy', $discount) }}" method="POST" class="inline" onsubmit="return confirm('Weet je zeker dat je deze korting wilt verwijderen?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Verwijderen</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
