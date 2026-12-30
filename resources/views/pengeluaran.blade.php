@extends('layouts.app')

@section('content')
<div class="p-5 space-y-5">

    <!-- Header -->
    <div class="flex items-center gap-3">
        <a href="{{ url('/') }}" class="w-9 h-9 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-600 active:scale-95 transition">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h1 class="text-lg font-bold text-[#1B2A4A]">Catat Pengeluaran</h1>
            <p class="text-xs text-slate-500">Biaya operasional, kulakan, listrik, dll</p>
        </div>
    </div>

    <!-- Form Catat Pengeluaran -->
    <form action="{{ url('/pengeluaran') }}" method="POST" class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm space-y-4">
        @csrf

        <!-- Nominal -->
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nominal (Rp) <span class="text-red-500">*</span></label>
            <input type="text" inputmode="numeric" id="nominal" name="nominal" required placeholder="Contoh: 150.000"
                class="w-full px-4 py-3 rounded-xl border border-slate-200 text-lg font-bold text-red-600 focus:outline-none focus:ring-2 focus:ring-red-500">
        </div>

        <!-- Keterangan -->
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Keterangan <span class="text-red-500">*</span></label>
            <input type="text" name="keterangan" required placeholder="Contoh: Bayar listrik / Kulakan kresek"
                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
        </div>

        <!-- Tanggal -->
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal</label>
            <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required
                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
        </div>

        <!-- Tombol Simpan -->
        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3.5 rounded-xl shadow-sm flex items-center justify-center gap-2 transition active:scale-95">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            <span>Simpan Pengeluaran</span>
        </button>
    </form>

</div>

<script>
    const inputNominal = document.getElementById('nominal');
    inputNominal.addEventListener('input', function () {
        let angka = this.value.replace(/\D/g, '');
        this.value = angka ? parseInt(angka, 10).toLocaleString('id-ID') : '';
    });
</script>
@endsection