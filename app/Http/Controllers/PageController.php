<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function aanbiedingen()
    {
        $aanbiedingen = Discount::where('active', true)->orderBy('created_at', 'desc')->get();
        return view('pages.aanbiedingen', compact('aanbiedingen'));
    }

    public function recepten()
    {
        $recepten = [
            ['name' => 'Huisgemaakte Croissants', 'slug' => 'huisgemaakte-croissants', 'tijd' => '45 min', 'ingredienten' => 8, 'image' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&h=400&fit=crop'],
            ['name' => 'Chocolade Broodjes', 'slug' => 'chocolade-broodjes', 'tijd' => '30 min', 'ingredienten' => 6, 'image' => 'https://images.unsplash.com/photo-1509365465985-25d11c17e812?w=400&h=400&fit=crop'],
            ['name' => 'Klassieke Appeltaart', 'slug' => 'klassieke-appeltaart', 'tijd' => '60 min', 'ingredienten' => 10, 'image' => 'https://images.unsplash.com/photo-1568571780765-9276ac8b75a2?w=400&h=400&fit=crop'],
            ['name' => 'Pistoletjes', 'slug' => 'pistoletjes', 'tijd' => '25 min', 'ingredienten' => 5, 'image' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400&h=400&fit=crop'],
            ['name' => 'Krentenbol', 'slug' => 'krentenbol', 'tijd' => '35 min', 'ingredienten' => 7, 'image' => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop'],
        ];
        $tipRecept = [
            'name' => 'Boterkoek',
            'slug' => 'boterkoek',
            'tijd' => '40 min',
            'type' => 'Gebak',
            'personen' => 8,
            'reviews' => 127,
            'description' => 'Een heerlijke traditionele Nederlandse boterkoek. Krokant aan de buitenkant, zacht en boterig van binnen. Perfect bij een kopje koffie of thee!',
            'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=800&h=600&fit=crop'
        ];
        return view('pages.recepten', compact('recepten', 'tipRecept'));
    }

    public function receptDetail($slug)
    {
        $recepten = [
            'huisgemaakte-croissants' => ['name' => 'Huisgemaakte Croissants', 'slug' => 'huisgemaakte-croissants', 'tijd' => '45 min', 'baktijd' => '20 min', 'moeilijkheid' => 'Gemiddeld', 'porties' => 8, 'image' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=800&h=600&fit=crop', 'ingredienten' => ['500g bloem', '10g zout', '80g suiker', '10g gist', '300ml melk', '250g roomboter'], 'stappen' => ['Meng bloem, zout, suiker en gist.', 'Voeg melk toe en kneed tot glad deeg.', 'Laat 1 uur rijzen.', 'Rol uit en vouw met boter.', 'Snijd driehoeken en rol op.', 'Laat nogmaals rijzen en bak op 200C.']],
            'chocolade-broodjes' => ['name' => 'Chocolade Broodjes', 'slug' => 'chocolade-broodjes', 'tijd' => '30 min', 'baktijd' => '15 min', 'moeilijkheid' => 'Makkelijk', 'porties' => 12, 'image' => 'https://images.unsplash.com/photo-1509365465985-25d11c17e812?w=800&h=600&fit=crop', 'ingredienten' => ['400g bloem', '7g gist', '50g suiker', '250ml melk', '50g boter', '200g chocolade'], 'stappen' => ['Maak deeg van bloem, gist, suiker, melk en boter.', 'Laat 45 minuten rijzen.', 'Verdeel in 12 stukken.', 'Vul elk met chocolade.', 'Laat nogmaals rijzen.', 'Bak op 180C tot goudbruin.']],
            'klassieke-appeltaart' => ['name' => 'Klassieke Appeltaart', 'slug' => 'klassieke-appeltaart', 'tijd' => '60 min', 'baktijd' => '45 min', 'moeilijkheid' => 'Gemiddeld', 'porties' => 10, 'image' => 'https://images.unsplash.com/photo-1568571780765-9276ac8b75a2?w=800&h=600&fit=crop', 'ingredienten' => ['300g bloem', '200g boter', '100g suiker', '1 ei', '1kg appels', 'kaneel', 'rozijnen'], 'stappen' => ['Maak kruimeldeeg.', 'Bekleed springvorm.', 'Schil en snijd appels.', 'Meng met suiker, kaneel en rozijnen.', 'Vul de taart.', 'Maak kruimels voor de bovenkant.', 'Bak 45 min op 180C.']],
            'pistoletjes' => ['name' => 'Pistoletjes', 'slug' => 'pistoletjes', 'tijd' => '25 min', 'baktijd' => '15 min', 'moeilijkheid' => 'Makkelijk', 'porties' => 12, 'image' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=800&h=600&fit=crop', 'ingredienten' => ['500g bloem', '10g zout', '7g gist', '350ml water'], 'stappen' => ['Meng alle ingredienten.', 'Kneed 10 minuten.', 'Laat 1 uur rijzen.', 'Vorm 12 bolletjes.', 'Laat nogmaals rijzen.', 'Bak op 220C.']],
            'krentenbol' => ['name' => 'Krentenbol', 'slug' => 'krentenbol', 'tijd' => '35 min', 'baktijd' => '20 min', 'moeilijkheid' => 'Makkelijk', 'porties' => 10, 'image' => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=800&h=600&fit=crop', 'ingredienten' => ['500g bloem', '7g gist', '50g suiker', '250ml melk', '75g boter', '150g krenten'], 'stappen' => ['Maak zoet deeg.', 'Voeg krenten toe.', 'Laat rijzen.', 'Vorm bollen.', 'Laat nogmaals rijzen.', 'Bak op 190C.']],
            'boterkoek' => ['name' => 'Boterkoek', 'slug' => 'boterkoek', 'tijd' => '40 min', 'baktijd' => '30 min', 'moeilijkheid' => 'Makkelijk', 'porties' => 8, 'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=800&h=600&fit=crop', 'ingredienten' => ['250g bloem', '200g roomboter', '200g suiker', '1 ei', 'snuf zout'], 'stappen' => ['Meng boter en suiker.', 'Voeg ei toe.', 'Meng met bloem en zout.', 'Druk in bakvorm.', 'Bestrijk met ei.', 'Bak 30 min op 175C.']],
        ];
        if (!isset($recepten[$slug])) { abort(404); }
        $recept = $recepten[$slug];
        return view('pages.recept-detail', compact('recept'));
    }

    public function service()
    {
        return view('pages.service');
    }
}