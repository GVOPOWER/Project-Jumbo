<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medewerker Login - Jumbo Bakkerij</title>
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
                    },
                    fontFamily: {
                        'nunito': ['Nunito', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Nunito', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center font-nunito">
    <div class="max-w-md w-full mx-4">
        <div class="bg-white rounded-xl shadow-lg p-8">
            <div class="text-center mb-8">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/8d/Jumbo_Logo.svg/3840px-Jumbo_Logo.svg.png" alt="Jumbo" class="h-12 mx-auto mb-4">
                <h1 class="text-2xl font-bold text-gray-800">🔐 Medewerker Login</h1>
                <p class="text-gray-500 mt-2">Toegang tot het beheerportaal</p>
            </div>

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('employee.login.submit') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Gebruikersnaam</label>
                    <input type="text" name="username" value="{{ old('username') }}" required autofocus
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Wachtwoord</label>
                    <input type="password" name="password" required
                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-jumbo-yellow">
                </div>

                <button type="submit" 
                        class="w-full bg-jumbo-yellow text-jumbo-dark font-bold py-3 px-8 rounded-lg hover:bg-yellow-400 transition">
                    Inloggen
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-700 transition">
                    ← Terug naar de winkel
                </a>
            </div>
        </div>
    </div>
</body>
</html>
