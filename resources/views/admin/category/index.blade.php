@extends('layouts.admin')

@section('content')
    {{-- HEADER: JUDUL, PENCARIAN & TOMBOL TAMBAH --}}
    <div class="d-md-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-primary">Data Kategori Barang</h4>
            <small class="text-muted">Kelola kategori untuk mengelompokkan jenis barang.</small>
        </div>

        <div class="d-flex gap-2 mt-3 mt-md-0">
            {{-- SEARCH BAR (VISUAL) --}}
            <form action="{{ route('category.index') }}" method="GET">
                <div class="input-group shadow-sm" style="width: 250px;">
                    <button class="input-group-text bg-white border-end-0 text-muted">
                        <i class="fa-solid fa-search"></i>
                    </button>
                    <input type="text" name="search" class="form-control border-start-0 ps-0"
                        placeholder="Cari kategori..." value="{{ request('search') }}" style="font-size: 0.9rem;">
                </div>
            </form>

            <a href="{{ route('category.create') }}" class="btn btn-primary shadow-sm px-4">
                <i class="fa fa-plus me-2"></i> Tambah Kategori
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
                            <th class="py-3 ps-4 text-secondary text-uppercase fs-7 fw-bold border-0" width="50">No</th>
                            <th class="py-3 text-secondary text-uppercase fs-7 fw-bold border-0">Nama Kategori</th>
                            <th class="py-3 text-secondary text-uppercase fs-7 fw-bold border-0">Deskripsi</th>
                            <th class="py-3 text-center text-secondary text-uppercase fs-7 fw-bold border-0" width="150">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $index => $category)
                            <tr class="border-bottom-custom">
                                {{-- NO URUT --}}
                                <td class="ps-4 py-3 fw-bold text-secondary">{{ $index + 1 }}</td>

                                {{-- NAMA KATEGORI --}}
                                <td>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $category->nama_category }}</div>
                                        <small class="text-muted" style="font-size: 10px;">
                                    </div>
                                </td>

                                {{-- DESKRIPSI --}}
                                <td>
                                    @if ($category->deskripsi)
                                        <span class="text-secondary">{{ Str::limit($category->deskripsi, 50) }}</span>
                                    @else
                                        <span class="text-muted fst-italic small">- Tidak ada deskripsi -</span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('category.edit', $category->id_category) }}"
                                            class="btn btn-icon btn-light text-warning shadow-sm" data-bs-toggle="tooltip"
                                            title="Edit Kategori">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form action="{{ route('category.destroy', $category->id_category) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-icon btn-light text-danger shadow-sm"
                                                onclick="return confirm('Yakin hapus kategori {{ $category->nama_category }}?')"
                                                data-bs-toggle="tooltip" title="Hapus Kategori">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            {{-- EMPTY STATE --}}
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fa-solid fa-layer-group fa-3x mb-3 opacity-25"></i>
                                        <p class="mb-0 fw-medium">Belum ada data kategori.</p>
                                        <small>Klik tombol "Tambah Kategori" untuk membuat baru.</small>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white border-0 py-3">
            <small class="text-muted">Menampilkan {{ count($categories) }} kategori</small>
        </div>
    </div>

    <style>
        /* Style Konsisten (Copy dari halaman Item/Peminjam) */
        .fs-7 {
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }

        .btn-icon {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .btn-icon:hover {
            transform: translateY(-2px);
        }

        .border-bottom-custom {
            border-bottom: 1px solid #f0f0f0;
        }

        tbody tr:hover {
            background-color: #f8faff;
        }
    </style>
@endsection
