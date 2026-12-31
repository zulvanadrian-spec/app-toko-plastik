@extends('layouts.app')

@section('content')
        <div class="p-4 md:p-0 space-y-5">
            <!-- Header -->
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl md:text-2xl font-bold text-[#1B2A4A]">Toko Plastik</h2>
                    <p class="text-xs md:text-sm text-slate-500">{{
                        \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-[#1B2A4A] text-white flex items-center justify-center md:hidden">
                    <i data-lucide="store" class="w-5 h-5"></i>
                </div>
            </div>

            <!-- Baris 1: Ringkasan & Grafik (Sejajar di Desktop) -->
            <div class="grid grid-cols-1 {{ auth()->user()->role === 'owner' ? 'lg:grid-cols-2' : '' }} gap-4">
                <!-- Kartu Ringkasan Untung & Penjualan Hari Ini -->
                <div class="bg-[#1B2A4A] text-white rounded-2xl p-5 shadow-md flex flex-col justify-between">
                    <div>
                        <p class="text-xs text-slate-300">Keuntungan Bersih Hari Ini</p>
                        <p class="text-3xl font-bold text-emerald-400 mt-1">
                            Rp {{ number_format($untungHariIni, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mt-6 pt-4 border-t border-white/10">
                        <div>
                            <p class="text-[11px] text-slate-300">Penjualan Hari Ini</p>
                            <p class="text-sm md:text-base font-bold">Rp {{ number_format($penjualanHariIni, 0, ',', '.')
                                }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-300">Untung Bulan Ini</p>
                            <p class="text-sm md:text-base font-bold text-emerald-400">Rp {{ number_format(
        $untungBulanIni,
        0,
        ',',
        '.'
    ) }}</p>
                        </div>
                    </div>
                </div>

                @if (auth()->user()->role === 'owner')
                    <!-- Grafik Penjualan 7 Hari Terakhir -->
                    <div class="bg-white rounded-2xl p-4 md:p-5 border border-slate-100 shadow-sm space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-bold text-[#1B2A4A]">Tren 7 Hari Terakhir</h3>
                                <p class="text-[11px] text-slate-400">Perbandingan omzet & untung bersih</p>
                            </div>
                            <div class="w-8 h-8 rounded-lg bg-slate-100 text-[#1B2A4A] flex items-center justify-center">
                                <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                            </div>
                        </div>
                        <div class="h-44 w-full">
                            <canvas id="grafik7Hari"></canvas>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Baris 2: Menu Utama (Kiri) & Transaksi Terbaru (Kanan) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                <!-- Menu Utama (1 kolom di desktop) -->
                <div class="space-y-3 lg:col-span-1">
                    <h3 class="text-sm font-bold text-[#1B2A4A]">Menu Utama</h3>

                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ url('/penjualan') }}"
                            class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex flex-col items-start gap-3 hover:border-emerald-200 active:scale-95 transition">
                            <div
                                class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="font-bold text-sm text-[#1B2A4A]">Catat Penjualan</p>
                                <p class="text-[11px] text-slate-500">Barang terjual & untung</p>
                            </div>
                        </a>

                        <a href="{{ url('/stok') }}"
                            class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex flex-col items-start gap-3 hover:border-blue-200 active:scale-95 transition">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center">
                                <i data-lucide="package" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="font-bold text-sm text-[#1B2A4A]">Stok & Restok</p>
                                <p class="text-[11px] text-slate-500">Atur harga & sisa stok</p>
                            </div>
                        </a>
                    </div>

                    <a href="{{ url('/riwayat') }}"
                        class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex items-center justify-between hover:border-purple-200 active:scale-[0.98] transition">
                        <div class="flex items-center gap-3.5">
                            <div
                                class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center shrink-0">
                                <i data-lucide="history" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="font-bold text-sm text-[#1B2A4A]">Riwayat & Rekap Penjualan</p>
                                <p class="text-[11px] text-slate-500">Filter tanggal, omzet & kirim rekap WA</p>
                            </div>
                        </div>
                        <i data-lucide="chevron-right" class="w-5 h-5 text-slate-400 shrink-0"></i>
                    </a>

                    @if (auth()->user()->role === 'owner')
                        <a href="{{ url('/akun') }}"
                            class="md:hidden bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex items-center justify-between hover:border-amber-200 active:scale-[0.98] transition">
                            <div class="flex items-center gap-3.5">
                                <div
                                    class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                                    <i data-lucide="users" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-sm text-[#1B2A4A]">Kelola Akun</p>
                                    <p class="text-[11px] text-slate-500">Tambah, edit & reset sandi karyawan</p>
                                </div>
                            </div>
                            <i data-lucide="chevron-right" class="w-5 h-5 text-slate-400 shrink-0"></i>
                        </a>
                    @endif

                </div>
                <i data-lucide="chevron-right" class="w-5 h-5 text-slate-400 shrink-0"></i>
                </a>
            </div>

            <!-- Transaksi Terbaru (2 kolom di desktop biar lega) -->
            <div class="space-y-3 lg:col-span-2">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-bold text-[#1B2A4A]">Transaksi Terbaru</h3>
                    <a href="{{ url('/riwayat') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat
                        Semua →</a>
                </div>

                <div class="space-y-2.5">
                    @forelse ($transaksiTerbaru as $trx)
                                        <div
                                            class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex items-center justify-between">
                                            <div>
                                                <p class="font-bold text-sm text-[#1B2A4A]">
                                                    {{ $trx->barang->nama_barang ?? '-' }}
                                                    <span class="text-slate-400 font-normal">({{ $trx->qty }} pcs)</span>
                                                </p>
                                                <p class="text-[11px] text-slate-500 mt-0.5">
                                                    {{ $trx->nama_pelanggan ?? 'Umum' }} • {{
                                                    \Carbon\Carbon::parse($trx->tanggal)->translatedFormat('d M Y') }} • {{
                                                    ucfirst($trx->metode_pembayaran ?? 'Tunai') }}
                                                </p>
                                            </div>
                                            <div class="text-right">
                                                <p class="font-bold text-sm text-[#1B2A4A]">Rp {{ number_format(
                            $trx->total_harga,
                            0,
                            ',',
                            '.'
                        ) }}</p>
                                                <p class="text-[11px] font-semibold text-emerald-600">+Rp {{
                                                    number_format($trx->keuntungan, 0, ',', '.') }}</p>
                                            </div>
                                        </div>
                    @empty
                        <div class="bg-white rounded-2xl p-6 text-center text-sm text-slate-400 border border-slate-100">
                            Belum ada transaksi hari ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        </div>

        @if (auth()->user()->role === 'owner')
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                const ctx = document.getElementById('grafik7Hari');
                if (ctx) {
                    new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: @json($labels7Hari),
                            datasets: [
                                {
                                    label: 'Omzet',
                                    data: @json($omzet7Hari),
                                    backgroundColor: '#1B2A4A',
                                    borderRadius: 6,
                                    barPercentage: 0.7,
                                },
                                {
                                    label: 'Untung',
                                    data: @json($untung7Hari),
                                    backgroundColor: '#10B981',
                                    borderRadius: 6,
                                    barPercentage: 0.7,
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        boxWidth: 10,
                                        font: { size: 11 }
                                    }
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function (context) {
                                            return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                                        }
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        font: { size: 10 },
                                        callback: function (value) {
                                            if (value >= 1000000) return (value / 1000000) + 'jt';
                                            if (value >= 1000) return (value / 1000) + 'rb';
                                            return value;
                                        }
                                    },
                                    grid: { color: '#F1F5F9' }
                                },
                                x: {
                                    ticks: { font: { size: 10 } },
                                    grid: { display: false }
                                }
                            }
                        }
                    });
                }
            </script>
        @endif
@endsection