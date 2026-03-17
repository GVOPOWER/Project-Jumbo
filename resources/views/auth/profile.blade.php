@extends('layouts.app')

@section('title', 'Mijn Profiel - Jumbo Bakkerij')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">👤 Mijn Profiel</h1>

    <div class="bg-white rounded-xl shadow-md p-8">
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('user.profile.update') }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Naam</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">E-mail</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Telefoon</label>
                <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow"
                       placeholder="Optioneel">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Adres</label>
                <input type="text" name="address" value="{{ old('address', $user->address) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow"
                       placeholder="Optioneel">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Postcode</label>
                    <input type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow"
                           placeholder="Optioneel">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Stad</label>
                    <input type="text" name="city" value="{{ old('city', $user->city) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow"
                           placeholder="Optioneel">
                </div>
            </div>

            <hr class="my-6">

            <h3 class="text-lg font-semibold text-gray-800 mb-4">Wachtwoord wijzigen (optioneel)</h3>

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Nieuw wachtwoord</label>
                <input type="password" name="password"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow"
                       placeholder="Laat leeg om te behouden">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Wachtwoord bevestigen</label>
                <input type="password" name="password_confirmation"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow"
                       placeholder="Laat leeg om te behouden">
            </div>

            <button type="submit" 
                    class="w-full bg-jumbo-yellow text-jumbo-dark font-bold py-3 px-8 rounded-lg hover:bg-yellow-400 transition">
                Profiel bijwerken
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-gray-200">
            <p class="text-gray-600 text-sm">
                <strong>Rol:</strong> 
                {{ $user->role === 'admin' ? 'Administrator' : ($user->role === 'employee' ? 'Medewerker' : 'Klant') }}
            </p>
            <p class="text-gray-600 text-sm mt-1">
                <strong>Account aangemaakt:</strong> {{ $user->created_at->format('d-m-Y') }}
            </p>
        </div>
    </div>
</div>
@endsection
