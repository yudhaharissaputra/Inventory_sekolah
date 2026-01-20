@extends('layouts.admin')

@section('content')

{{-- HEADER: JUDUL & BADGE STATUS --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-primary">Detail Transaksi Peminjaman</h4>
        <small class="text-muted">ID Transaksi: #{{ $peminjaman->id_peminjaman }}</small>
    </div>
    
    <div>
        @if ($peminjaman->status_label == 'Dikembalikan')
            <span class="badge bg-success fs-6 px-3 py-2 rounded-pill shadow-sm">
                <i class="fa-solid fa-check-circle me-1"></i> Selesai / Dikembalikan
            </span>
        @elseif($peminjaman->status_label == 'Terlambat')
            <span class="badge bg-danger fs-6 px-3 py-2 rounded-pill shadow-sm">
                <i class="fa-solid fa-circle-exclamation me-1"></i> Terlambat
            </span>
        @else
            <span class="badge bg-warning text-dark fs-6 px-3 py-2 rounded-pill shadow-sm">
                <i class="fa-regular fa-clock me-1"></i> Sedang Dipinjam
            </span>
        @endif
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
    <div class="card-body p-4">
        
        {{-- INFORMASI UTAMA (GRID 2 KOLOM) --}}
        <div class="row g-4">
            {{-- KOLOM KIRI: INFO PEMINJAM --}}
            <div class="col-md-6 border-end-md">
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-user-tag me-2 text-primary"></i>Informasi Peminjam</h6>
                <table class="table table-borderless table-sm mb-0">
                    <tr>
                        <td class="text-secondary fw-medium" width="140">Nama Lengkap</td>
                        <td class="fw-bold text-dark">: {{ $peminjaman->peminjam->nama }}</td>
                    </tr>
                    <tr>
                        <td class="text-secondary fw-medium">Kelas / Jabatan</td>
                        <td class="fw-bold text-dark">: {{ $peminjaman->peminjam->kelas }}</td>
                    </tr>
                    <tr>
                        <td class="text-secondary fw-medium">No. Telepon</td>
                        <td class="fw-bold text-dark">: {{ $peminjaman->peminjam->no_telp ?? '-' }}</td>
                    </tr>
                </table>
            </div>

            {{-- KOLOM KANAN: INFO WAKTU --}}
            <div class="col-md-6 ps-md-4">
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-calendar-check me-2 text-primary"></i>Detail Waktu</h6>
                <table class="table table-borderless table-sm mb-0">
                    <tr>
                        <td class="text-secondary fw-medium" width="140">Tanggal Pinjam</td>
                        <td class="fw-bold text-dark">: {{ date('d M Y', strtotime($peminjaman->tanggal_pinjam)) }}</td>
                    </tr>
                    <tr>
                        <td class="text-secondary fw-medium">Batas Kembali</td>
                        <td class="fw-bold {{ $peminjaman->status_label == 'Terlambat' ? 'text-danger' : 'text-dark' }}">
                            : {{ date('d M Y', strtotime($peminjaman->detail->first()->tanggal_kembali)) }}
                        </td>
                    </tr>
                    <tr>
                        <td class="text-secondary fw-medium">Total Barang</td>
                        <td class="fw-bold text-dark">: <span class="badge bg-light text-dark border">{{ $peminjaman->detail->sum('jumlah') }} Item</span></td>
                    </tr>
                </table>
            </div>
        </div>

    </div>
</div>

{{-- BAGIAN DAFTAR BARANG --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-white py-3 px-4 border-bottom">
        <h6 class="fw-bold m-0"><i class="fa-solid fa-boxes-stacked me-2 text-primary"></i>Daftar Barang & Status Pengembalian</h6>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light text-secondary">
                <tr>
                    <th class="ps-4 py-3 text-uppercase fs-7 fw-bold border-0">No</th>
                    <th class="py-3 text-uppercase fs-7 fw-bold border-0">Nama Barang</th>
                    <th class="py-3 text-uppercase fs-7 fw-bold border-0">Kategori</th>
                    <th class="py-3 text-uppercase fs-7 fw-bold border-0 text-center">Jumlah</th>
                    <th class="py-3 text-uppercase fs-7 fw-bold border-0 text-center">Status Item</th>
                    <th class="py-3 text-uppercase fs-7 fw-bold border-0 text-center" width="200">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($peminjaman->detail as $index => $detail)
                    <tr>
                        <td class="ps-4 fw-bold text-secondary">{{ $index + 1 }}</td>
                        
                        {{-- NAMA BARANG --}}
                        <td>
                            <div class="fw-bold text-dark">{{ $detail->item->nama_item }}</div>
                            <small class="text-muted font-monospace">{{ $detail->item->kode_item ?? '-' }}</small>
                        </td>

                        {{-- KATEGORI --}}
                        <td>
                            <span class="badge bg-light text-secondary border px-2 py-1 rounded-1 fw-normal">
                                {{ $detail->item->category->nama_category ?? '-' }}
                            </span>
                        </td>

                        {{-- JUMLAH --}}
                        <td class="text-center fw-bold">{{ $detail->jumlah }}</td>

                        {{-- STATUS PER ITEM (LOGIKA TERLAMBAT DITAMBAHKAN) --}}
                        <td class="text-center">
                            @if ($detail->tanggal_dikembalikan)
                                {{-- SUDAH KEMBALI --}}
                                <div class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                                    <i class="fa-solid fa-check me-1"></i> Kembali
                                </div>
                                <div class="small text-muted mt-1" style="font-size: 10px;">
                                    {{ date('d/m/Y', strtotime($detail->tanggal_dikembalikan)) }}
                                </div>

                            @elseif($peminjaman->status_label == 'Terlambat')
                                {{-- BELUM KEMBALI & TERLAMBAT --}}
                                <div class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill">
                                    <i class="fa-solid fa-circle-exclamation me-1"></i> Terlambat
                                </div>
                                <div class="small text-danger mt-1 fw-bold" style="font-size: 10px;">
                                    Lewat Jatuh Tempo
                                </div>

                            @else
                                {{-- BELUM KEMBALI & MASIH AMAN --}}
                                <div class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-2 rounded-pill">
                                    <i class="fa-regular fa-clock me-1"></i> Dipinjam
                                </div>
                            @endif
                        </td>

                        {{-- AKSI PER ITEM --}}
                        <td class="text-center">
                            @if (!$detail->tanggal_dikembalikan)
                                {{-- Tombol Kembalikan PER ITEM --}}
                                <form action="{{ route('peminjaman.kembalikan-item', $detail->id_detail) }}"
                                      method="POST"
                                      onsubmit="return confirm('Konfirmasi: Barang ini sudah dikembalikan fisik & stok akan bertambah?')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-primary shadow-sm px-3">
                                        <i class="fa-solid fa-undo me-1"></i> Kembalikan
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small fst-italic"><i class="fa-solid fa-lock me-1"></i> Selesai</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- FOOTER AKSI BULK --}}
    <div class="card-footer bg-white p-4 d-flex justify-content-between align-items-center">
        <a href="{{ route('peminjaman.index') }}" class="btn btn-light border px-4">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>

        {{-- TOMBOL KEMBALIKAN SEMUA (Hanya jika belum selesai semua) --}}
        @if ($peminjaman->status_label !== 'Dikembalikan')
            <form action="{{ route('detail-peminjaman.kembalikan-semua', $peminjaman->id_peminjaman) }}" method="POST"
                  onsubmit="return confirm('Peringatan: Aksi ini akan mengembalikan SEMUA barang dalam transaksi ini. Lanjutkan?')">
                @csrf
                @method('PUT')
                <button class="btn btn-success shadow-sm px-4">
                    <i class="fa-solid fa-check-double me-2"></i> Kembalikan Semua Barang
                </button>
            </form>
        @endif
    </div>
</div>

<style>
    /* Styling Tambahan */
    .fs-7 { font-size: 0.75rem; letter-spacing: 0.5px; }
    .border-end-md { border-right: 1px solid #e9ecef; }
    @media (max-width: 768px) { .border-end-md { border-right: none; border-bottom: 1px solid #e9ecef; padding-bottom: 20px; margin-bottom: 20px; } }
    
    .bg-success-subtle { background-color: #d1e7dd; }
    .bg-warning-subtle { background-color: #fff3cd; }
    .bg-danger-subtle { background-color: #f8d7da; } /* Tambahan warna merah soft */
</style>

@endsection