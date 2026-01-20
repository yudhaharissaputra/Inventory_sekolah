<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal</title>

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    {{-- Font Poppins --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-8px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
    </style>
</head>

{{-- BACKGROUND PUTIH --}}

<body class="bg-white flex items-center justify-center min-h-screen relative overflow-hidden p-4">

    {{-- Dekorasi Background --}}
    <div
        class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-gray-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob">
    </div>
    <div
        class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-gray-200 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000">
    </div>

    {{-- CARD UTAMA: MELEBAR (HORIZONTAL LAYOUT) --}}
    {{-- Perubahan: 'max-w-5xl' (lebar) dan 'flex-row' (sebelahan) --}}
    <div
        class="bg-gray-300 rounded-[30px] shadow-[0_35px_60px_-15px_rgba(0,0,0,0.15)] w-full max-w-5xl flex flex-col md:flex-row relative z-10 border border-gray-100/50 overflow-hidden">

        {{-- KOLOM KIRI: BRANDING & LOGO --}}
        {{-- Menggunakan border kanan tipis sebagai pemisah visual --}}
        <div
            class="w-full md:w-1/2 p-10 flex flex-col justify-center items-center text-center relative border-b md:border-b-0 md:border-r border-gray-400/10 bg-gray-300/50">

            {{-- Logo Container Neumorphic --}}
            <div
                class="bg-gray-300 p-6 rounded-[2.5rem] shadow-[8px_8px_16px_#bebebe,-8px_-8px_16px_#ffffff] mb-8 animate-float">
                <img src="{{ asset('images/skanedaaaaaa.png') }}" alt="Logo Skaneda"
                    class="w-48 h-auto object-contain drop-shadow-md">
            </div>

            <h2 class="text-3xl font-bold text-gray-800 tracking-tight mb-2">Sistem Inventaris</h2>
            <p class="text-gray-500 text-sm font-medium tracking-widest uppercase">SMK Negeri 2 Mojokerto</p>

            {{-- Hiasan Garis --}}
            <div class="w-16 h-1 bg-gray-800 mt-6 rounded-full opacity-20"></div>
        </div>

        {{-- KOLOM KANAN: FORMULIR --}}
        <div class="w-full md:w-1/2 p-10 md:p-12 flex flex-col justify-center bg-gray-300">

            <div class="mb-8">
                <h3 class="text-xl font-bold text-gray-700">Login Akun</h3>
                <p class="text-gray-500 text-sm">Masuk untuk mengelola data sekolah.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Input No Induk --}}
                <div class="group">
                    <label class="block text-gray-600 text-[10px] font-bold uppercase tracking-wider mb-2 ml-1">
                        Email</label>
                    <div class="relative flex items-center">
                        <div class="absolute left-4 text-gray-500">
                            <i class="fa-regular fa-user"></i>
                        </div>
                        <input type="text" name="no_induk" required
                            class="w-full bg-gray-200 text-gray-800 text-base font-medium pl-11 pr-4 py-3.5 rounded-xl 
                                   border-none shadow-[inset_2px_2px_5px_#bebebe,inset_-2px_-2px_5px_#ffffff] 
                                   focus:ring-2 focus:ring-gray-400 focus:bg-gray-100 transition-all duration-300 outline-none placeholder-gray-400"
                            placeholder="ID Pengguna">
                    </div>
                </div>

                {{-- Input Password --}}
                <div class="group">
                    <label
                        class="block text-gray-600 text-[10px] font-bold uppercase tracking-wider mb-2 ml-1">Password</label>
                    <div class="relative flex items-center">
                        <div class="absolute left-4 text-gray-500">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <input type="password" name="password" required
                            class="w-full bg-gray-200 text-gray-800 text-base font-medium pl-11 pr-4 py-3.5 rounded-xl 
                                   border-none shadow-[inset_2px_2px_5px_#bebebe,inset_-2px_-2px_5px_#ffffff] 
                                   focus:ring-2 focus:ring-gray-400 focus:bg-gray-100 transition-all duration-300 outline-none placeholder-gray-400"
                            placeholder="••••••••">
                    </div>
                </div>

                {{-- BUTTON --}}
                <div class="pt-2">
                    <button type="submit"
                        class="w-full bg-gray-900 text-white font-bold text-base py-3.5 rounded-xl 
                               shadow-[5px_5px_15px_#a6a6a6,-5px_-5px_15px_#ffffff] 
                               hover:bg-black hover:scale-[1.02] hover:shadow-xl 
                               active:scale-[0.98] active:shadow-inner 
                               transition-all duration-300 flex justify-center items-center gap-2">
                        <span>Login</span>
                        <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    </button>
                </div>

            </form>

            <div class="mt-8 text-center">
                <p class="text-gray-400 text-[10px]">
                    &copy; {{ date('Y') }} Skaneda Inventory System.
                </p>
            </div>
        </div>

    </div>

</body>

</html>
