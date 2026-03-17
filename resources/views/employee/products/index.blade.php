@extends('layouts.employee')

@section('title', 'Producten')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-gray-800">🥐 Producten</h1>
    <a href="{{ route('employee.products.create') }}" class="bg-jumbo-yellow text-jumbo-dark font-bold py-2 px-6 rounded-lg hover:bg-yellow-400 transition">
        + Nieuw Product
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Afbeelding</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Categorie</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prijs</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acties</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($products as $product)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center overflow-hidden">
                            @if($product->image_url)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover"
                                     onerror="this.parentElement.innerHTML='<span class=\'text-2xl\'>🥖</span>'">
                            @else
                                <span class="text-2xl">🥖</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-800">{{ $product->name }}</div>
                        <div class="text-sm text-gray-500">{{ Str::limit($product->description, 50) }}</div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $product->category->name ?? '-' }}</td>
                    <td class="px-6 py-4 font-semibold">€{{ number_format($product->price, 2, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        @if($product->available)
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">Beschikbaar</span>
                        @else
                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">Niet beschikbaar</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('employee.products.edit', $product) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                            Bewerken
                        </a>
                        <form action="{{ route('employee.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Weet je zeker dat je dit product wilt verwijderen?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium">
                                Verwijderen
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        Geen producten gevonden
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
