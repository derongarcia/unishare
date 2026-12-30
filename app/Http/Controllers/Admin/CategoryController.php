<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ItemCategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = ItemCategory::withCount('items')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:item_categories,name',
        ]);

        ItemCategory::create($validated);

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function edit(ItemCategory $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, ItemCategory $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:item_categories,name,' . $category->id,
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(ItemCategory $category)
    {
        if ($category->items()->exists()) {
            return back()->with('error', 'Kategori masih dipakai barang, tidak bisa dihapus.');
        }

        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }
}