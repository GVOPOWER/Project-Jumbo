<?php

/**
 * UserController.php - Controller voor gebruikersbeheer en authenticatie
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Controller klasse voor klant registratie, login, profiel en wachtwoordbeheer
 */
class UserController extends Controller
{
    /**
     * Toon het registratieformulier
     *
     * @return \Illuminate\View\View
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Registreer een nieuwe gebruiker en log deze in
     *
     * @param Request $request Het HTTP-verzoek met gebruikersgegevens
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        // Valideer registratiegegevens
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
        ]);

        // Maak gebruiker aan met gehashed wachtwoord
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer',
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
        ]);

        // Log gebruiker direct in na registratie
        Auth::login($user);

        return redirect()->route('home')->with('success', 'Account aangemaakt!');
    }

    /**
     * Toon het loginformulier voor klanten
     *
     * @return \Illuminate\View\View
     */
    public function showLogin()
    {
        return view('auth.user-login');
    }

    /**
     * Verwerk de login van een klant
     *
     * @param Request $request Het HTTP-verzoek met e-mail en wachtwoord
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Probeer in te loggen met opgegeven gegevens
        if (Auth::attempt($request->only('email', 'password'), $request->filled('remember')))
        {
            $request->session()->regenerate();

            $user = Auth::user();

            // Stuur medewerkers/admins naar het dashboard
            if ($user->isAdmin() || $user->isEmployee())
            {
                return redirect()->route('employee.dashboard');
            }

            return redirect()->route('home')->with('success', 'Welkom terug, ' . $user->name . '!');
        }

        return back()->withErrors([
            'email' => 'De opgegeven inloggegevens zijn onjuist.',
        ])->withInput($request->only('email'));
    }

    /**
     * Log de gebruiker uit en vernietig de sessie
     *
     * @param Request $request Het HTTP-verzoek
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /**
     * Toon de profielpagina van de ingelogde gebruiker
     *
     * @return \Illuminate\View\View
     */
    public function profile()
    {
        return view('auth.profile', ['user' => Auth::user()]);
    }

    /**
     * Werk het profiel van de ingelogde gebruiker bij
     *
     * @param Request $request Het HTTP-verzoek met nieuwe profielgegevens
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
        ]);

        // Werk gebruikersgegevens bij
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
        ]);

        return back()->with('success', 'Profiel bijgewerkt!');
    }

    /**
     * Werk het wachtwoord van de ingelogde gebruiker bij
     *
     * @param Request $request Het HTTP-verzoek met huidig en nieuw wachtwoord
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        // Controleer of het huidige wachtwoord klopt
        if (!Hash::check($request->current_password, $user->password))
        {
            return back()->withErrors(['current_password' => 'Huidig wachtwoord is onjuist.']);
        }

        // Sla nieuw gehashed wachtwoord op
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Wachtwoord bijgewerkt!');
    }
}
