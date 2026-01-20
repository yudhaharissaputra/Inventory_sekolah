<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\DataPeminjam;
use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * Tampilkan data peminjaman + Logika Pencarian & Status
     */
    public function index(Request $request)
    {
        // 1. Siapkan Query
        $query = Peminjaman::with(['peminjam', 'detail.item']);

        // 2. Fitur Pencarian (Search)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            // Cari berdasarkan nama peminjam atau kelas via relasi
            $query->whereHas('peminjam', function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('kelas', 'like', "%{$search}%");
            });
        }

        // 3. Ambil Data
        $peminjaman = $query->latest('id_peminjaman')->get();

        // 4. Logika Status Label (PENTING untuk View)
        // Kita hitung status secara dinamis sebelum dikirim ke view
        foreach ($peminjaman as $p) {
            // Cek apakah semua item sudah dikembalikan? (Asumsi: ada kolom status/tgl pengembalian real)
            // Jika Anda belum punya kolom 'tanggal_pengembalian_real', kita pakai logika status header saja.
            
            // Logika Sederhana:
            $today = date('Y-m-d');
            
            if ($p->status_peminjaman == 'Dikembalikan') {
                $p->status_label = 'Dikembalikan';
            } elseif ($p->tanggal_kembali < $today && $p->status_peminjaman == 'Dipinjam') {
                $p->status_label = 'Terlambat';
            } else {
                $p->status_label = 'Dipinjam';
            }
        }

        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        return view('admin.peminjaman.create', [
            // Ambil semua peminjam (guru/siswa)
            'peminjam' => DataPeminjam::orderBy('nama', 'ASC')->get(),
            'kategori' => Category::all(),
            // Hanya item yang stoknya > 0
            'items'    => Item::where('stok', '>', 0)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_peminjam' => 'required',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'details' => 'required|array',
            'details.*.id_item' => 'required',
            'details.*.jumlah' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {
                // 1. Buat Header
                $peminjaman = Peminjaman::create([
                    'id_peminjam' => $request->id_peminjam,
                    'tanggal_pinjam' => $request->tanggal_pinjam,
                    'tanggal_kembali' => $request->tanggal_kembali, // Simpan tgl rencana kembali di header juga biar mudah
                    'status_peminjaman' => 'Dipinjam'
                ]);

                // 2. Loop Detail
                foreach ($request->details as $detail) {
                    $item = Item::findOrFail($detail['id_item']);

                    if ($item->stok < $detail['jumlah']) {
                        throw new \Exception("Stok {$item->nama_item} tidak cukup!");
                    }

                    // Kurangi Stok
                    $item->decrement('stok', $detail['jumlah']);

                    // Simpan Detail
                    DetailPeminjaman::create([
                        'id_peminjaman' => $peminjaman->id_peminjaman,
                        'id_item' => $detail['id_item'],
                        'jumlah' => $detail['jumlah'],
                        'tanggal_kembali' => $request->tanggal_kembali 
                    ]);
                }
            });

            return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dibuat');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $peminjaman = Peminjaman::with('detail')->findOrFail($id);

        if ($peminjaman->status_peminjaman == 'Dikembalikan') {
            return redirect()->route('peminjaman.index')
                ->with('error', 'Transaksi yang sudah dikembalikan tidak bisa diedit.');
        }

        return view('admin.peminjaman.edit', [
            'peminjaman' => $peminjaman,
            'peminjam'   => DataPeminjam::orderBy('nama', 'ASC')->get(),
            // Tampilkan item yang ada stoknya ATAU item yang sedang dipinjam (biar gak error pas edit)
            'items'      => Item::where('stok', '>', 0)->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $request->validate([
            'id_peminjam'     => 'required',
            'tanggal_kembali' => 'required|date',
            'details'         => 'required|array',
        ]);

        try {
            DB::transaction(function () use ($request, $peminjaman) {

                // 1. Update Header
                $peminjaman->update([
                    'id_peminjam' => $request->id_peminjam,
                    'tanggal_kembali' => $request->tanggal_kembali, // Update tgl rencana kembali
                ]);

                // 2. Update Detail (Stok Logic)
                foreach ($request->details as $reqDetail) {
                    // Pastikan detail ada
                    if(isset($reqDetail['id_detail'])) {
                        $detailDB = DetailPeminjaman::findOrFail($reqDetail['id_detail']);

                        $newItemId = $reqDetail['id_item'];
                        $newJumlah = $reqDetail['jumlah'];

                        // Cek perubahan
                        $isItemChanged = $detailDB->id_item != $newItemId;
                        $isQtyChanged  = $detailDB->jumlah != $newJumlah;

                        if ($isItemChanged || $isQtyChanged) {
                            // A. Balikin Stok Lama
                            $oldItem = Item::findOrFail($detailDB->id_item);
                            $oldItem->increment('stok', $detailDB->jumlah);

                            // B. Kurangi Stok Baru
                            $newItem = Item::findOrFail($newItemId);
                            if ($newItem->stok < $newJumlah) {
                                throw new \Exception("Stok {$newItem->nama_item} kurang!");
                            }
                            $newItem->decrement('stok', $newJumlah);

                            // C. Update DB
                            $detailDB->update([
                                'id_item' => $newItemId,
                                'jumlah'  => $newJumlah,
                                'tanggal_kembali' => $request->tanggal_kembali
                            ]);
                        } else {
                            // Cuma update tanggal
                            $detailDB->update(['tanggal_kembali' => $request->tanggal_kembali]);
                        }
                    }
                }
            });

            return redirect()->route('peminjaman.index')->with('success', 'Data berhasil diperbarui');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $peminjaman = Peminjaman::with('detail.item')->findOrFail($id);

                // Jika status masih 'Dipinjam', maka saat dihapus stok harus KEMBALI ke rak
                if ($peminjaman->status_peminjaman !== 'Dikembalikan') {
                    foreach ($peminjaman->detail as $detail) {
                        $detail->item->increment('stok', $detail->jumlah);
                    }
                }

                // Hapus header (detail otomatis terhapus jika on delete cascade, tapi aman dihapus via kode juga)
                $peminjaman->detail()->delete(); 
                $peminjaman->delete();
            });

            return back()->with('success', 'Data peminjaman dihapus & stok dikembalikan (jika belum selesai).');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }
}