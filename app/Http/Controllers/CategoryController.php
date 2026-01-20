<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        // 1. Mulai Query
        $query = Category::query();

        // 2. Logika Pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;

            // Cari berdasarkan Nama Kategori ATAU Deskripsi
            $query->where(function ($q) use ($search) {
                $q->where('nama_category', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // 3. Ambil Data (Urutkan dari yang terbaru)
        $categories = $query->latest()->get();

        // Kembalikan ke view
        return view('admin.category.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_category' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        Category::create($request->all());

        return redirect()->route('category.index')
            ->with('success', 'Category berhasil ditambahkan');
    }

    public function edit($id_category)
    {
        $category = Category::findOrFail($id_category);
        return view('admin.category.edit', compact('category'));
    }

    public function update(Request $request, $id_category)
    {
        $request->validate([
            'nama_category' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $category = Category::findOrFail($id_category);
        $category->update($request->all());

        return redirect()->route('category.index')
            ->with('success', 'Category berhasil diperbarui');
    }

    public function destroy($id_category)
    {
        $category = Category::findOrFail($id_category);
        $category->delete();

        return redirect()->route('category.index')
            ->with('success', 'Category berhasil dihapus');
    }
}
