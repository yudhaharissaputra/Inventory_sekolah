@extends('layouts.admin')

@section('content')

{{-- HEADER: JUDUL & PENCARIAN --}}
<div class="d-md-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-primary">Data Peminjaman</h4>
        <small class="text-muted">Pantau sirkulasi barang yang sedang dipinjam atau sudah kembali.</small>
    </div>
    
    <div class="d-flex gap-2 mt-3 mt-md-0">
        {{-- FORM PENCARIAN (Sudah Aktif) --}}
        <form action="{{ route('peminjaman.index') }}" method="GET">
            <div class="input-group shadow-sm" style="width: 250px;">
                <button class="input-group-text bg-white border-end-0 text-muted">
                    <i class="fa-solid fa-search"></i>
                </button>
                <input type="text" name="search" class="form-control border-start-0 ps-0" 
                       placeholder="Cari peminjam..." 
                       value="{{ request('search') }}" 
                       style="font-size: 0.9rem;">
            </div>
        </form>

        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary shadow-sm px-4">
            <i class="fa fa-plus me-2"></i> Buat Peminjaman
        </a>
    </div>
</div>

{{-- CARD TABLE --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 ps-4 text-secondary text-uppercase fs-7 fw-bold border-0">Peminjam</th>
                        <th class="py-3 text-secondary text-uppercase fs-7 fw-bold border-0">Kelas/Jabatan</th>
                        <th class="py-3 text-secondary text-uppercase fs-7 fw-bold border-0">Barang Dipinjam</th>
                        <th class="py-3 text-secondary text-uppercase fs-7 fw-bold border-0">Tgl Pinjam</th>
                        <th class="py-3 text-secondary text-uppercase fs-7 fw-bold border-0">Status</th>
                        <th class="py-3 text-center text-secondary text-uppercase fs-7 fw-bold border-0" width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peminjaman as $p)
                        <tr class="border-bottom-custom">
                            
                            {{-- KOLOM PEMINJAM --}}
                            <td class="ps-4 py-3">
                                <div>
                                    <div class="fw-bold text-dark">{{ $p->peminjam->nama ?? 'Umum' }}</div>
                                    <small class="text-muted">
                                        <i class="fa-solid fa-phone me-1 text-secondary" style="font-size: 10px;"></i> 
                                        {{ $p->peminjam->no_telp ?? '-' }}
                                    </small>
                                </div>
                            </td>

                            {{-- KOLOM KELAS (BADGE STYLE) --}}
                            <td>
                                @if(isset($p->peminjam->kelas))
                                    <span class="badge bg-light text-primary border border-primary-subtle px-3 py-2 rounded-pill fw-medium">
                                        {{ $p->peminjam->kelas }}
                                    </span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>

                            {{-- KOLOM LIST BARANG --}}
                            <td>
                                @if($p->detail->count() > 0)
                                    <ul class="list-unstyled mb-0 small">
                                        @foreach ($p->detail as $d)
                                            <li class="mb-1 text-secondary">
                                                <i class="fa-solid fa-circle-check text-success me-1" style="font-size: 10px;"></i>
                                                {{ $d->item->nama_item ?? 'Item Dihapus' }} 
                                                <span class="fw-bold text-dark">({{ $d->jumlah }})</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-muted small fst-italic">Tidak ada item</span>
                                @endif
                            </td>

                            {{-- TANGGAL --}}
                            <td>
                                <div class="text-dark fw-medium" style="font-size: 0.9rem;">
                                    {{ date('d M Y', strtotime($p->tanggal_pinjam)) }}
                                </div>
                                <small class="text-muted" style="font-size: 11px;">
                                    Sampai: {{ $p->tanggal_kembali ? date('d M Y', strtotime($p->tanggal_kembali)) : '-' }}
                                </small>
                            </td>

                            {{-- STATUS (LOGIKA WARNA) --}}
                            <td>
                                @if ($p->status_label === 'Dipinjam')
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-2 rounded-pill">
                                        <i class="fa-regular fa-clock me-1"></i> Dipinjam
                                    </span>
                                @elseif ($p->status_label === 'Terlambat')
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill">
                                        <i class="fa-solid fa-circle-exclamation me-1"></i> Terlambat
                                    </span>
                                @else
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                                        <i class="fa-solid fa-check-circle me-1"></i> Dikembalikan
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fa-solid fa-ellipsis-vertical text-secondary"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg" style="min-width: 150px;">
                                        
                                        {{-- Menu Ubah (Hanya jika belum dikembalikan) --}}
                                        @if ($p->status_label !== 'Dikembalikan')
                                            <li>
                                                <a class="dropdown-item py-2" href="{{ route('peminjaman.edit', $p->id_peminjaman) }}">
                                                    <i class="fa-solid fa-pen-to-square text-warning me-2"></i> Ubah
                                                </a>
                                            </li>
                                        @endif

                                        {{-- Menu Detail --}}
                                        <li>
                                            <a class="dropdown-item py-2" href="{{ route('detail-peminjaman.show', $p->id_peminjaman) }}">
                                                <i class="fa-solid fa-eye text-info me-2"></i> Lihat Detail
                                            </a>
                                        </li>
                                        
                                        <li><hr class="dropdown-divider"></li>

                                        {{-- Menu Hapus --}}
                                        <li>
                                            <form action="{{ route('peminjaman.destroy', $p->id_peminjaman) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="dropdown-item text-danger py-2" onclick="return confirm('Hapus data peminjaman ini?')">
                                                    <i class="fa-solid fa-trash-can me-2"></i> Hapus Data
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        {{-- EMPTY STATE --}}
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fa-solid fa-file-signature fa-3x mb-3 opacity-25"></i>
                                    <p class="mb-0 fw-medium">
                                        {{ request('search') ? 'Data "'.request('search').'" tidak ditemukan.' : 'Belum ada transaksi peminjaman.' }}
                                    </p>
                                    <small>Klik tombol "Buat Peminjaman" untuk transaksi baru.</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="card-footer bg-white border-0 py-3">
        <small class="text-muted">Menampilkan {{ count($peminjaman) }} transaksi</small>
    </div>
</div>

<style>
    .fs-7 { font-size: 0.75rem; letter-spacing: 0.5px; }
    .border-bottom-custom { border-bottom: 1px solid #f0f0f0; }
    tbody tr:hover { background-color: #f8faff; }
    .bg-warning-subtle { background-color: #fff3cd; }
    .bg-danger-subtle { background-color: #f8d7da; }
    .bg-success-subtle { background-color: #d1e7dd; }
</style>

@endsection