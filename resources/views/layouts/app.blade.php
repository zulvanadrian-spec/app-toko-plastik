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
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-200 text-slate-900 overflow-x-hidden">

    <!-- Container Mobile-First: w-full di HP, maksimal max-w-md & di tengah saat dibuka di laptop -->
    <div class="w-full max-w-md mx-auto min-h-screen bg-[#F4F6F9] relative shadow-2xl pb-24 flex flex-col overflow-x-hidden">
        
        <!-- Isi Halaman -->
        <main class="flex-1 w-full">
            @yield('content')
        </main>

        <!-- Bottom Navigation Bar -->
        <nav class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-md bg-white border-t border-slate-200 px-4 py-3 flex justify-between items-center z-50">
            <a href="{{ url('/') }}" class="flex flex-col items-center gap-1 {{ request()->is('/') ? 'text-[#1B2A4A] font-semibold' : 'text-slate-400' }}">
                <i data-lucide="home" class="w-5 h-5"></i>
                <span class="text-[11px]">Beranda</span>
            </a>
            <a href="{{ url('/penjualan') }}" class="flex flex-col items-center gap-1 {{ request()->is('penjualan*') ? 'text-[#1B2A4A] font-semibold' : 'text-slate-400' }}">
                <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                <span class="text-[11px]">Jual</span>
            </a>
            <a href="{{ url('/pengeluaran') }}" class="flex flex-col items-center gap-1 {{ request()->is('pengeluaran*') ? 'text-[#1B2A4A] font-semibold' : 'text-slate-400' }}">
                <i data-lucide="wallet" class="w-5 h-5"></i>
                <span class="text-[11px]">Keluar</span>
            </a>
            <a href="{{ url('/laporan') }}" class="flex flex-col items-center gap-1 {{ request()->is('laporan*') ? 'text-[#1B2A4A] font-semibold' : 'text-slate-400' }}">
                <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                <span class="text-[11px]">Laporan</span>
            </a>
            <a href="{{ url('/stok') }}" class="flex flex-col items-center gap-1 {{ request()->is('stok*') ? 'text-[#1B2A4A] font-semibold' : 'text-slate-400' }}">
                <i data-lucide="package" class="w-5 h-5"></i>
                <span class="text-[11px]">Stok</span>
            </a>
        </nav>

    </div>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>