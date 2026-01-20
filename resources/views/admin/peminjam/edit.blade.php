@extends('layouts.admin')

@section('content')

{{-- HEADER: JUDUL --}}
<div class="mb-4">
    <h4 class="fw-bold mb-1 text-primary">Edit Data Peminjam</h4>
    <small class="text-muted">Perbarui informasi data peminjam di bawah ini.</small>
</div>

<div class="row justify-content-center">
    <div class="col-md-12">
        
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                
                {{-- Form mengarah ke route update dengan ID peminjam --}}
                <form action="{{ route('peminjam.update', $peminjam->id_peminjam) }}" method="POST">
                    @csrf
                    @method('PUT') {{-- Wajib untuk proses Edit --}}

                    {{-- GROUP 1: IDENTITAS UTAMA --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold text-dark mb-0">1. Identitas Peminjam</h6>
                        <span class="badge bg-light text-secondary border">
                    </div>
                    
                    <div class="row">
                        {{-- NAMA LENGKAP --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary fs-7 text-uppercase fw-bold">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-regular fa-user text-muted"></i></span>
                                <input type="text" name="nama" class="form-control border-start-0" 
                                       value="{{ $peminjam->nama }}" required>
                            </div>
                        </div>

                        {{-- NO INDUK --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary fs-7 text-uppercase fw-bold">Nomor Induk (NIS/NIP)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-regular fa-id-card text-muted"></i></span>
                                <input type="text" name="no_induk" class="form-control border-start-0" 
                                       value="{{ $peminjam->no_induk }}" required>
                            </div>
                        </div>
                    </div>

                    <hr class="my-3 text-muted opacity-25">

                    {{-- GROUP 2: DETAIL LAINNYA --}}
                    <h6 class="fw-bold text-dark mb-3">2. Informasi Tambahan</h6>

                    <div class="row">
                        {{-- KELAS / JABATAN --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary fs-7 text-uppercase fw-bold">Kelas / Jabatan</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-graduation-cap text-muted"></i></span>
                                <input type="text" name="kelas" class="form-control border-start-0" 
                                       value="{{ $peminjam->kelas }}" required>
                            </div>
                        </div>

                        {{-- NO TELP --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary fs-7 text-uppercase fw-bold">Nomor WhatsApp</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-brands fa-whatsapp text-muted"></i></span>
                                <input type="number" name="no_telp" class="form-control border-start-0" 
                                       value="{{ $peminjam->no_telp }}" required>
                            </div>
                        </div>
                    </div>

                    {{-- TOMBOL AKSI --}}
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-2 border-top">
                        <a href="{{ route('peminjam.index') }}" class="btn btn-light px-4 border">
                            <i class="fa-solid fa-arrow-left me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm">
                            <i class="fa-solid fa-save me-1"></i> Update Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

<style>
    /* Menggunakan style yang sama dengan Create agar konsisten */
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