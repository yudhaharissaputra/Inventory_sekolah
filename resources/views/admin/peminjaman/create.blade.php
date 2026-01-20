@extends('layouts.admin')

@section('content')
    {{-- HEADER: JUDUL --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1 text-primary">Buat Transaksi Peminjaman</h4>
        <small class="text-muted">Isi formulir berikut untuk mencatat peminjaman barang baru.</small>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-12">

            <form action="{{ route('peminjaman.store') }}" method="POST">
                @csrf

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">

                        {{-- BAGIAN 1: DATA PEMINJAM & WAKTU --}}
                        <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-user-tag me-2 text-primary"></i>1. Data
                            Peminjam</h6>

                        <div class="row">
                            {{-- PILIH PEMINJAM --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-secondary fs-7 text-uppercase fw-bold">Nama Peminjam</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i
                                            class="fa-solid fa-user text-muted"></i></span>
                                    <select name="id_peminjam" class="form-select border-start-0" required>
                                        <option value="">-- Pilih Peminjam --</option>
                                        @foreach ($peminjam as $p)
                                            @if (strtolower($p->nama) !== 'admin' && strtolower($p->role ?? '') !== 'admin')
                                                <option value="{{ $p->id_peminjam }}" data-kelas="{{ $p->kelas }}"
                                                    data-telp="{{ $p->no_telp }}">
                                                    {{ $p->nama }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- KELAS (READONLY) --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-secondary fs-7 text-uppercase fw-bold">Kelas / Jabatan</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i
                                            class="fa-solid fa-graduation-cap text-muted"></i></span>
                                    <input type="text" id="kelas" class="form-control border-start-0 bg-light"
                                        readonly placeholder="-">
                                </div>
                            </div>

                            {{-- NO TELP (READONLY) --}}
                            <div class="col-md-4 mb-3">
                                <label class="form-label text-secondary fs-7 text-uppercase fw-bold">No. Telepon</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i
                                            class="fa-solid fa-phone text-muted"></i></span>
                                    <input type="text" id="no_telp" class="form-control border-start-0 bg-light"
                                        readonly placeholder="-">
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            {{-- TANGGAL PINJAM --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-secondary fs-7 text-uppercase fw-bold">Tanggal Pinjam</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i
                                            class="fa-regular fa-calendar-days text-muted"></i></span>
                                    <input type="date" name="tanggal_pinjam" class="form-control border-start-0"
                                        value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>

                            {{-- TANGGAL KEMBALI --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-secondary fs-7 text-uppercase fw-bold">Rencana Kembali</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i
                                            class="fa-solid fa-rotate-left text-muted"></i></span>
                                    <input type="date" name="tanggal_kembali" class="form-control border-start-0"
                                        required>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 text-muted opacity-25">

                        {{-- BAGIAN 2: KERANJANG BARANG --}}
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-cart-shopping me-2 text-primary"></i>2.
                                Daftar Barang</h6>
                            <button type="button" class="btn btn-success btn-sm shadow-sm" id="btn-add-row">
                                <i class="fa fa-plus me-1"></i> Tambah Baris
                            </button>
                        </div>

                        <div class="table-responsive rounded-3 border">
                            <table class="table table-bordered mb-0" id="table-items">
                                <thead class="bg-light text-secondary">
                                    <tr>
                                        <th width="30%" class="fw-bold fs-7 text-uppercase ps-3">Kategori</th>
                                        <th width="40%" class="fw-bold fs-7 text-uppercase">Nama Barang</th>
                                        <th width="20%" class="fw-bold fs-7 text-uppercase">Jumlah</th>
                                        <th width="10%" class="text-center fw-bold fs-7 text-uppercase">Hapus</th>
                                    </tr>
                                </thead>
                                <tbody class="align-middle">
                                    <tr>
                                        <td class="ps-3">
                                            <select class="form-select kategori-select shadow-none" required>
                                                <option value="">Pilih Kategori...</option>
                                                @foreach ($kategori as $k)
                                                    <option value="{{ $k->id_category }}">{{ $k->nama_category }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <select name="details[0][id_item]" class="form-select item-select shadow-none"
                                                required disabled>
                                                <option value="">-- Pilih Kategori Dulu --</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" name="details[0][jumlah]" class="form-control shadow-none"
                                                min="1" value="1" required>
                                        </td>
                                        <td class="text-center">
                                            <button type="button"
                                                class="btn btn-light text-danger btn-sm remove-row border" disabled>
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <small class="text-muted fst-italic mt-2 d-block">* Pastikan stok barang mencukupi.</small>

                        {{-- TOMBOL AKSI --}}
                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-light px-4 border">
                                <i class="fa-solid fa-arrow-left me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                <i class="fa-solid fa-save me-1"></i> Simpan Transaksi
                            </button>
                        </div>

                    </div>
                </div>
            </form>

        </div>
    </div>

    {{-- STYLE TAMBAHAN --}}
    <style>
        .fs-7 {
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.1);
        }

        .input-group-text {
            font-size: 0.9rem;
        }

        /* Agar input di tabel terlihat clean */
        #table-items .form-control,
        #table-items .form-select {
            border-radius: 6px;
            font-size: 0.9rem;
        }
    </style>
@endsection

@push('scripts')
    <script>
        const itemsData = @json($items); // Data item dari controller
        let rowIndex = 0;

        // 1. Auto-fill Data Peminjam
        document.querySelector('select[name="id_peminjam"]').addEventListener('change', function() {
            const option = this.options[this.selectedIndex];
            document.getElementById('kelas').value = option.getAttribute('data-kelas') || '';
            document.getElementById('no_telp').value = option.getAttribute('data-telp') || '';
        });

        // 2. Logic Dropdown Bertingkat (Kategori -> Item)
        document.getElementById('table-items').addEventListener('change', function(e) {
            if (e.target.classList.contains('kategori-select')) {
                const row = e.target.closest('tr');
                const itemSelect = row.querySelector('.item-select');
                const catId = e.target.value;

                // Reset
                itemSelect.innerHTML = '<option value="">-- Pilih Barang --</option>';
                itemSelect.disabled = true;

                if (catId) {
                    // Filter item berdasarkan kategori & stok > 0
                    const filtered = itemsData.filter(i => i.id_category == catId && i.stok > 0);

                    if (filtered.length === 0) {
                        itemSelect.innerHTML = '<option value="">-- Stok Kosong --</option>';
                    } else {
                        filtered.forEach(i => {
                            const opt = document.createElement('option');
                            opt.value = i.id_item;
                            // Tampilkan nama & sisa stok
                            opt.textContent = `${i.nama_item} (Sisa: ${i.stok})`;
                            itemSelect.appendChild(opt);
                        });
                        itemSelect.disabled = false;
                    }
                }
            }
        });

        // 3. Tambah Baris Baru
        document.getElementById('btn-add-row').addEventListener('click', function() {
            rowIndex++;
            const tableBody = document.querySelector('#table-items tbody');

            // Generate HTML Baris Baru
            const newRow = `
            <tr>
                <td class="ps-3">
                    <select class="form-select kategori-select shadow-none" required>
                        <option value="">Pilih Kategori...</option>
                        @foreach ($kategori as $k)
                            <option value="{{ $k->id_category }}">{{ $k->nama_category }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <select name="details[${rowIndex}][id_item]" class="form-select item-select shadow-none" required disabled>
                        <option value="">-- Pilih Kategori Dulu --</option>
                    </select>
                </td>
                <td>
                    <input type="number" name="details[${rowIndex}][jumlah]" class="form-control shadow-none" min="1" value="1" required>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-light text-danger btn-sm remove-row border" onclick="this.closest('tr').remove()">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </td>
            </tr>
            `;
            tableBody.insertAdjacentHTML('beforeend', newRow);
        });
    </script>
@endpush
