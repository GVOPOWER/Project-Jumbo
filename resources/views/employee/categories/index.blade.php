@extends('layouts.employee')

@section('title', 'Categorieën')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h1 class="text-3xl font-bold text-gray-800">📁 Categorieën</h1>
    <a href="{{ route('employee.categories.create') }}" class="bg-jumbo-yellow text-jumbo-dark font-bold py-2 px-6 rounded-lg hover:bg-yellow-400 transition">
        + Nieuwe Categorie
    </a>
</div>

<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Naam</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Beschrijving</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Producten</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acties</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($categories as $category)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $category->name }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $category->description ?: '-' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-medium">
                            {{ $category->products_count }} producten
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('employee.categories.edit', $category) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                            Bewerken
                        </a>
                        <form action="{{ route('employee.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Weet je zeker dat je deze categorie wilt verwijderen? Alle producten in deze categorie worden ook verwijderd.')">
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
                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                        Geen categorieën gevonden
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
