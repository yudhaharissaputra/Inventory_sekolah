@extends('layouts.admin')

@section('content')

{{-- HEADER: JUDUL --}}
<div class="mb-4">
    <h4 class="fw-bold mb-1 text-primary">Edit Kategori</h4>
    <small class="text-muted">Perbarui nama atau deskripsi kategori di bawah ini.</small>
</div>

<div class="row justify-content-center">
    <div class="col-md-12">
        
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                
                <form action="{{ route('category.update', $category->id_category) }}" method="POST">
                    @csrf
                    @method('PUT') {{-- Wajib untuk Edit --}}

                    {{-- HEADER FORM & ID --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold text-dark mb-0">Formulir Kategori</h6>
                        <span class="badge bg-light text-secondary border">ID: #{{ $category->id_category }}</span>
                    </div>

                    <div class="row">
                        {{-- NAMA CATEGORY --}}
                        <div class="col-12 mb-3">
                            <label class="form-label text-secondary fs-7 text-uppercase fw-bold">Nama Kategori</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-tag text-muted"></i></span>
                                <input type="text" name="nama_category" class="form-control border-start-0" 
                                       value="{{ $category->nama_category }}" required>
                            </div>
                        </div>

                        {{-- DESKRIPSI --}}
                        <div class="col-12 mb-3">
                            <label class="form-label text-secondary fs-7 text-uppercase fw-bold">Deskripsi (Opsional)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-regular fa-file-lines text-muted"></i></span>
                                <textarea name="deskripsi" class="form-control border-start-0" rows="3">{{ $category->deskripsi }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- TOMBOL AKSI --}}
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-2 border-top">
                        <a href="{{ route('category.index') }}" class="btn btn-light px-4 border">
                            <i class="fa-solid fa-arrow-left me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm">
                            <i class="fa-solid fa-save me-1"></i> Update Kategori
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
    
    .form-control:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.1);
    }
    
    .input-group-text {
        font-size: 0.9rem;
    }
</style>

@endsection