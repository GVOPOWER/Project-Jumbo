<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();

        return view('employee.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('employee.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
        ]);

        Category::create([
            'name' => strip_tags($request->name),
        ]);

        return redirect()->route('employee.categories.index')->with('success', 'Categorie toegevoegd');
    }

    public function edit(Category $category)
    {
        return view('employee.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update([
            'name' => strip_tags($request->name),
        ]);

        return redirect()->route('employee.categories.index')->with('success', 'Categorie bijgewerkt');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->count() > 0) {
            return redirect()->route('employee.categories.index')
                ->with('error', 'Categorie bevat nog producten');
        }

        $category->delete();

        return redirect()->route('employee.categories.index')->with('success', 'Categorie verwijderd');
    }
}
