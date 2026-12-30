@extends('layouts.app')

@section('content')
<div class="p-5 space-y-5">

    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <p class="text-xs text-slate-500">Selamat datang kembali,</p>
            <h1 class="text-xl font-bold text-[#1B2A4A]">Toko Plastik Jaya</h1>
        </div>
        <div class="w-10 h-10 rounded-full bg-[#1B2A4A]/10 flex items-center justify-center text-[#1B2A4A] font-bold text-sm">
            TP
        </div>
    </div>

    <!-- Kartu Omzet Hari Ini (Navy) -->
    <div class="bg-[#1B2A4A] text-white rounded-2xl p-5 shadow-lg relative overflow-hidden">
        <div class="relative z-10">
            <p class="text-xs text-slate-300 mb-1">Omzet Penjualan Hari Ini</p>
            <h2 class="text-3xl font-bold tracking-tight">Rp {{ number_format($omzetHariIni, 0, ',', '.') }}</h2>
            
            <div class="mt-4 pt-3 border-t border-white/10 flex justify-between text-xs">
                <div>
                    <span class="text-slate-300 block">Pengeluaran</span>
                    <span class="font-semibold text-red-300">Rp {{ number_format($pengeluaranHariIni, 0, ',', '.') }}</span>
                </div>
                <div class="text-right">
                    <span class="text-slate-300 block">Total Piutang</span>
                    <span class="font-semibold text-amber-300">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol Aksi Utama (Thumb-zone friendly) -->
    <div class="grid grid-cols-2 gap-3">
        <a href="{{ url('/penjualan') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl p-4 flex items-center justify-center gap-2 font-semibold shadow-sm transition active:scale-95">
            <i data-lucide="plus-circle" class="w-5 h-5"></i>
            <span class="text-sm">Catat Jual</span>
        </a>
        <a href="{{ url('/pengeluaran') }}" class="bg-white hover:bg-slate-50 text-[#1B2A4A] border border-slate-200 rounded-xl p-4 flex items-center justify-center gap-2 font-semibold shadow-sm transition active:scale-95">
            <i data-lucide="minus-circle" class="w-5 h-5 text-red-500"></i>
            <span class="text-sm">Pengeluaran</span>
        </a>
    </div>

    <!-- Menu Cepat -->
    <div>
        <h3 class="text-sm font-bold text-[#1B2A4A] mb-3">Akses Cepat</h3>
        <div class="grid grid-cols-2 gap-3">
            <a href="{{ url('/stok') }}" class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm flex items-center gap-3 active:scale-95 transition">
                <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-800">Cek Harga</p>
                    <p class="text-[11px] text-slate-400">Lihat stok barang</p>
                </div>
            </a>
            <a href="{{ url('/piutang') }}" class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm flex items-center gap-3 active:scale-95 transition">
                <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-800">Piutang</p>
                    <p class="text-[11px] text-slate-400">Cek kasbon</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Transaksi Terakhir -->
    <div>
        <div class="flex justify-between items-center mb-3">
            <h3 class="text-sm font-bold text-[#1B2A4A]">Penjualan Terbaru</h3>
            <a href="{{ url('/laporan') }}" class="text-xs text-blue-600 font-medium">Lihat Semua</a>
        </div>
        <div class="space-y-2">
            @forelse ($transaksiTerbaru as $trx)
                <div class="bg-white p-3.5 rounded-xl border border-slate-100 shadow-sm flex justify-between items-center">
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ $trx->nama_pembeli }}</p>
                        <p class="text-[11px] text-slate-400">{{ ucfirst($trx->metode_bayar) }} • {{ $trx->tanggal }}</p>
                    </div>
                    <span class="text-sm font-bold text-emerald-600">+ Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</span>
                </div>
            @empty
                <div class="bg-white p-6 rounded-xl border border-dashed border-slate-300 text-center">
                    <p class="text-xs text-slate-400">Belum ada penjualan hari ini.</p>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection