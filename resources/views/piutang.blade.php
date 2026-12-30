@extends('layouts.app')

@section('content')
    <div class="p-5 space-y-5 pb-24">

        <!-- Header -->
        <div class="flex items-center gap-3">
            <a href="{{ url('/') }}"
                class="w-9 h-9 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-600 active:scale-95 transition">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <div>
                <h1 class="text-lg font-bold text-[#1B2A4A]">Piutang / Kasbon</h1>
                <p class="text-xs text-slate-500">Daftar tagihan & cicilan pelanggan</p>
            </div>
        </div>

        <!-- Total Belum Lunas -->
        <div class="bg-[#1B2A4A] rounded-2xl p-5 text-white shadow-sm">
            <p class="text-xs text-slate-300">Total Piutang Belum Lunas</p>
            <h2 class="text-2xl font-bold mt-1 text-amber-400">
                Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}
            </h2>
        </div>

        <!-- Form Tambah Piutang Baru -->
        <form action="{{ url('/piutang') }}" method="POST"
            class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm space-y-3">
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-xl p-3">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @csrf
            <h3 class="text-sm font-bold text-[#1B2A4A]">+ Catat Kasbon Baru</h3>

            <input type="text" name="nama_pelanggan" required placeholder="Nama pelanggan (misal: Warung Bu Ani)"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500">

            <div class="grid grid-cols-2 gap-2">
                <input type="text" inputmode="numeric" id="jumlah_hutang" name="jumlah_hutang" required
                    placeholder="Nominal (Rp)"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-amber-500">
                <input type="date" name="jatuh_tempo"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-600 focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <button type="submit"
                class="w-full bg-amber-500 hover:bg-amber-600 text-white font-semibold py-2.5 rounded-xl text-sm transition active:scale-95">
                Simpan Piutang
            </button>
        </form>

        <!-- Daftar Piutang -->
        <div class="space-y-3">
            <h3 class="text-sm font-bold text-[#1B2A4A]">Daftar Piutang</h3>

            @forelse ($piutangs as $item)
                @php
                    $sisa = $item->jumlah_hutang - $item->sudah_dibayar;
                @endphp
                <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm space-y-3">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="font-bold text-slate-800 text-sm">{{ $item->nama_pelanggan }}</p>
                            @if($item->keterangan)
                                <p class="text-xs text-slate-500">{{ $item->keterangan }}</p>
                            @endif
                            @if($item->jatuh_tempo)
                                <p class="text-[11px] text-slate-400 mt-0.5">Jatuh tempo: {{ $item->jatuh_tempo }}</p>
                            @endif
                        </div>
                        <span
                            class="text-[10px] font-bold px-2.5 py-1 rounded-full {{ $item->status == 'lunas' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $item->status == 'lunas' ? 'LUNAS' : 'BELUM LUNAS' }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between text-xs border-t border-slate-100 pt-2">
                        <span class="text-slate-500">Total: <b>Rp
                                {{ number_format($item->jumlah_hutang, 0, ',', '.') }}</b></span>
                        <span class="text-emerald-600">Dibayar: <b>Rp
                                {{ number_format($item->sudah_dibayar, 0, ',', '.') }}</b></span>
                        <span class="text-red-600">Sisa: <b>Rp {{ number_format($sisa, 0, ',', '.') }}</b></span>
                    </div>

                    @if($item->status == 'belum_lunas')
                        <form action="{{ url('/piutang/' . $item->id . '/bayar') }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="text" inputmode="numeric" name="nominal_bayar" required placeholder="Cicil / lunasi (Rp)"
                                class="input-rupiah flex-1 px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <button type="submit"
                                class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition active:scale-95">
                                Bayar
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-2xl p-6 text-center border border-slate-100 text-slate-400 text-sm">
                    Belum ada catatan piutang 🎉
                </div>
            @endforelse
        </div>

    </div>

    <script>
        function formatRupiah(el) {
            el.addEventListener('input', function () {
                let angka = this.value.replace(/\D/g, '');
                this.value = angka ? parseInt(angka, 10).toLocaleString('id-ID') : '';
            });
        }

        formatRupiah(document.getElementById('jumlah_hutang'));
        document.querySelectorAll('.input-rupiah').forEach(formatRupiah);
    </script>
@endsection