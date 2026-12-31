@extends('layouts.app')

@section('content')
    <div class="p-5 space-y-5 pb-24">

        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-[#1B2A4A]">Toko Plastik</h1>
                <p class="text-xs text-slate-500">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
            </div>
            <div class="w-10 h-10 rounded-full bg-[#1B2A4A] text-white flex items-center justify-center shadow-sm">
                <i data-lucide="store" class="w-5 h-5"></i>
            </div>
        </div>

        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium rounded-xl p-3">
                {{ session('success') }}
            </div>
        @endif

        <!-- Kartu Ringkasan Untung & Penjualan Hari Ini -->
        <div class="bg-[#1B2A4A] text-white rounded-2xl p-5 shadow-md space-y-4">
            <div>
                <p class="text-xs text-slate-300">Keuntungan Bersih Hari Ini</p>
                <h2 class="text-3xl font-bold text-emerald-400 mt-1">
                    Rp {{ number_format($untungHariIni ?? 0, 0, ',', '.') }}
                </h2>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-3 border-t border-white/10">
                <div>
                    <p class="text-[11px] text-slate-300">Penjualan Hari Ini</p>
                    <p class="text-sm font-bold mt-0.5">
                        Rp {{ number_format($penjualanHariIni ?? 0, 0, ',', '.') }}
                    </p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-300">Untung Bulan Ini</p>
                    <p class="text-sm font-bold text-emerald-300 mt-0.5">
                        Rp {{ number_format($untungBulanIni ?? 0, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Peringatan Stok Menipis (Muncul Otomatis) -->
        @if (($stokMenipis ?? 0) > 0)
            <a href="{{ url('/stok') }}"
                class="flex items-center justify-between bg-amber-50 border border-amber-200 rounded-2xl p-3.5 text-amber-800 active:scale-[0.98] transition">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-600"></i>
                    <div>
                        <p class="text-xs font-bold">Ada {{ $stokMenipis }} barang hampir habis!</p>
                        <p class="text-[11px] text-amber-700">Ketuk untuk cek & restok barang</p>
                    </div>
                </div>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </a>
        @endif

        <!-- Menu Utama (Tanpa Utang/Piutang) -->
        <div class="space-y-3">
            <h3 class="text-sm font-bold text-[#1B2A4A]">Menu Utama</h3>

            <div class="grid grid-cols-2 gap-3">
                <a href="{{ url('/penjualan') }}"
                    class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex flex-col items-start gap-3 active:scale-95 transition">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                        <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-[#1B2A4A]">Catat Penjualan</p>
                        <p class="text-[11px] text-slate-500">Barang terjual & untung</p>
                    </div>
                </a>

                <a href="{{ url('/stok') }}"
                    class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex flex-col items-start gap-3 active:scale-95 transition">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center">
                        <i data-lucide="package" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-[#1B2A4A]">Stok & Restok</p>
                        <p class="text-[11px] text-slate-500">Atur harga & sisa stok</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Transaksi Terbaru -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-[#1B2A4A]">Transaksi Terbaru</h3>
                <a href="{{ url('/riwayat') }}" class="text-xs font-semibold text-blue-600 hover:underline">
                    Lihat Semua →
                </a>
            </div>

            <div class="space-y-2.5">
                @forelse ($transaksiTerbaru as $trx)
                    <div class="bg-white rounded-2xl p-3.5 border border-slate-100 shadow-sm flex items-center justify-between">
                        <div class="space-y-0.5">
                            <p class="text-sm font-bold text-[#1B2A4A]">
                                {{ $trx->barang->nama_barang ?? 'Barang dihapus' }}
                                <span class="text-xs font-medium text-slate-500">
                                    ({{ $trx->qty }} {{ $trx->barang->satuan ?? 'pcs' }})
                                </span>
                            </p>
                            <p class="text-[11px] text-slate-400">
                                {{ $trx->nama_pembeli }} • {{ \Carbon\Carbon::parse($trx->tanggal)->translatedFormat('d M') }} •
                                {{ ucfirst($trx->metode_bayar) }}
                            </p>
                        </div>

                        <div class="text-right space-y-0.5">
                            <p class="text-sm font-bold text-slate-800">
                                Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                            </p>
                            <p class="text-[11px] font-semibold text-emerald-600">
                                +Rp {{ number_format($trx->keuntungan, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl p-5 border border-slate-100 text-center">
                        <p class="text-xs text-slate-400">Belum ada transaksi penjualan hari ini.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
@endsection