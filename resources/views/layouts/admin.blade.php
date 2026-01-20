<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Sistem Inventory' }}</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #4e73df;
            --primary-light: #eff3ff; /* Warna background soft untuk aktif */
            --secondary-color: #858796;
            --bg-color: #f8f9fc;
            --sidebar-width: 260px; /* Sedikit dilebarkan agar lega */
            --text-color: #5a5c69;
        }

        body {
            background-color: var(--bg-color);
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            color: var(--text-color);
        }

        /* --- SIDEBAR MODERN STYLING --- */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: #ffffff;
            /* Border kanan dihapus, ganti dengan shadow halus */
            border-right: none; 
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); /* Transisi lebih smooth */
            box-shadow: 4px 0 24px rgba(0,0,0,0.02); /* Shadow sangat halus */
        }

        .sidebar-content {
            padding: 25px 20px;
            height: 100%;
            overflow-y: auto;
            /* Scrollbar tipis custom */
            scrollbar-width: thin;
            scrollbar-color: #e3e6f0 transparent;
        }

        .sidebar-logo {
            width: 140px; 
            height: auto;
            display: block;
            margin: 0 auto 35px auto;
            transition: transform 0.3s;
        }
        .sidebar-logo:hover {
            transform: scale(1.05);
        }

        .menu-category {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #b0b3c5;
            font-weight: 700;
            margin-top: 25px;
            margin-bottom: 12px;
            padding-left: 18px; /* Sejajar dengan teks menu */
        }

        /* --- MENU ITEM (PROFESIONAL STYLE) --- */
        .menu-item {
            display: flex;
            align-items: center;
            padding: 12px 18px;
            margin-bottom: 6px;
            border-radius: 12px; /* Lebih rounded */
            text-decoration: none;
            color: var(--text-color);
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .menu-item i {
            width: 24px;
            text-align: center;
            margin-right: 12px;
            font-size: 1.1rem;
            color: #d1d3e2; /* Icon warna abu soft saat tidak aktif */
            transition: color 0.3s;
        }

        /* Hover State: Geser sedikit, ganti warna teks & icon */
        .menu-item:hover {
            background-color: #fff; /* Tetap putih */
            color: var(--primary-color);
            padding-left: 23px; /* Efek geser kanan */
        }
        .menu-item:hover i {
            color: var(--primary-color);
        }

        /* Active State: Background soft, Icon Primary, Bold, Indicator */
        .menu-item.active {
            background-color: var(--primary-light); /* Biru sangat muda */
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .menu-item.active i {
            color: var(--primary-color);
        }

        /* Garis Indikator di Kiri untuk Active Menu */
        .menu-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            height: 20px;
            width: 4px;
            background-color: var(--primary-color);
            border-top-right-radius: 4px;
            border-bottom-right-radius: 4px;
        }

        /* --- MAIN CONTENT & HEADER --- */
        .content-wrapper {
            margin-left: var(--sidebar-width);
            transition: all 0.3s ease;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #f8f9fc;
        }

        .top-header {
            height: 75px; /* Sedikit lebih tinggi */
            background: #ffffff;
            /* Border bawah dihapus, ganti shadow agar floating */
            border-bottom: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.015); /* Shadow super halus */
            position: sticky; /* Header tetap di atas */
            top: 0;
            z-index: 900;
        }

        /* Profile */
        .profile-img {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .main-content {
            padding: 35px;
            flex-grow: 1;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 768px) {
            .sidebar { margin-left: calc(var(--sidebar-width) * -1); }
            .content-wrapper { margin-left: 0; }
            /* Saat aktif di mobile, munculkan sidebar */
            .sidebar.active { 
                margin-left: 0; 
                box-shadow: 5px 0 20px rgba(0,0,0,0.1);
            } 
        }
    </style>
</head>

<body>

    <nav class="sidebar">
        <div class="sidebar-content">
            <div class="text-center">
                {{-- Pastikan gambar logo ada, jika tidak ada ganti teks --}}
                <img src="{{ asset('images/skanedaaaaaa.png') }}" alt="SKANEDA Inventory" class="sidebar-logo">
            </div>

            <div class="menu-category">Home</div>
            <a href="/dashboard" class="menu-item {{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i> 
                <span>Dashboard</span>
            </a>

            <div class="menu-category">Master Data</div>
            <a href="{{ route('peminjam.index') }}" class="menu-item {{ request()->routeIs('peminjam.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i> 
                <span>Data Peminjam</span>
            </a>
            <a href="{{ route('category.index') }}" class="menu-item {{ request()->is('category*') ? 'active' : '' }}">
                <i class="fa-solid fa-layer-group"></i> 
                <span>Kategori</span>
            </a>
            <a href="{{ route('item.index') }}" class="menu-item {{ request()->is('item*') ? 'active' : '' }}">
                <i class="fa-solid fa-box-open"></i> 
                <span>Data Barang</span>
            </a>

            <div class="menu-category">Sirkulasi</div>
            <a href="{{ route('peminjaman.index') }}" class="menu-item {{ request()->is('peminjaman*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-signature"></i> 
                <span>Peminjaman</span>
            </a>
        </div>
    </nav>

    <div class="content-wrapper">
        
        <header class="top-header">
            <button class="btn btn-link text-secondary d-md-none p-0" id="sidebarToggle" style="font-size: 1.2rem;">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="d-none d-md-block">
                <h6 class="mb-0 fw-bold" style="color: #4e73df; letter-spacing: 0.5px;">{{ $title ?? 'INVENTORY SYSTEM' }}</h6>
            </div>

            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle gap-3" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="text-end d-none d-lg-block">
                        <small class="d-block text-muted fw-medium" style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px;">Admin Sekolah</small>
                        <span class="fw-bold text-dark" style="font-size: 14px;">{{ Auth::user()->name ?? 'Administrator' }}</span>
                    </div>
                    {{-- Avatar Placeholder jika tidak ada gambar user --}}
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 40px; height: 40px; font-size: 1.2rem;">
                        {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2" aria-labelledby="profileDropdown">
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item text-danger py-2 fw-medium">
                                <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <main class="main-content">
            
            {{-- ALERT NOTIFIKASI OTOMATIS --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4 rounded-3 d-flex align-items-center" role="alert">
                    <i class="fa-solid fa-circle-check me-2 fs-5"></i> 
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4 rounded-3 d-flex align-items-center" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2 fs-5"></i> 
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- CONTENT DARI BLADE LAIN --}}
            @yield('content')
        </main>

        <footer class="bg-white p-4 text-center text-secondary small mt-auto border-top-0 shadow-sm-top">
            <span class="opacity-75">&copy; {{ date('Y') }} Inventory Sekolah - <strong>SKANEDA</strong>. All rights reserved.</span>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle Sidebar Mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
        });
    </script>
    
    @stack('scripts')
</body>
</html>