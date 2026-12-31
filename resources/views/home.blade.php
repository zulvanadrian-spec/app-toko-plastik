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

            @if (auth()->user()->role === 'owner')
                <!-- Grafik Penjualan 7 Hari Terakhir -->
                <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm space-y-3">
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

        <!-- Menu Utama -->
        <div class="space-y-3">
            <h3 class="text-sm font-bold text-[#1B2A4A]">Menu Utama</h3>

            <!-- 2 Card Sejajar (Grid 2 Kolom) -->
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
            </div> <!-- <-- Card Riwayat ditaruh DI LUAR sini -->

            <!-- Card Riwayat Lebar Penuh -->
            <a href="{{ url('/riwayat') }}"
                class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex items-center justify-between active:scale-[0.98] transition">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center shrink-0">
                        <i data-lucide="history" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-[#1B2A4A]">Riwayat & Rekap Penjualan</p>
                        <p class="text-[11px] text-slate-500">Filter tanggal, omzet & kirim rekap WA</p>
                    </div>
                </div>
                <i data-lucide="chevron-right" class="w-5 h-5 text-slate-400 shrink-0"></i>
            </a>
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