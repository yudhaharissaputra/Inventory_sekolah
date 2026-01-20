<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule; // ✅ Class Rule untuk validasi modern

class ItemController extends Controller
{
    /**
     * Tampilkan daftar item
     */
    public function index(Request $request)
    {
        $query = Item::with('category');

        // Logika Pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_item', 'like', "%{$search}%")
                  ->orWhere('kode_item', 'like', "%{$search}%");
            });
        }

        $items = $query->latest()->get();

        // ✅ SESUAIKAN VIEW: Menggunakan 'admin.items.index'
        return view('admin.items.index', compact('items'));
    }

    /**
     * Form tambah item
     */
    public function create()
    {
        $categories = Category::all();
        // ✅ SESUAIKAN VIEW
        return view('admin.items.create', compact('categories'));
    }

    /**
     * Simpan item baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_category' => 'required',
            // Validasi: Kode item harus unik di tabel 'item'
            'kode_item'   => ['required', Rule::unique('item', 'kode_item')],
            'nama_item'   => 'required',
            'stok'        => 'required|integer|min:0',
        ]);

        Item::create([
            'id_category' => $request->id_category,
            'kode_item'   => $request->kode_item,
            'nama_item'   => $request->nama_item,
            'deskripsi'   => $request->deskripsi,
            'stok'        => $request->stok,
            'status'      => $request->stok > 0 ? 'Tersedia' : 'Habis',
        ]);

        return redirect()
            ->route('item.index')
            ->with('success', 'Item berhasil ditambahkan');
    }

    /**
     * Form edit item
     */
    public function edit($id_item)
    {
        // Menggunakan id_item sesuai primary key model
        $item = Item::findOrFail($id_item); 
        $categories = Category::all();

        // ✅ SESUAIKAN VIEW
        return view('admin.items.edit', compact('item', 'categories'));
    }

    /**
     * Update item
     */
    public function update(Request $request, $id_item)
    {
        $item = Item::findOrFail($id_item);

        $request->validate([
            'id_category' => 'required',
            // Validasi: Kode item unik, KECUALI untuk barang ini sendiri (ignore)
            'kode_item'   => [
                'required', 
                Rule::unique('item', 'kode_item')->ignore($id_item, 'id_item')
            ],
            'nama_item'   => 'required',
            'stok'        => 'required|integer|min:0',
        ]);

        $item->update([
            'id_category' => $request->id_category,
            'kode_item'   => $request->kode_item,
            'nama_item'   => $request->nama_item,
            'deskripsi'   => $request->deskripsi,
            'stok'        => $request->stok,
            'status'      => $request->stok > 0 ? 'Tersedia' : 'Habis',
        ]);

        return redirect()
            ->route('item.index')
            ->with('success', 'Item berhasil diperbarui');
    }

    /**
     * Hapus item
     */
    public function destroy($id_item)
    {
        $item = Item::findOrFail($id_item);
        $item->delete();

        return redirect()
            ->route('item.index')
            ->with('success', 'Item berhasil dihapus');
    }
}