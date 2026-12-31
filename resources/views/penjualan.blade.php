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
                <h1 class="text-lg font-bold text-[#1B2A4A]">Catat Penjualan</h1>
                <p class="text-xs text-slate-500">Pilih barang, stok & untung otomatis dihitung</p>
            </div>
        </div>

        <form action="{{ url('/penjualan') }}" method="POST"
            class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm space-y-4">
            @csrf

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-xl p-3">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Pilih Barang (Dengan Search Bar) -->
            <div class="relative">
                <label class="text-xs font-semibold text-slate-600 mb-1.5 block">Pilih Barang</label>

                <!-- Hidden input untuk mengirim barang_id ke Controller -->
                <input type="hidden" name="barang_id" id="barang_id" required>

                <!-- Input Search -->
                <div class="relative">
                    <input type="text" id="search_barang" autocomplete="off"
                        placeholder="Ketik nama barang (misal: Minyak)..."
                        class="w-full px-3.5 py-3 pr-10 rounded-xl border border-slate-200 text-base font-medium bg-white focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
                    <button type="button" id="btn_clear_barang"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-sm font-bold hidden">
                        ✕
                    </button>
                </div>

                <!-- Daftar Hasil Pencarian -->
                <div id="list_barang"
                    class="absolute z-20 left-0 right-0 mt-1.5 bg-white border border-slate-200 rounded-xl shadow-lg max-h-56 overflow-y-auto hidden">
                    @foreach ($barangs as $barang)
                        <button type="button"
                            class="item-barang w-full text-left px-4 py-3 hover:bg-blue-50 active:bg-blue-100 border-b border-slate-100 last:border-b-0 flex items-center justify-between transition"
                            data-id="{{ $barang->id }}" data-nama="{{ $barang->nama_barang }} ({{ $barang->satuan ?? 'pcs' }})"
                            data-beli="{{ $barang->harga_beli }}" data-jual="{{ $barang->harga_jual }}"
                            data-stok="{{ $barang->stok }}" data-satuan="{{ $barang->satuan ?? 'pcs' }}">
                            <span class="font-medium text-slate-800 text-sm">
                                {{ $barang->nama_barang }} <span class="text-slate-500">({{ $barang->satuan ?? 'pcs' }})</span>
                            </span>
                            <span class="text-xs font-semibold text-blue-600">
                                Stok: {{ $barang->stok }}
                            </span>
                        </button>
                    @endforeach
                    <div id="barang_kosong" class="px-4 py-3 text-xs text-slate-400 text-center hidden">
                        Barang tidak ditemukan
                    </div>
                </div>

                <!-- Info Barang Terpilih (Besar & Jelas) -->
                <div id="info_barang"
                    class="mt-2.5 bg-blue-50 border border-blue-100 rounded-xl p-3 flex items-center justify-between hidden">
                    <div>
                        <p class="text-[11px] text-blue-600 font-medium">Harga Jual</p>
                        <p id="info_harga" class="text-sm font-bold text-[#1B2A4A]">Rp 0 / pcs</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[11px] text-blue-600 font-medium">Sisa Stok</p>
                        <p id="info_stok" class="text-sm font-bold text-slate-800">0 pcs</p>
                    </div>
                </div>
            </div>

            <!-- Jumlah Beli -->
            <div>
                <label class="text-[11px] text-slate-500 mb-1 block">Jumlah Beli</label>
                <div class="relative">
                    <input type="number" name="qty" id="qty" value="1" min="1" required
                        class="w-full px-3.5 py-2.5 pr-16 rounded-xl border border-slate-200 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
                    <span id="txt_satuan"
                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">
                        -
                    </span>
                </div>
            </div>

            <!-- Ringkasan Otomatis -->
            <div id="ringkasan" class="bg-slate-50 border border-slate-200 rounded-xl p-3 space-y-1.5 text-xs hidden">
                <div class="flex justify-between">
                    <span class="text-slate-500">Total Bayar Pembeli</span>
                    <span id="txt_total" class="font-bold text-[#1B2A4A]">Rp 0</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Modal Barang</span>
                    <span id="txt_modal" class="text-slate-600">Rp 0</span>
                </div>
                <div class="flex justify-between border-t border-slate-200 pt-1.5">
                    <span class="font-semibold text-emerald-700">Keuntungan Bersih</span>
                    <span id="txt_untung" class="font-bold text-emerald-700">Rp 0</span>
                </div>
            </div>

            <!-- Nama Pembeli -->
            <div>
                <label class="text-[11px] text-slate-500 mb-1 block">Nama Pembeli (Opsional)</label>
                <input type="text" name="nama_pembeli" placeholder="Umum"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
            </div>

            <!-- Metode Bayar -->
            <div>
                <label class="text-[11px] text-slate-500 mb-1 block">Metode Bayar</label>
                <select name="metode_bayar" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
                    <option value="tunai">Tunai</option>
                    <option value="transfer">Transfer</option>
                </select>
            </div>

            <!-- Tanggal -->
            <div>
                <label class="text-[11px] text-slate-500 mb-1 block">Tanggal</label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
            </div>

            <button type="submit"
                class="w-full bg-[#1B2A4A] hover:bg-slate-800 text-white font-semibold py-2.5 rounded-xl text-sm transition active:scale-95">
                Simpan Penjualan
            </button>
        </form>

    </div>

    <script>
        const inputHiddenId = document.getElementById('barang_id');
        const searchInput = document.getElementById('search_barang');
        const btnClear = document.getElementById('btn_clear_barang');
        const listBarang = document.getElementById('list_barang');
        const itemBarangs = document.querySelectorAll('.item-barang');
        const barangKosong = document.getElementById('barang_kosong');

        const inputQty = document.getElementById('qty');
        const ringkasan = document.getElementById('ringkasan');
        const infoBarang = document.getElementById('info_barang');
        const infoHarga = document.getElementById('info_harga');
        const infoStok = document.getElementById('info_stok');
        const txtSatuan = document.getElementById('txt_satuan');
        const txtTotal = document.getElementById('txt_total');
        const txtModal = document.getElementById('txt_modal');
        const txtUntung = document.getElementById('txt_untung');

        let selectedBarang = null;

        function updateRingkasan() {
            if (!selectedBarang) {
                ringkasan.classList.add('hidden');
                infoBarang.classList.add('hidden');
                txtSatuan.textContent = '-';
                return;
            }

            const { beli, jual, stok, satuan } = selectedBarang;
            const qty = parseInt(inputQty.value) || 0;

            infoHarga.textContent = 'Rp ' + jual.toLocaleString('id-ID') + ' / ' + satuan;
            infoStok.textContent = stok + ' ' + satuan;
            infoBarang.classList.remove('hidden');

            txtSatuan.textContent = satuan;

            const total = jual * qty;
            const modal = beli * qty;
            const untung = total - modal;

            txtTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
            txtModal.textContent = 'Rp ' + modal.toLocaleString('id-ID');
            txtUntung.textContent = 'Rp ' + untung.toLocaleString('id-ID');
            ringkasan.classList.remove('hidden');
        }

        // Tampilkan list saat kotak search diklik / difokuskan
        searchInput.addEventListener('focus', () => {
            listBarang.classList.remove('hidden');
            filterBarang();
        });

        // Filter barang saat mengetik
        function filterBarang() {
            const keyword = searchInput.value.toLowerCase();
            let adaHasil = false;

            btnClear.classList.toggle('hidden', searchInput.value.length === 0);

            itemBarangs.forEach(item => {
                const nama = item.dataset.nama.toLowerCase();
                if (nama.includes(keyword)) {
                    item.classList.remove('hidden');
                    adaHasil = true;
                } else {
                    item.classList.add('hidden');
                }
            });

            barangKosong.classList.toggle('hidden', adaHasil);
        }

        searchInput.addEventListener('input', () => {
            listBarang.classList.remove('hidden');
            // Reset pilihan jika user mengetik ulang
            inputHiddenId.value = '';
            selectedBarang = null;
            updateRingkasan();
            filterBarang();
        });

        // Saat salah satu barang diklik
        itemBarangs.forEach(item => {
            item.addEventListener('click', () => {
                selectedBarang = {
                    id: item.dataset.id,
                    nama: item.dataset.nama,
                    beli: parseInt(item.dataset.beli) || 0,
                    jual: parseInt(item.dataset.jual) || 0,
                    stok: parseInt(item.dataset.stok) || 0,
                    satuan: item.dataset.satuan || 'pcs',
                };

                inputHiddenId.value = selectedBarang.id;
                searchInput.value = selectedBarang.nama;
                btnClear.classList.remove('hidden');
                listBarang.classList.add('hidden');
                updateRingkasan();
            });
        });

        // Tombol X untuk hapus pilihan
        btnClear.addEventListener('click', () => {
            searchInput.value = '';
            inputHiddenId.value = '';
            selectedBarang = null;
            btnClear.classList.add('hidden');
            updateRingkasan();
            filterBarang();
            searchInput.focus();
        });

        // Tutup dropdown jika klik di luar
        document.addEventListener('click', (e) => {
            if (!searchInput.contains(e.target) && !listBarang.contains(e.target) && e.target !== btnClear) {
                listBarang.classList.add('hidden');
            }
        });

        inputQty.addEventListener('input', updateRingkasan);
    </script>
@endsection