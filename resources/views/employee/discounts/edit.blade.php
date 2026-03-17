@extends('layouts.employee')

@section('title', 'Korting Bewerken')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Korting Bewerken</h1>

    <div class="bg-white rounded-xl shadow-md p-6">
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('employee.discounts.update', $discount) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <!-- Product Selectie -->
            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                <label class="block text-gray-700 font-bold mb-3">Product kiezen</label>
                <select name="product_id" id="product_select"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow"
                        onchange="updateProductInfo()">
                    <option value="">-- Handmatig product --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" 
                                data-price="{{ $product->price }}"
                                data-name="{{ $product->name }}"
                                data-image="{{ $product->image_url }}"
                                {{ old('product_id', $discount->product_id) == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} - EUR {{ number_format($product->price, 2, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Korting Type -->
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-3">Type korting *</label>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($discountTypes as $type => $label)
                        <label class="relative">
                            <input type="radio" name="discount_type" value="{{ $type }}" 
                                   class="peer sr-only" {{ old('discount_type', $discount->discount_type) == $type ? 'checked' : '' }}
                                   onchange="toggleDiscountValue()">
                            <div class="p-3 border-2 rounded-lg cursor-pointer text-center transition
                                        peer-checked:border-jumbo-yellow peer-checked:bg-jumbo-yellow/10
                                        hover:border-gray-400">
                                <span class="font-medium text-sm">{{ $label }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Korting Waarde -->
            <div class="mb-4" id="discount_value_container">
                <label class="block text-gray-700 font-medium mb-2">Korting waarde</label>
                <div class="flex items-center gap-2">
                    <input type="number" name="discount_value" id="discount_value" 
                           value="{{ old('discount_value', $discount->discount_value) }}" step="0.01" min="0"
                           class="w-32 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
                    <span id="discount_unit" class="text-gray-600 font-medium">%</span>
                </div>
            </div>

            <!-- Naam -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Naam</label>
                <input type="text" name="name" value="{{ old('name', $discount->name) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
            </div>

            <!-- Beschrijving -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Beschrijving</label>
                <textarea name="description" rows="2"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">{{ old('description', $discount->description) }}</textarea>
            </div>

            <!-- Prijs -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Originele prijs (EUR)</label>
                <input type="number" name="original_price" id="original_price" 
                       value="{{ old('original_price', $discount->original_price) }}" step="0.01" min="0"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
            </div>

            <!-- Geldig tot -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Geldig tot</label>
                <input type="date" name="valid_until" value="{{ old('valid_until', $discount->valid_until?->format('Y-m-d')) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
            </div>

            <!-- Huidige afbeelding -->
            @if($discount->image_url)
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Huidige afbeelding</label>
                    <img src="{{ $discount->image_url }}" alt="" class="w-24 h-24 object-cover rounded-lg">
                </div>
            @endif

            <!-- Afbeelding -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Nieuwe afbeelding URL</label>
                <input type="url" name="image_url" value="{{ old('image_url', $discount->isExternalImage() ? $discount->image : '') }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
            </div>

            <!-- Actief -->
            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="active" value="1" {{ old('active', $discount->active) ? 'checked' : '' }}
                           class="w-5 h-5 text-jumbo-yellow border-gray-300 rounded focus:ring-jumbo-yellow">
                    <span class="ml-2 text-gray-700 font-medium">Actief</span>
                </label>
            </div>

            <div class="flex space-x-4">
                <button type="submit" 
                        class="bg-jumbo-yellow text-jumbo-dark font-bold py-2 px-6 rounded-lg hover:bg-yellow-400 transition">
                    Wijzigingen Opslaan
                </button>
                <a href="{{ route('employee.discounts.index') }}" 
                   class="bg-gray-200 text-gray-700 font-bold py-2 px-6 rounded-lg hover:bg-gray-300 transition">
                    Annuleren
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function toggleDiscountValue() {
    const type = document.querySelector('input[name="discount_type"]:checked')?.value;
    const container = document.getElementById('discount_value_container');
    const unit = document.getElementById('discount_unit');
    
    if (type === 'percentage') {
        container.style.display = 'block';
        unit.textContent = '%';
    } else if (type === 'fixed') {
        container.style.display = 'block';
        unit.textContent = 'EUR';
    } else {
        container.style.display = 'none';
    }
}

document.addEventListener('DOMContentLoaded', toggleDiscountValue);
</script>
@endsection
