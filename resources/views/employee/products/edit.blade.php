@extends('layouts.employee')

@section('title', 'Product Bewerken')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">✏️ Product Bewerken</h1>

    <div class="bg-white rounded-xl shadow-md p-6">
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('employee.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Naam *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Beschrijving</label>
                <textarea name="description" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Prijs (€) *</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Categorie *</label>
                    <select name="category_id" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
                        <option value="">Selecteer...</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if($product->image_url)
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Huidige afbeelding</label>
                    <div class="w-32 h-32 bg-gray-100 rounded-lg overflow-hidden">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover"
                             onerror="this.parentElement.innerHTML='<span class=\'text-4xl flex items-center justify-center h-full\'>🥖</span>'">
                    </div>
                </div>
            @endif

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Nieuwe afbeelding uploaden</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
                <p class="text-gray-500 text-sm mt-1">Laat leeg om huidige te behouden, of gebruik een URL hieronder</p>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Afbeelding URL (extern)</label>
                <input type="url" name="image_url" value="{{ old('image_url', $product->isExternalImage() ? $product->image : '') }}" 
                       placeholder="https://example.com/image.jpg"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
                <p class="text-gray-500 text-sm mt-1">Laat leeg om huidige te behouden of om een bestand te uploaden</p>
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="hidden" name="available" value="0">
                    <input type="checkbox" name="available" value="1" {{ old('available', $product->available) ? 'checked' : '' }}
                           class="w-5 h-5 text-jumbo-yellow border-gray-300 rounded focus:ring-jumbo-yellow">
                    <span class="ml-2 text-gray-700 font-medium">Beschikbaar</span>
                </label>
            </div>

            <div class="flex space-x-4">
                <button type="submit" 
                        class="bg-jumbo-yellow text-jumbo-dark font-bold py-2 px-6 rounded-lg hover:bg-yellow-400 transition">
                    Wijzigingen opslaan
                </button>
                <a href="{{ route('employee.products.index') }}" 
                   class="bg-gray-200 text-gray-700 font-bold py-2 px-6 rounded-lg hover:bg-gray-300 transition">
                    Annuleren
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
