<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account maken - Jumbo</title>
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
        body { font-family: 'Nunito', sans-serif; }
        .floating-label {
            position: relative;
        }
        .floating-label input {
            padding-top: 1.5rem;
        }
        .floating-label label {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            transition: all 0.2s;
            pointer-events: none;
            color: #6b7280;
        }
        .floating-label input:focus + label,
        .floating-label input:not(:placeholder-shown) + label {
            top: 0.75rem;
            font-size: 0.75rem;
            transform: translateY(0);
        }
        .password-popup {
            display: none;
            position: absolute;
            left: calc(100% + 1rem);
            top: 0;
            width: 280px;
            background: white;
            border-radius: 1rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            padding: 1.5rem;
            z-index: 10;
        }
        .password-popup::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 20px;
            width: 0;
            height: 0;
            border-top: 8px solid transparent;
            border-bottom: 8px solid transparent;
            border-right: 8px solid white;
        }
        .floating-label:focus-within .password-popup {
            display: block;
        }
        @media (max-width: 768px) {
            .password-popup {
                position: relative;
                left: 0;
                width: 100%;
                margin-top: 0.5rem;
                display: block !important;
            }
            .password-popup::before {
                display: none;
            }
        }
        .requirement {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.25rem 0;
        }
        .requirement.valid {
            color: #22c55e;
        }
        .requirement.invalid {
            color: #6b7280;
        }
        .check-circle {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .requirement.valid .check-circle {
            background: #22c55e;
            color: white;
        }
        .requirement.invalid .check-circle {
            background: #e5e7eb;
            color: #9ca3af;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center font-nunito py-8">
    <div class="bg-white rounded-2xl shadow-xl p-8 w-full max-w-md mx-4">
        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="{{ route('home') }}">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/8d/Jumbo_Logo.svg/3840px-Jumbo_Logo.svg.png" 
                     alt="Jumbo" class="h-12 mx-auto">
            </a>
        </div>

        <!-- Title -->
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Maak een account</h1>
        <p class="text-gray-600 mb-6">Een account is binnen een paar stappen aangemaakt.</p>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('user.register.submit') }}" method="POST" class="space-y-4">
            @csrf
            
            <!-- Name Field -->
            <div class="floating-label">
                <input type="text" name="name" id="name" required autofocus
                       placeholder=" "
                       value="{{ old('name') }}"
                       class="w-full border-2 border-gray-300 rounded-full px-4 py-4 focus:outline-none focus:border-jumbo-dark transition">
                <label for="name">Voornaam*</label>
            </div>

            <!-- Last Name Field -->
            <div class="floating-label">
                <input type="text" name="last_name" id="last_name"
                       placeholder=" "
                       value="{{ old('last_name') }}"
                       class="w-full border-2 border-gray-300 rounded-full px-4 py-4 focus:outline-none focus:border-jumbo-dark transition">
                <label for="last_name">Achternaam</label>
            </div>

            <!-- Email Field -->
            <div class="floating-label">
                <input type="email" name="email" id="email" required
                       placeholder=" "
                       value="{{ old('email') }}"
                       class="w-full border-2 border-gray-300 rounded-full px-4 py-4 focus:outline-none focus:border-jumbo-dark transition">
                <label for="email">E-mailadres*</label>
            </div>

            <!-- Password Field with Requirements Popup -->
            <div class="floating-label relative">
                <input type="password" name="password" id="password" required
                       placeholder=" "
                       oninput="checkPasswordRequirements()"
                       class="w-full border-2 border-gray-300 rounded-full px-4 py-4 pr-12 focus:outline-none focus:border-jumbo-dark transition">
                <label for="password">Wachtwoord*</label>
                <button type="button" onclick="togglePassword('password')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <svg id="eye-icon-password" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                </button>
                
                <!-- Password Requirements Popup -->
                <div class="password-popup" id="passwordPopup">
                    <h3 class="font-bold text-gray-800 mb-3">Wachtwoord eisen</h3>
                    <div class="space-y-1">
                        <div class="requirement invalid" id="req-length">
                            <span class="check-circle">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </span>
                            <span>Minstens 8 tekens</span>
                        </div>
                        <div class="requirement invalid" id="req-uppercase">
                            <span class="check-circle">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </span>
                            <span>Minstens 1 hoofdletter</span>
                        </div>
                        <div class="requirement invalid" id="req-lowercase">
                            <span class="check-circle">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </span>
                            <span>Minstens 1 kleine letter</span>
                        </div>
                        <div class="requirement invalid" id="req-special">
                            <span class="check-circle">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </span>
                            <span>Minstens 1 speciaal teken (!@#$%^&*)</span>
                        </div>
                        <div class="requirement invalid" id="req-number">
                            <span class="check-circle">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </span>
                            <span>Minstens 1 cijfer</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Confirm Password Field -->
            <div class="floating-label relative">
                <input type="password" name="password_confirmation" id="password_confirmation" required
                       placeholder=" "
                       class="w-full border-2 border-gray-300 rounded-full px-4 py-4 pr-12 focus:outline-none focus:border-jumbo-dark transition">
                <label for="password_confirmation">Wachtwoord bevestigen*</label>
                <button type="button" onclick="togglePassword('password_confirmation')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                    <svg id="eye-icon-password_confirmation" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                </button>
            </div>

            <!-- Submit Button -->
            <button type="submit" 
                    class="w-full bg-jumbo-yellow text-jumbo-dark font-bold py-4 rounded-full hover:bg-yellow-400 transition text-lg mt-6">
                Account maken
            </button>
        </form>

        <!-- Login Link -->
        <div class="mt-6 text-center">
            <span class="text-gray-600">Al een account?</span>
            <a href="{{ route('login') }}" class="font-bold text-gray-800 hover:underline ml-1">
                Inloggen
            </a>
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const input = document.getElementById(fieldId);
            const icon = document.getElementById('eye-icon-' + fieldId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
            }
        }

        function checkPasswordRequirements() {
            const password = document.getElementById('password').value;
            
            // Check each requirement
            updateRequirement('req-length', password.length >= 8);
            updateRequirement('req-uppercase', /[A-Z]/.test(password));
            updateRequirement('req-lowercase', /[a-z]/.test(password));
            updateRequirement('req-special', /[!@#$%^&*(),.?":{}|<>]/.test(password));
            updateRequirement('req-number', /[0-9]/.test(password));
        }

        function updateRequirement(id, isValid) {
            const element = document.getElementById(id);
            if (isValid) {
                element.classList.remove('invalid');
                element.classList.add('valid');
            } else {
                element.classList.remove('valid');
                element.classList.add('invalid');
            }
        }
    </script>
</body>
</html>
