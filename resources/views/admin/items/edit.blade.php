@extends('layouts.admin')

@section('content')

{{-- HEADER: JUDUL --}}
<div class="mb-4">
    <h4 class="fw-bold mb-1 text-primary">Edit Data Barang</h4>
    <small class="text-muted">Perbarui informasi stok atau detail barang di bawah ini.</small>
</div>

<div class="row justify-content-center">
    <div class="col-md-12">
        
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                
                <form action="{{ route('item.update', $item->id_item) }}" method="POST">
                    @csrf
                    @method('PUT') {{-- Wajib untuk Edit --}}

                    {{-- GROUP 1: KLASIFIKASI BARANG --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold text-dark mb-0">1. Klasifikasi Barang</h6>
                        <span class="badge bg-light text-secondary border">ID: #{{ $item->id_item }}</span>
                    </div>
                    
                    <div class="row">
                        {{-- KATEGORI --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary fs-7 text-uppercase fw-bold">Kategori Barang</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-layer-group text-muted"></i></span>
                                <select name="id_category" class="form-select border-start-0" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id_category }}"
                                            {{ $item->id_category == $category->id_category ? 'selected' : '' }}>
                                            {{ $category->nama_category }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- KODE ITEM --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary fs-7 text-uppercase fw-bold">Kode Barang</label>
                            <div class="input-group">
                                {{-- Icon Hashtag sesuai request --}}
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-hashtag text-muted"></i></span>
                                <input type="text" name="kode_item" class="form-control border-start-0" 
                                       value="{{ $item->kode_item }}" required>
                            </div>
                        </div>
                    </div>

                    <hr class="my-3 text-muted opacity-25">

                    {{-- GROUP 2: DETAIL FISIK --}}
                    <h6 class="fw-bold text-dark mb-3">2. Detail Fisik & Stok</h6>

                    <div class="row">
                        {{-- NAMA ITEM --}}
                        <div class="col-md-8 mb-3">
                            <label class="form-label text-secondary fs-7 text-uppercase fw-bold">Nama Barang</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-box-open text-muted"></i></span>
                                <input type="text" name="nama_item" class="form-control border-start-0" 
                                       value="{{ $item->nama_item }}" required>
                            </div>
                        </div>

                        {{-- STOK --}}
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-secondary fs-7 text-uppercase fw-bold">Jumlah Stok</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-cubes-stacked text-muted"></i></span>
                                <input type="number" name="stok" class="form-control border-start-0" 
                                       value="{{ $item->stok }}" min="0" required>
                            </div>
                        </div>
                        
                    {{-- TOMBOL AKSI --}}
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-2 border-top">
                        <a href="{{ route('item.index') }}" class="btn btn-light px-4 border">
                            <i class="fa-solid fa-arrow-left me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm">
                            <i class="fa-solid fa-save me-1"></i> Update Barang
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

<style>
    /* Style Konsisten */
    .fs-7 { font-size: 0.75rem; letter-spacing: 0.5px; }
    
    .form-control:focus, .form-select:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.1);
    }
    
    .input-group-text {
        font-size: 0.9rem;
    }
</style>

@endsection