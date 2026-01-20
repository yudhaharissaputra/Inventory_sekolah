<?php

namespace App\Http\Controllers;

use App\Models\DataPeminjam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DataPeminjamController extends Controller
{
    public function index(Request $request)
    {
        // Mulai query
        $query = DataPeminjam::query();

        // 👇 TAMBAHAN: Filter agar admin tidak ikut tampil
        // Kita kunci agar hanya mengambil data yang BUKAN admin
        // Atau bisa juga: $query->where('role', 'peminjam'); jika ingin lebih spesifik
        $query->where('role', '!=', 'admin');

        // Logika Pencarian (Search)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('no_induk', 'like', "%{$search}%");
            });
        }

        // Ambil data urut abjad
        $peminjams = $query->orderBy('nama', 'ASC')->get();

        return view('admin.peminjam.index', compact('peminjams'));
    }

    public function create()
    {
        return view('admin.peminjam.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required',
            'no_induk' => 'required|unique:data_peminjam,no_induk',
            'kelas'    => 'required',
            'no_telp'  => 'required',
        ]);

        DataPeminjam::create([
            'nama'     => $request->nama,
            'no_induk' => $request->no_induk,
            'kelas'    => $request->kelas,
            'no_telp'  => $request->no_telp,
            'password' => Hash::make('peminjam123'), // default
            'role'     => 'peminjam',
        ]);

        return redirect()->route('peminjam.index')
            ->with('success', 'Data peminjam berhasil ditambahkan');
    }

    public function edit(DataPeminjam $peminjam)
    {
        return view('admin.peminjam.edit', compact('peminjam'));
    }

    public function update(Request $request, DataPeminjam $peminjam)
    {
        $request->validate([
            'nama'     => 'required',
            'no_induk' => 'required|unique:data_peminjam,no_induk,' . $peminjam->id_peminjam . ',id_peminjam',
            'kelas'    => 'required',
            'no_telp'  => 'required',
        ]);

        $peminjam->update([
            'nama'     => $request->nama,
            'no_induk' => $request->no_induk,
            'kelas'    => $request->kelas,
            'no_telp'  => $request->no_telp,
        ]);

        return redirect()->route('peminjam.index')
            ->with('success', 'Data peminjam berhasil diperbarui');
    }

    public function destroy(DataPeminjam $peminjam)
    {
        $peminjam->delete();

        return redirect()->route('peminjam.index')
            ->with('success', 'Data peminjam berhasil dihapus');
    }
}
