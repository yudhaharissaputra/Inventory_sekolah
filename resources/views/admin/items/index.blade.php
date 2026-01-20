@extends('layouts.admin')

@section('content')
    {{-- HEADER: JUDUL, PENCARIAN & TOMBOL TAMBAH --}}
    <div class="d-md-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-primary">Data Barang (Item)</h4>
            <small class="text-muted">Kelola stok, kategori, dan status barang inventaris.</small>
        </div>

        <div class="d-flex gap-2 mt-3 mt-md-0">
            {{-- FORM PENCARIAN --}}
            <form action="{{ route('item.index') }}" method="GET">
                <div class="input-group shadow-sm" style="width: 250px;">
                    <button class="input-group-text bg-white border-end-0 text-muted">
                        <i class="fa-solid fa-search"></i>
                    </button>
                    <input type="text" name="search" class="form-control border-start-0 ps-0"
                        placeholder="Cari barang..." value="{{ request('search') }}" style="font-size: 0.9rem;">
                </div>
            </form>

            <a href="{{ route('item.create') }}" class="btn btn-primary shadow-sm px-4">
                <i class="fa fa-plus me-2"></i> Tambah Item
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
                            <th class="py-3 ps-4 text-secondary text-uppercase fs-7 fw-bold border-0">Informasi Barang</th>
                            <th class="py-3 text-secondary text-uppercase fs-7 fw-bold border-0">Kategori</th>
                            <th class="py-3 text-secondary text-uppercase fs-7 fw-bold border-0">Sisa Stok</th>
                            <th class="py-3 text-secondary text-uppercase fs-7 fw-bold border-0">Status</th>
                            <th class="py-3 text-center text-secondary text-uppercase fs-7 fw-bold border-0" width="150">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $index => $item)
                            <tr class="border-bottom-custom">

                                {{-- NAMA & KODE ITEM --}}
                                <td class="ps-4 py-3">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $item->nama_item }}</div>
                                        <small class="text-muted font-monospace" style="font-size: 11px;">
                                            {{ $item->kode_item }}
                                        </small>
                                    </div>
                                </td>

                                {{-- KATEGORI --}}
                                <td>
                                    <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill fw-medium">
                                        {{ $item->category->nama_category ?? 'Tanpa Kategori' }}
                                    </span>
                                </td>

                                {{-- STOK --}}
                                <td>
                                    <span class="fw-bold text-dark fs-6">{{ $item->stok }}</span>
                                    <span class="text-muted small">unit</span>
                                </td>

                                {{-- STATUS (LOGIKA BADGE) --}}
                                <td>
                                    @if ($item->stok > 0)
                                        <span
                                            class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                                            <i class="fa-solid fa-check-circle me-1"></i> Tersedia
                                        </span>
                                    @else
                                        <span
                                            class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill">
                                            <i class="fa-solid fa-circle-xmark me-1"></i> Habis
                                        </span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('item.edit', $item->id_item) }}"
                                            class="btn btn-icon btn-light text-warning shadow-sm" data-bs-toggle="tooltip"
                                            title="Edit Barang">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form action="{{ route('item.destroy', $item->id_item) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-icon btn-light text-danger shadow-sm"
                                                onclick="return confirm('Yakin hapus item {{ $item->nama_item }}?')"
                                                data-bs-toggle="tooltip" title="Hapus Barang">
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
                                        <i class="fa-solid fa-box-open fa-3x mb-3 opacity-25"></i>
                                        <p class="mb-0 fw-medium">
                                            {{ request('search') ? 'Barang "' . request('search') . '" tidak ditemukan.' : 'Data barang belum tersedia.' }}
                                        </p>
                                        <small>Klik tombol "Tambah Item" untuk stok baru.</small>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white border-0 py-3">
            <small class="text-muted">Menampilkan {{ count($items) }} item</small>
        </div>
    </div>

    <style>
        /* Style Konsisten */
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

        /* Warna Badge Custom */
        .bg-success-subtle {
            background-color: #d1e7dd;
        }

        .bg-danger-subtle {
            background-color: #f8d7da;
        }
    </style>
@endsection
