<?php

/**
 * WinkelmandjeController.php - Controller voor het winkelmandje
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Broodje;

/**
 * Controller klasse voor het beheren van het winkelmandje via sessie
 */
class WinkelmandjeController extends Controller
{
    /**
     * Toon het winkelmandje met alle toegevoegde producten
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $winkelmandje = session()->get('winkelmandje', []);
        $producten = Broodje::findMany(array_keys($winkelmandje));

        return view('winkelmandje', compact('producten', 'winkelmandje'));
    }

    /**
     * Voeg een broodje toe aan het winkelmandje
     *
     * @param Request $request Het HTTP-verzoek met broodje_id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function toevoegen(Request $request)
    {
        $broodjeId = $request->input('broodje_id');
        $winkelmandje = session()->get('winkelmandje', []);

        // Verhoog aantal als broodje al in mandje zit, anders voeg toe
        if (isset($winkelmandje[$broodjeId]))
        {
            $winkelmandje[$broodjeId]++;
        }
        else
        {
            $winkelmandje[$broodjeId] = 1;
        }

        session()->put('winkelmandje', $winkelmandje);

        return redirect()->back()->with('success', 'Broodje toegevoegd!');
    }

    /**
     * Verwijder een broodje uit het winkelmandje of verminder het aantal
     *
     * @param Request $request Het HTTP-verzoek met broodje_id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function verwijder(Request $request)
    {
        $broodjeId = $request->input('broodje_id');
        $winkelmandje = session()->get('winkelmandje', []);

        // Verminder het aantal van het broodje
        if (isset($winkelmandje[$broodjeId]))
        {
            $winkelmandje[$broodjeId]--;
        }
        else
        {
            $winkelmandje[$broodjeId] = 1;
        }

        // Verwijder broodje als aantal 0 of minder is
        if ($winkelmandje[$broodjeId] <= 0)
        {
            unset($winkelmandje[$broodjeId]);
        }

        session()->put('winkelmandje', $winkelmandje);

        return redirect()->route('winkelmandje.index')->with('success', 'Broodje verwijderd.');
    }
}
