<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlasKas - Pembukuan Toko Plastik</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Font Inter biar rapi kayak Figma -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Favicon Tab Browser -->
    <link rel="icon" type="image/png" href="{{ asset('images/icon-plaskas.png') }}">

    <!-- Ikon saat di-Add to Home Screen di iPhone/Android -->
    <link rel="apple-touch-icon" href="{{ asset('images/icon-plaskas.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#1B2A4A">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800 antialiased">

    <div class="min-h-screen md:flex">
        <!-- Sidebar Desktop (Muncul di md: ke atas, sembunyi di HP) -->
        <aside class="hidden md:flex md:flex-col md:w-64 md:fixed md:inset-y-0 bg-[#1B2A4A] text-white z-40">
            <!-- Logo / Judul Toko -->
            <div class="px-5 py-4 border-b border-white/10">
                <div class="bg-white rounded-xl px-4 py-2.5 flex items-center justify-center shadow-sm">
                    <img src="{{ asset('images/logo-plaskas.png') }}" alt="PlasKas" class="h-10 w-auto object-contain">
                </div>
                <p class="text-[11px] text-slate-300 capitalize mt-2 text-center">
                    Login sebagai {{ auth()->user()->role }}
                </p>
            </div>

            <!-- Menu Navigasi Desktop -->
            <nav class="flex-1 px-4 py-6 space-y-1.5">
                <a href="{{ url('/') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->is('/') ? 'bg-white/15 text-white font-semibold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="home" class="w-5 h-5"></i>
                    <span>Beranda</span>
                </a>

                <a href="{{ url('/penjualan') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->is('penjualan*') ? 'bg-white/15 text-white font-semibold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    <span>Catat Penjualan</span>
                </a>

                <a href="{{ url('/stok') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->is('stok*') ? 'bg-white/15 text-white font-semibold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="package" class="w-5 h-5"></i>
                    <span>Stok & Restok</span>
                </a>

                <a href="{{ url('/riwayat') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->is('riwayat*') ? 'bg-white/15 text-white font-semibold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="history" class="w-5 h-5"></i>
                    <span>Riwayat Penjualan</span>
                </a>

                @if (auth()->user()->role === 'owner')
                    <a href="{{ url('/akun') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->is('akun*') ? 'bg-white/15 text-white font-semibold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <i data-lucide="users" class="w-5 h-5"></i>
                        <span>Kelola Akun</span>
                    </a>
                @endif
            </nav>

            <!-- Tombol Logout Desktop -->
            <div class="p-4 border-t border-white/10">
                <form action="{{ route('logout') }}" method="POST"
                    onsubmit="return confirm('Yakin mau keluar dari akun?')">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-rose-300 hover:bg-rose-500/20 hover:text-rose-200 transition">
                        <i data-lucide="log-out" class="w-5 h-5"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Konten Utama -->
        <main
            class="flex-1 w-full max-w-md mx-auto bg-slate-50 min-h-screen pb-20 md:ml-64 md:max-w-none md:pb-8 md:bg-slate-100">
            <div class="md:max-w-6xl md:mx-auto md:px-8 md:py-6">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Bottom Navigation Bar (Hanya muncul di HP, disembunyikan di md: ke atas) -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 z-30 bg-white border-t border-slate-200 max-w-md mx-auto">
        <div class="grid grid-cols-5 h-16">
            <a href="{{ url('/') }}"
                class="flex flex-col items-center justify-center gap-1 transition {{ request()->is('/') ? 'text-[#1B2A4A] font-bold' : 'text-slate-400 hover:text-slate-600' }}">
                <i data-lucide="home" class="w-5 h-5"></i>
                <span class="text-[10px]">Beranda</span>
            </a>

            <a href="{{ url('/penjualan') }}"
                class="flex flex-col items-center justify-center gap-1 transition {{ request()->is('penjualan*') ? 'text-[#1B2A4A] font-bold' : 'text-slate-400 hover:text-slate-600' }}">
                <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                <span class="text-[10px]">Jual</span>
            </a>

            <a href="{{ url('/stok') }}"
                class="flex items-center flex-col justify-center gap-1 transition {{ request()->is('stok*') ? 'text-[#1B2A4A] font-bold' : 'text-slate-400 hover:text-slate-600' }}">
                <i data-lucide="package" class="w-5 h-5"></i>
                <span class="text-[10px]">Stok</span>
            </a>

            <a href="{{ url('/riwayat') }}"
                class="flex flex-col items-center justify-center gap-1 transition {{ request()->is('riwayat*') ? 'text-[#1B2A4A] font-bold' : 'text-slate-400 hover:text-slate-600' }}">
                <i data-lucide="history" class="w-5 h-5"></i>
                <span class="text-[10px]">Riwayat</span>
            </a>

            <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Yakin mau keluar dari akun?')"
                class="w-full h-full">
                @csrf
                <button type="submit"
                    class="w-full h-full flex flex-col items-center justify-center gap-1 text-rose-500 hover:text-rose-600 transition">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                    <span class="text-[10px] font-medium">Keluar</span>
                </button>
            </form>
        </div>
    </nav>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>