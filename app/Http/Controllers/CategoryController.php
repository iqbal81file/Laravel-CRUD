<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('categories.index');
    }

    // Mengambil data Categories untuk Tabulator
    public function api()
    {
        return response()->json(
            Category::select('id', 'name', 'categories')
                ->latest()
                ->get()
        );
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'categories' => 'required|in:makanan,minuman,elektronik,fashion,aksesoris,alat rumah tangga',
            'status' => 'required|in:aktif,tidak aktif',
        ]);

        Category::create([
            'name' => $validated['name'],
            'categories' => $validated['categories'],
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Categories berhasil ditambahkan!');
    }
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'categories berhasil dihapus!');
    }
    // Edit
    public function editData(string $id)
    {
        return response()->json(Category::findOrFail($id));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'categories' => 'required|in:makanan,minuman,elektronik,fashion,aksesoris,alat rumah tangga',
        ]);

        $category = Category::findOrFail($id);
        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Categories berhasil diperbarui!');
    }
}
