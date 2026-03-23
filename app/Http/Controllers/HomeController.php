<?php

/**
 * HomeController.php - Controller voor het dashboard van ingelogde gebruikers
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Controller klasse voor het tonen van het gebruikersdashboard
 */
class HomeController extends Controller
{
    /**
     * Maak een nieuwe controller instantie aan met auth middleware
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Toon het dashboard voor ingelogde gebruikers
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }
}
