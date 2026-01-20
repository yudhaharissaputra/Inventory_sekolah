<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DetailPeminjamanController extends Controller
{
    public function show($id)
    {
        $peminjaman = Peminjaman::with([
            'peminjam',
            'detail.item.category'
        ])->findOrFail($id);

        return view('admin.detail_peminjaman.show', compact('peminjaman'));
    }

    /**
     * LOGIKA BARU: Kembalikan SATU Item
     * Route: /detail-peminjaman/{id}/kembalikan (PUT)
     */
    public function update(Request $request, $id)
    {
        DB::transaction(function () use ($id) {

            // 1. Ambil Detail
            $detail = DetailPeminjaman::findOrFail($id);

            // Cek double submit
            if ($detail->tanggal_dikembalikan) {
                return;
            }

            // 2. Update Detail Item (Anak) -> Set Tanggal Kembali
            $detail->update([
                'tanggal_dikembalikan' => now(),
            ]);

            // 3. Kembalikan Stok Item & Status Item
            $detail->item->increment('stok', $detail->jumlah);
            $detail->item->update(['status' => 'Tersedia']);

            // 4. CEK APAKAH INI BARANG TERAKHIR?
            // Hitung berapa sisa barang di transaksi ini yang BELUM kembali
            $sisaBarang = DetailPeminjaman::where('id_peminjaman', $detail->id_peminjaman)
                ->whereNull('tanggal_dikembalikan')
                ->count();

            // 5. JIKA SISA 0 (Semua sudah kembali), UPDATE STATUS INDUK (PEMINJAMAN)
            if ($sisaBarang == 0) {
                // PENTING: Gunakan 'status' sesuai kolom database kamu (bukan status_peminjaman)
                // Kita tembak langsung ke Model Peminjaman agar update pasti terjadi
                Peminjaman::where('id_peminjaman', $detail->id_peminjaman)
                    ->update(['status_peminjaman' => 'Dikembalikan']);
            }
        });

        return back()->with('success', 'Barang berhasil dikembalikan');
    }

    /**
     * Kembalikan SEMUA Item Sekaligus
     */
    public function kembalikanSemua(Request $request, $id)
    {
        DB::transaction(function () use ($id) {

            // 1. Ambil data detail itemnya
            $peminjaman = Peminjaman::with('detail.item')->findOrFail($id);

            // 2. Loop update item (anak)
            foreach ($peminjaman->detail as $detail) {

                // Skip jika sudah dikembalikan
                if ($detail->tanggal_dikembalikan !== null) {
                    continue;
                }

                // Update Detail
                $detail->update([
                    'tanggal_dikembalikan' => now(),
                ]);

                // Balikin Stok
                $detail->item->increment('stok', $detail->jumlah);
                $detail->item->update(['status' => 'Tersedia']);
            }

            // 3. FORCE UPDATE STATUS INDUK (BAPAKNYA)
            // Gunakan where()->update() agar 100% tereksekusi ke database
            Peminjaman::where('id_peminjaman', $id)
                ->update(['status_peminjaman' => 'Dikembalikan']);
        });

        return back()->with('success', 'Semua barang berhasil dikembalikan');
    }
}
