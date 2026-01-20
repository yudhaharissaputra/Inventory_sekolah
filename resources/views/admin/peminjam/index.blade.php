@extends('layouts.admin')

@section('content')

{{-- HEADER: JUDUL, PENCARIAN & TOMBOL TAMBAH --}}
<div class="d-md-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold mb-1 text-primary">Data Peminjam</h4>
        <small class="text-muted">Kelola data siswa atau guru yang meminjam barang.</small>
    </div>
    
    <div class="d-flex gap-2 mt-3 mt-md-0">
        {{-- FORM PENCARIAN BERFUNGSI --}}
        <form action="{{ route('peminjam.index') }}" method="GET">
            <div class="input-group shadow-sm" style="width: 250px;">
                <button class="input-group-text bg-white border-end-0 text-muted">
                    <i class="fa-solid fa-search"></i>
                </button>
                <input type="text" name="search" class="form-control border-start-0 ps-0" 
                       placeholder="Cari nama..." 
                       value="{{ request('search') }}" 
                       style="font-size: 0.9rem;">
            </div>
        </form>

        <a href="{{ route('peminjam.create') }}" class="btn btn-primary shadow-sm px-4">
            <i class="fa fa-plus me-2"></i> Tambah Baru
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
                        <th class="py-3 ps-4 text-secondary text-uppercase fs-7 fw-bold border-0">Nama Lengkap</th>
                        <th class="py-3 text-secondary text-uppercase fs-7 fw-bold border-0">No Induk</th>
                        <th class="py-3 text-secondary text-uppercase fs-7 fw-bold border-0">Kelas/Jabatan</th>
                        <th class="py-3 text-secondary text-uppercase fs-7 fw-bold border-0">No Telepon</th>
                        <th class="py-3 text-center text-secondary text-uppercase fs-7 fw-bold border-0" width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peminjams as $index => $peminjam)
                        <tr class="border-bottom-custom">
                            {{-- KOLOM NAMA (TANPA AVATAR) --}}
                            <td class="ps-4 py-3">
                                <div>
                                    <div class="fw-bold text-dark">{{ $peminjam->nama }}</div>
                                    <small class="text-muted" style="font-size: 11px;">
                                </div>
                            </td>
                            
                            {{-- NO INDUK --}}
                            <td>
                                <span class="font-monospace text-dark fw-medium">{{ $peminjam->no_induk }}</span>
                            </td>

                            {{-- KELAS (BADGE) --}}
                            <td>
                                <span class="badge bg-light text-primary border border-primary-subtle px-3 py-2 rounded-pill fw-medium">
                                    {{ $peminjam->kelas }}
                                </span>
                            </td>

                            {{-- NO TELP --}}
                            <td>
                                @if($peminjam->no_telp)
                                    <a href="https://wa.me/{{ $peminjam->no_telp }}" target="_blank" class="text-decoration-none text-secondary">
                                        <i class="fa-brands fa-whatsapp text-success me-1"></i> {{ $peminjam->no_telp }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('peminjam.edit', $peminjam->id_peminjam) }}" 
                                       class="btn btn-icon btn-light text-warning shadow-sm" 
                                       data-bs-toggle="tooltip" title="Edit Data">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <form action="{{ route('peminjam.destroy', $peminjam->id_peminjam) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-icon btn-light text-danger shadow-sm" 
                                                onclick="return confirm('Yakin hapus data {{ $peminjam->nama }}?')"
                                                data-bs-toggle="tooltip" title="Hapus Data">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        {{-- EMPTY STATE --}}
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fa-solid fa-users-slash fa-3x mb-3 opacity-25"></i>
                                    <p class="mb-0 fw-medium">
                                        {{ request('search') ? 'Data "'.request('search').'" tidak ditemukan.' : 'Belum ada data peminjam.' }}
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="card-footer bg-white border-0 py-3">
        <small class="text-muted">Menampilkan {{ count($peminjams) }} data</small>
    </div>
</div>

<style>
    .fs-7 { font-size: 0.75rem; letter-spacing: 0.5px; }
    
    .btn-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s;
    }
    .btn-icon:hover { transform: translateY(-2px); }
    
    .border-bottom-custom { border-bottom: 1px solid #f0f0f0; }
    
    tbody tr:hover { background-color: #f8faff; }
</style>

@endsection