<?php

/**
 * BroodjeController.php - Controller voor het tonen van broodjes
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

namespace App\Http\Controllers;

use App\Models\Broodje;
use Illuminate\Http\Request;

/**
 * Controller klasse voor het beheren van broodjes op de welkomstpagina
 */
class BroodjeController extends Controller
{
    /**
     * Toon de welkomstpagina met alle broodjes, eventueel gefilterd op zoekterm
     *
     * @param Request $request Het HTTP-verzoek met optionele zoekterm
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $zoekterm = $request->input('zoekterm');

        // Filter broodjes op naam als er een zoekterm is meegegeven
        $producten = Broodje::when($zoekterm, function ($query, $zoekterm)
        {
            return $query->where('naam', 'like', '%' . $zoekterm . '%');
        })->get();

        return view('welkom', compact('producten'));
    }
}
