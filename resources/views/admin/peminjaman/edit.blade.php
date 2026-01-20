@extends('layouts.admin')

@section('content')

{{-- HEADER: JUDUL --}}
<div class="mb-4">
    <h4 class="fw-bold mb-1 text-primary">Edit Transaksi Peminjaman</h4>
    <small class="text-muted">Perbarui data peminjaman atau ganti barang yang dipinjam.</small>
</div>

<div class="row justify-content-center">
    <div class="col-md-12">
        
        <form action="{{ route('peminjaman.update', $peminjaman->id_peminjaman) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    {{-- HEADER ID TRANSAKSI --}}
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                        <h6 class="fw-bold text-dark mb-0">
                            <i class="fa-solid fa-file-pen me-2 text-primary"></i>Formulir Edit
                        </h6>
                    </div>

                    {{-- BAGIAN 1: DATA PEMINJAM (Edit Header) --}}
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary fs-7 text-uppercase fw-bold">Nama Peminjam</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-user text-muted"></i></span>
                                <select name="id_peminjam" class="form-select border-start-0 select2">
                                    @foreach ($peminjam as $p)
                                        {{-- Filter Admin tidak muncul --}}
                                        @if(strtolower($p->nama) !== 'admin')
                                            <option value="{{ $p->id_peminjam }}"
                                                {{ $peminjaman->id_peminjam == $p->id_peminjam ? 'selected' : '' }}>
                                                {{ $p->nama }} ({{ $p->kelas }})
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary fs-7 text-uppercase fw-bold">Rencana Kembali</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-rotate-left text-muted"></i></span>
                                <input type="date" name="tanggal_kembali" class="form-control border-start-0"
                                    value="{{ optional($peminjaman->detail->first()->tanggal_kembali)->format('Y-m-d') }}" required>
                            </div>
                        </div>
                    </div>

                    {{-- BAGIAN 2: DAFTAR BARANG --}}
                    <h6 class="fw-bold text-dark mb-3">
                        <i class="fa-solid fa-boxes-stacked me-2 text-primary"></i>Edit Daftar Barang
                    </h6>

                    <div class="table-responsive rounded-3 border">
                        <table class="table table-bordered mb-0 align-middle">
                            <thead class="bg-light text-secondary">
                                <tr>
                                    <th class="fw-bold fs-7 text-uppercase ps-3">Nama Barang</th>
                                    <th width="20%" class="fw-bold fs-7 text-uppercase text-center">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($peminjaman->detail as $index => $detail)
                                    <tr>
                                        <td class="ps-3">
                                            {{-- HIDDEN ID DETAIL (PENTING) --}}
                                            <input type="hidden" name="details[{{ $index }}][id_detail]" value="{{ $detail->id_detail }}">

                                            @if ($detail->tanggal_dikembalikan)
                                                {{-- CASE A: Barang SUDAH Kembali (Readonly) --}}
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light border-end-0 text-success"><i class="fa-solid fa-check-circle"></i></span>
                                                    <input type="text" class="form-control bg-light border-start-0 text-muted"
                                                        value="{{ $detail->item->nama_item }} (Sudah Kembali)" readonly>
                                                    <input type="hidden" name="details[{{ $index }}][id_item]" value="{{ $detail->id_item }}">
                                                </div>
                                            @else
                                                {{-- CASE B: Barang BELUM Kembali (Bisa Edit) --}}
                                                <select name="details[{{ $index }}][id_item]" class="form-select shadow-none">
                                                    @foreach ($items as $item)
                                                        {{-- Tampilkan item ini ATAU item lain yang stoknya ada --}}
                                                        @if($item->id_item == $detail->id_item || $item->stok > 0)
                                                            <option value="{{ $item->id_item }}"
                                                                {{ $detail->id_item == $item->id_item ? 'selected' : '' }}>
                                                                {{ $item->nama_item }} (Sisa Stok: {{ $item->stok }})
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($detail->tanggal_dikembalikan)
                                                {{-- CASE A: Readonly Jumlah --}}
                                                <input type="text" class="form-control bg-light text-center" value="{{ $detail->jumlah }}" readonly>
                                                <input type="hidden" name="details[{{ $index }}][jumlah]" value="{{ $detail->jumlah }}">
                                            @else
                                                {{-- CASE B: Edit Jumlah --}}
                                                <input type="number" name="details[{{ $index }}][jumlah]"
                                                    class="form-control text-center shadow-none" value="{{ $detail->jumlah }}" min="1" required>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <small class="text-muted fst-italic mt-2 d-block">
                        <i class="fa-solid fa-circle-info me-1"></i>
                        Barang yang sudah dikembalikan tidak dapat diedit jumlah maupun jenisnya.
                    </small>

                    {{-- TOMBOL AKSI --}}
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-light px-4 border">
                            <i class="fa-solid fa-arrow-left me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm">
                            <i class="fa-solid fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>

                </div>
            </div>
        </form>

    </div>
</div>

<style>
    .fs-7 { font-size: 0.75rem; letter-spacing: 0.5px; }
    .form-control:focus, .form-select:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.1);
    }
    .input-group-text { font-size: 0.9rem; }
    
    /* Tabel input styling */
    .table .form-control, .table .form-select {
        border-radius: 6px;
        font-size: 0.9rem;
    }
</style>

@endsection