@extends('layouts.employee')

@section('title', 'Categorie Bewerken')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">✏️ Categorie Bewerken</h1>

    <div class="bg-white rounded-xl shadow-md p-6">
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('employee.categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Naam *</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Beschrijving</label>
                <textarea name="description" rows="3"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="flex space-x-4">
                <button type="submit" 
                        class="bg-jumbo-yellow text-jumbo-dark font-bold py-2 px-6 rounded-lg hover:bg-yellow-400 transition">
                    Wijzigingen opslaan
                </button>
                <a href="{{ route('employee.categories.index') }}" 
                   class="bg-gray-200 text-gray-700 font-bold py-2 px-6 rounded-lg hover:bg-gray-300 transition">
                    Annuleren
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
