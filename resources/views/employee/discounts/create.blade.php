@extends('layouts.employee')

@section('title', 'Nieuwe Korting')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Nieuwe Korting</h1>

    <div class="bg-white rounded-xl shadow-md p-6">
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('employee.discounts.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- Product Selectie -->
            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                <label class="block text-gray-700 font-bold mb-3">Product kiezen</label>
                <select name="product_id" id="product_select"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow"
                        onchange="updateProductInfo()">
                    <option value="">-- Kies een product of voer handmatig in --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" 
                                data-price="{{ $product->price }}"
                                data-name="{{ $product->name }}"
                                data-image="{{ $product->image_url }}"
                                {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} - EUR {{ number_format($product->price, 2, ',', '.') }}
                        </option>
                    @endforeach
                </select>
                <p class="text-gray-500 text-sm mt-2">Selecteer een product om automatisch de prijs en afbeelding over te nemen</p>
            </div>

            <!-- Product Preview -->
            <div id="product_preview" class="mb-6 p-4 bg-jumbo-yellow/10 rounded-lg hidden">
                <div class="flex items-center gap-4">
                    <img id="preview_image" src="" alt="" class="w-20 h-20 object-cover rounded-lg">
                    <div>
                        <p id="preview_name" class="font-bold text-gray-800"></p>
                        <p id="preview_price" class="text-gray-600"></p>
                    </div>
                </div>
            </div>

            <!-- Korting Type -->
            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-3">Type korting *</label>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    @foreach($discountTypes as $type => $label)
                        <label class="relative">
                            <input type="radio" name="discount_type" value="{{ $type }}" 
                                   class="peer sr-only" {{ old('discount_type', 'percentage') == $type ? 'checked' : '' }}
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

            <!-- Korting Waarde (alleen voor percentage/fixed) -->
            <div class="mb-4" id="discount_value_container">
                <label class="block text-gray-700 font-medium mb-2">Korting waarde</label>
                <div class="flex items-center gap-2">
                    <input type="number" name="discount_value" id="discount_value" 
                           value="{{ old('discount_value', 10) }}" step="0.01" min="0"
                           class="w-32 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
                    <span id="discount_unit" class="text-gray-600 font-medium">%</span>
                </div>
                <p class="text-gray-500 text-sm mt-1">Voor percentage: bijv. 25 voor 25% korting</p>
            </div>

            <!-- Aangepaste naam (optioneel) -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Aangepaste naam (optioneel)</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow"
                       placeholder="Laat leeg om productnaam te gebruiken">
            </div>

            <!-- Beschrijving -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Beschrijving (optioneel)</label>
                <textarea name="description" rows="2"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow"
                          placeholder="Extra informatie over de aanbieding">{{ old('description') }}</textarea>
            </div>

            <!-- Handmatige prijs (als geen product geselecteerd) -->
            <div class="mb-4" id="manual_price_container">
                <label class="block text-gray-700 font-medium mb-2">Originele prijs (EUR)</label>
                <input type="number" name="original_price" id="original_price" 
                       value="{{ old('original_price') }}" step="0.01" min="0"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow"
                       placeholder="Wordt automatisch ingevuld bij productselectie">
            </div>

            <!-- Geldig tot -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Geldig tot</label>
                <input type="date" name="valid_until" value="{{ old('valid_until') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
                <p class="text-gray-500 text-sm mt-1">Laat leeg voor onbeperkt</p>
            </div>

            <!-- Afbeelding -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Afbeelding URL (optioneel)</label>
                <input type="url" name="image_url" value="{{ old('image_url') }}" 
                       placeholder="Laat leeg om productafbeelding te gebruiken"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
            </div>

            <!-- Actief -->
            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="active" value="1" {{ old('active', true) ? 'checked' : '' }}
                           class="w-5 h-5 text-jumbo-yellow border-gray-300 rounded focus:ring-jumbo-yellow">
                    <span class="ml-2 text-gray-700 font-medium">Actief (zichtbaar op website)</span>
                </label>
            </div>

            <div class="flex space-x-4">
                <button type="submit" 
                        class="bg-jumbo-yellow text-jumbo-dark font-bold py-2 px-6 rounded-lg hover:bg-yellow-400 transition">
                    Korting Toevoegen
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
function updateProductInfo() {
    const select = document.getElementById('product_select');
    const option = select.options[select.selectedIndex];
    const preview = document.getElementById('product_preview');
    const priceInput = document.getElementById('original_price');
    
    if (option.value) {
        const price = option.dataset.price;
        const name = option.dataset.name;
        const image = option.dataset.image;
        
        document.getElementById('preview_name').textContent = name;
        document.getElementById('preview_price').textContent = 'EUR ' + parseFloat(price).toFixed(2).replace('.', ',');
        document.getElementById('preview_image').src = image || '';
        preview.classList.remove('hidden');
        
        priceInput.value = price;
    } else {
        preview.classList.add('hidden');
        priceInput.value = '';
    }
}

function toggleDiscountValue() {
    const type = document.querySelector('input[name="discount_type"]:checked').value;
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

document.addEventListener('DOMContentLoaded', function() {
    updateProductInfo();
    toggleDiscountValue();
});
</script>
@endsection
