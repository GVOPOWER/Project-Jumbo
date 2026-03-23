<?php

/**
 * AuthController.php - Controller voor medewerker authenticatie
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Controller klasse voor medewerker login, logout en dashboard
 */
class AuthController extends Controller
{
    /**
     * Toon het loginformulier voor medewerkers
     *
     * @return \Illuminate\View\View
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Verwerk de login van een medewerker
     *
     * @param Request $request Het HTTP-verzoek met gebruikersnaam en wachtwoord
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $employee = Employee::where('username', $request->username)->first();

        // Controleer of medewerker bestaat en wachtwoord klopt
        if ($employee && Hash::check($request->password, $employee->password))
        {
            Auth::guard('employee')->login($employee);
            $request->session()->regenerate();

            return redirect()->route('employee.dashboard');
        }

        return back()->withErrors([
            'username' => 'De opgegeven inloggegevens zijn onjuist.',
        ])->withInput($request->only('username'));
    }

    /**
     * Log de medewerker uit en vernietig de sessie
     *
     * @param Request $request Het HTTP-verzoek
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::guard('employee')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('customer.index');
    }

    /**
     * Toon het dashboard met statistieken en recente bestellingen
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        // Verzamel statistieken voor het dashboard
        $stats = [
            'products' => Product::count(),
            'categories' => Category::count(),
            'orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
        ];

        // Haal de 5 meest recente bestellingen op
        $recentOrders = Order::with('user')->orderBy('created_at', 'desc')->take(5)->get();

        return view('employee.dashboard', compact('stats', 'recentOrders'));
    }
}
