@extends('layouts.app')

@section('content')
    <div class="p-5 space-y-5 pb-24">

        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-[#1B2A4A]">Riwayat Penjualan</h1>
                <p class="text-xs text-slate-500">Rekap transaksi & keuntungan bersih</p>
            </div>
            <a href="{{ url('/') }}"
                class="w-9 h-9 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
            </a>
        </div>

        <!-- Filter Bulan / Tanggal -->
        <form method="GET" action="{{ url('/riwayat') }}"
            class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm space-y-3">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-[11px] font-semibold text-slate-500 mb-1 block">Per Bulan</label>
                    <input type="month" name="bulan" value="{{ $bulan }}"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-slate-500 mb-1 block">Atau Tanggal</label>
                    <input type="date" name="tanggal" value="{{ $tanggal }}"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-medium focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
                </div>
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 bg-[#1B2A4A] text-white text-xs font-bold py-2.5 rounded-xl active:scale-95 transition">
                    Tampilkan
                </button>
                @if ($tanggal)
                    <a href="{{ url('/riwayat') }}"
                        class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-600 text-xs font-semibold flex items-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Ringkasan Total -->
        <div class="bg-[#1B2A4A] text-white rounded-2xl p-4 shadow-md space-y-3">
            <div>
                <p class="text-[11px] text-slate-300">Total Keuntungan Bersih</p>
                <p class="text-2xl font-bold text-emerald-400">
                    Rp {{ number_format($totalUntung, 0, ',', '.') }}
                </p>
            </div>
            <div class="grid grid-cols-2 gap-3 pt-2.5 border-t border-white/10">
                <div>
                    <p class="text-[10px] text-slate-300">Total Omzet</p>
                    <p class="text-sm font-bold">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-slate-300">Total Modal</p>
                    <p class="text-sm font-bold">Rp {{ number_format($totalModal, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <!-- Tombol Kirim Rekap ke WhatsApp -->
        @php
            $periodeLabel = $tanggal
                ? \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y')
                : \Carbon\Carbon::parse($bulan . '-01')->translatedFormat('F Y');

            $pesanWA = "*REKAP PENJUALAN TOKO PLASTIK*\n"
                . "Periode: " . $periodeLabel . "\n"
                . "Total Transaksi: " . $riwayat->count() . " transaksi\n"
                . "------------------------\n"
                . "Total Omzet: Rp " . number_format($totalOmzet, 0, ',', '.') . "\n"
                . "Total Modal: Rp " . number_format($totalModal, 0, ',', '.') . "\n"
                . "*Keuntungan Bersih: Rp " . number_format($totalUntung, 0, ',', '.') . "*";

            $urlWA = "https://wa.me/?text=" . urlencode($pesanWA);
        @endphp

        <a href="{{ $urlWA }}" target="_blank"
            class="w-full flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold py-3 rounded-2xl shadow-sm active:scale-95 transition">
            <i data-lucide="message-circle" class="w-5 h-5"></i>
            Kirim Rekap ke WhatsApp
        </a>

        <!-- Daftar Transaksi -->
        <div class="space-y-2.5">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-[#1B2A4A]">Daftar Transaksi</h3>
                <span class="text-[11px] text-slate-400">{{ $riwayat->count() }} transaksi</span>
            </div>

            @forelse ($riwayat as $trx)
                <div class="bg-white rounded-2xl p-3.5 border border-slate-100 shadow-sm flex items-center justify-between">
                    <div class="space-y-0.5">
                        <p class="text-sm font-bold text-[#1B2A4A]">
                            {{ $trx->barang->nama_barang }}
                            <span class="text-xs font-medium text-slate-500">
                                ({{ $trx->qty }} {{ $trx->barang->satuan ?? 'pcs' }})
                            </span>
                        </p>
                        <p class="text-[11px] text-slate-400">
                            {{ $trx->nama_pembeli }} • {{ \Carbon\Carbon::parse($trx->tanggal)->translatedFormat('d M Y') }} •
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
                <div class="bg-white rounded-2xl p-6 border border-slate-100 text-center">
                    <p class="text-xs text-slate-400">Tidak ada transaksi pada periode ini.</p>
                </div>
            @endforelse
        </div>

    </div>
@endsection