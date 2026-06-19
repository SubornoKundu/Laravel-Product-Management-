<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        Category::create($validated);

        session()->flash('success', 'Category "' . $validated['name'] . '" created successfully!');

        return redirect()->route('categories.index');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update($validated);

        session()->flash('success', 'Category "' . $category->name . '" updated successfully!');

        return redirect()->route('categories.index');
    }

    public function destroy(Category $category)
    {
        $name = $category->name;
        $category->delete(); // cascade deletes products too (per migration)

        session()->flash('success', 'Category "' . $name . '" and its products deleted successfully!');

        return redirect()->route('categories.index');
    }
}
