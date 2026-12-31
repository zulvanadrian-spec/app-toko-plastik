<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Plastik Jaya</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Font Inter biar rapi kayak Figma -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-200 text-slate-900 overflow-x-hidden">

    <!-- Container Mobile-First: w-full di HP, maksimal max-w-md & di tengah saat dibuka di laptop -->
    <div
        class="w-full max-w-md mx-auto min-h-screen bg-[#F4F6F9] relative shadow-2xl pb-24 flex flex-col overflow-x-hidden">

        <!-- Isi Halaman -->
        <main class="flex-1 w-full">
            @yield('content')
        </main>

        <!-- Bottom Navigation Bar -->
        <nav class="fixed bottom-0 left-0 right-0 z-30 bg-white border-t border-slate-200 max-w-md mx-auto">
            <div class="grid grid-cols-4 h-16">
                <!-- Beranda -->
                <a href="{{ url('/') }}"
                    class="flex flex-col items-center justify-center gap-1 transition {{ request()->is('/') ? 'text-[#1B2A4A] font-bold' : 'text-slate-400 hover:text-slate-600' }}">
                    <i data-lucide="home" class="w-5 h-5"></i>
                    <span class="text-[11px]">Beranda</span>
                </a>

                <!-- Penjualan -->
                <a href="{{ url('/penjualan') }}"
                    class="flex flex-col items-center justify-center gap-1 transition {{ request()->is('penjualan*') ? 'text-[#1B2A4A] font-bold' : 'text-slate-400 hover:text-slate-600' }}">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    <span class="text-[11px]">Jual</span>
                </a>

                <!-- Stok -->
                <a href="{{ url('/stok') }}"
                    class="flex flex-col items-center justify-center gap-1 transition {{ request()->is('stok*') ? 'text-[#1B2A4A] font-bold' : 'text-slate-400 hover:text-slate-600' }}">
                    <i data-lucide="package" class="w-5 h-5"></i>
                    <span class="text-[11px]">Stok</span>
                </a>

                <!-- Logout -->
                <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Yakin mau keluar dari akun?')" class="w-full h-full">
                    @csrf
                    <button type="submit"
                        class="w-full h-full flex flex-col items-center justify-center gap-1 text-rose-500 hover:text-rose-600 transition">
                        <i data-lucide="log-out" class="w-5 h-5"></i>
                        <span class="text-[11px] font-medium">Keluar</span>
                    </button>
                </form>
            </div>
        </nav>
    </div>
    <script>
        lucide.createIcons();
    </script>
</body>

</html>