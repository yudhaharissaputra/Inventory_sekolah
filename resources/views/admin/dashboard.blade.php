@extends('layouts.admin')

@section('content')
    {{-- 1. WELCOME BANNER (MODERN GRADIENT STYLE) --}}
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-lg position-relative overflow-hidden text-white"
                style="background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); border-radius: 20px;">

                {{-- BACKGROUND PATTERN (ABSTRAK) --}}
                <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10"
                    style="background-image: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.3) 0%, transparent 50%), radial-gradient(circle at 80% 20%, rgba(255,255,255,0.2) 0%, transparent 40%); pointer-events: none;">
                </div>

                {{-- ILUSTRASI VEKTOR (BISA DIGANTI GAMBAR LAIN) --}}
                {{-- Menggunakan FontAwesome Icon Besar yang diposisikan absolut --}}
                <div class="position-absolute end-0 bottom-0 opacity-25 me-4 mb-n3 d-none d-md-block"
                    style="transform: rotate(-15deg);">
                    <i class="fa-solid fa-school-flag" style="font-size: 10rem; color: rgba(255,255,255,0.4);"></i>
                </div>

                <div class="card-body p-5 position-relative z-1">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <h2 class="fw-bold mb-2 display-6">Halo, {{ Auth::user()->name ?? 'Administrator' }}! 👋</h2>
                            <p class="mb-4 fs-5 opacity-90 fw-light">Selamat datang di Panel Inventaris Sekolah. Pantau aset
                                dan sirkulasi barang dengan mudah hari ini.</p>

                            <div class="d-flex gap-3">
                                <a href="{{ route('peminjaman.create') }}"
                                    class="btn btn-light text-primary fw-bold px-4 py-2 shadow-sm rounded-pill transition-hover">
                                    <i class="fa-solid fa-plus me-2"></i> Buat Peminjaman Baru
                                </a>
                                <a href="{{ route('item.index') }}"
                                    class="btn btn-outline-light fw-bold px-4 py-2 rounded-pill transition-hover">
                                    <i class="fa-solid fa-box-open me-2"></i> Cek Stok Barang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. STATISTIC CARDS (CLEAN & MINIMALIST) --}}
    <div class="row g-4 mb-4">

        {{-- CARD 1: TOTAL SISWA --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden card-hover">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-uppercase text-muted fw-bold fs-7 mb-1 ls-1">Total Peminjam</p>
                            <h2 class="fw-bold text-dark mb-0 display-6">{{ $totalSiswa }}</h2>
                            <small class="text-success fw-medium"><i class="fa-solid fa-arrow-trend-up me-1"></i> Data
                                Aktif</small>
                        </div>
                        <div class="icon-shape bg-primary text-white rounded-4 shadow-sm">
                            <i class="fa-solid fa-users fa-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-top border-light">
                        <a href="{{ route('peminjam.index') }}"
                            class="text-decoration-none text-secondary fw-bold fs-7 d-flex align-items-center group-hover-link">
                            Lihat Semua Data <i class="fa-solid fa-arrow-right ms-2 transition-icon"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- CARD 2: TOTAL BARANG --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden card-hover">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-uppercase text-muted fw-bold fs-7 mb-1 ls-1">Total Barang</p>
                            <h2 class="fw-bold text-dark mb-0 display-6">{{ $totalItem }}</h2>
                            <small class="text-success fw-medium"><i class="fa-solid fa-check-circle me-1"></i> Stok
                                Tersedia</small>
                        </div>
                        <div class="icon-shape bg-success text-white rounded-4 shadow-sm">
                            <i class="fa-solid fa-box-open fa-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-top border-light">
                        <a href="{{ route('item.index') }}"
                            class="text-decoration-none text-secondary fw-bold fs-7 d-flex align-items-center group-hover-link">
                            Lihat Semua Barang <i class="fa-solid fa-arrow-right ms-2 transition-icon"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- CARD 3: TRANSAKSI --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden card-hover">
                <div class="card-body p-4 position-relative">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-uppercase text-muted fw-bold fs-7 mb-1 ls-1">Pemijaman</p>
                            <h2 class="fw-bold text-dark mb-0 display-6">{{ $totalPinjam }}</h2>
                            <small class="text-warning fw-medium"><i class="fa-solid fa-clock me-1"></i> Sedang
                                Berjalan</small>
                        </div>
                        <div class="icon-shape bg-warning text-white rounded-4 shadow-sm">
                            <i class="fa-solid fa-file-signature fa-lg"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-top border-light">
                        <a href="{{ route('peminjaman.index') }}"
                            class="text-decoration-none text-secondary fw-bold fs-7 d-flex align-items-center group-hover-link">
                            Cek Peminjaman <i class="fa-solid fa-arrow-right ms-2 transition-icon"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <style>
        /* UTILITIES */
        .fs-7 {
            font-size: 0.75rem;
        }

        .ls-1 {
            letter-spacing: 0.8px;
        }

        .display-6 {
            font-size: 2.2rem;
        }

        /* HOVER EFFECTS */
        .transition-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1) !important;
        }

        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08) !important;
        }

        /* ICON SHAPE */
        .icon-shape {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        /* LINK ANIMATION */
        .group-hover-link:hover {
            color: #4e73df !important;
        }

        .group-hover-link:hover .transition-icon {
            transform: translateX(5px);
            color: #4e73df;
        }

        .transition-icon {
            transition: transform 0.2s;
        }
    </style>
@endsection
