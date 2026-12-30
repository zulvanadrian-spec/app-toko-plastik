@extends('layouts.app')

@section('content')
    <div class="p-5 space-y-5">

        <!-- Header -->
        <div class="flex items-center gap-3">
            <a href="{{ url('/') }}"
                class="w-9 h-9 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-600 active:scale-95 transition">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <div>
                <h1 class="text-lg font-bold text-[#1B2A4A]">Catat Penjualan</h1>
                <p class="text-xs text-slate-500">Input transaksi baru toko plastik</p>
            </div>
        </div>

        <!-- Form Catat Penjualan -->
        <form action="{{ url('/penjualan') }}" method="POST"
            class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm space-y-4">
            @csrf

            <!-- Nominal Total -->
            <!-- Nominal Total -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Total Harga (Rp) <span
                        class="text-red-500">*</span></label>
                <input type="text" inputmode="numeric" id="total_harga" name="total_harga" required
                    placeholder="Contoh: 50.000"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 text-lg font-bold text-[#1B2A4A] focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <!-- Nama Pembeli -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Pembeli <span
                        class="text-slate-400 font-normal">(opsional)</span></label>
                <input type="text" name="nama_pembeli" placeholder="Umum / Nama Warung"
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
            </div>

            <!-- Metode Bayar -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Metode Bayar</label>
                <div class="grid grid-cols-3 gap-2">
                    <label class="cursor-pointer">
                        <input type="radio" name="metode_bayar" value="tunai" checked class="peer sr-only">
                        <div
                            class="py-2.5 text-center text-xs font-semibold rounded-xl border border-slate-200 text-slate-600 peer-checked:bg-emerald-600 peer-checked:text-white peer-checked:border-emerald-600 transition">
                            Tunai
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="metode_bayar" value="transfer" class="peer sr-only">
                        <div
                            class="py-2.5 text-center text-xs font-semibold rounded-xl border border-slate-200 text-slate-600 peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 transition">
                            Transfer
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="metode_bayar" value="piutang" class="peer sr-only">
                        <div
                            class="py-2.5 text-center text-xs font-semibold rounded-xl border border-slate-200 text-slate-600 peer-checked:bg-amber-500 peer-checked:text-white peer-checked:border-amber-500 transition">
                            Piutang
                        </div>
                    </label>
                </div>
            </div>

            <!-- Tanggal -->
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal</label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
            </div>

            <!-- Tombol Simpan -->
            <button type="submit"
                class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3.5 rounded-xl shadow-sm flex items-center justify-center gap-2 transition active:scale-95">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                <span>Simpan Penjualan</span>
            </button>
        </form>

    </div>
    <script>
        const inputHarga = document.getElementById('total_harga');
        inputHarga.addEventListener('input', function () {
            // Ambil angkanya saja, buang selain angka
            let angka = this.value.replace(/\D/g, '');
            // Format pakai titik ribuan ala Indonesia
            this.value = angka ? parseInt(angka, 10).toLocaleString('id-ID') : '';
        });
    </script>
@endsection