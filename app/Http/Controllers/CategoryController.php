<?php

/**
 * CategoryController.php - Controller voor categoriebeheer
 *
 * @author  Gio, Abdul
 * @date    2025-01-26
 */

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

/**
 * Controller klasse voor CRUD-operaties op categorieën (medewerker)
 */
class CategoryController extends Controller
{
    /**
     * Toon een overzicht van alle categorieën met aantal producten
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $categories = Category::withCount('products')->get();

        return view('employee.categories.index', compact('categories'));
    }

    /**
     * Toon het formulier om een nieuwe categorie aan te maken
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('employee.categories.create');
    }

    /**
     * Sla een nieuwe categorie op in de database
     *
     * @param Request $request Het HTTP-verzoek met categorienaam
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
        ]);

        // Strip HTML-tags ter bescherming tegen XSS
        Category::create([
            'name' => strip_tags($request->name),
        ]);

        return redirect()->route('employee.categories.index')->with('success', 'Categorie toegevoegd');
    }

    /**
     * Toon het bewerkformulier voor een bestaande categorie
     *
     * @param Category $category De te bewerken categorie
     * @return \Illuminate\View\View
     */
    public function edit(Category $category)
    {
        return view('employee.categories.edit', compact('category'));
    }

    /**
     * Werk een bestaande categorie bij in de database
     *
     * @param Request $request Het HTTP-verzoek met nieuwe categorienaam
     * @param Category $category De te bewerken categorie
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        // Strip HTML-tags ter bescherming tegen XSS
        $category->update([
            'name' => strip_tags($request->name),
        ]);

        return redirect()->route('employee.categories.index')->with('success', 'Categorie bijgewerkt');
    }

    /**
     * Verwijder een categorie als deze geen producten bevat
     *
     * @param Category $category De te verwijderen categorie
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Category $category)
    {
        // Controleer of de categorie nog producten bevat
        if ($category->products()->count() > 0)
        {
            return redirect()->route('employee.categories.index')
                ->with('error', 'Categorie bevat nog producten');
        }

        $category->delete();

        return redirect()->route('employee.categories.index')->with('success', 'Categorie verwijderd');
    }
}
