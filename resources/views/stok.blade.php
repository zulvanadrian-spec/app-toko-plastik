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
                <h1 class="text-lg font-bold text-[#1B2A4A]">Stok & Restok Barang</h1>
                <p class="text-xs text-slate-500">Atur harga beli, harga jual & pantau untung</p>
            </div>
        </div>

        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium rounded-xl p-3">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Tambah Barang Baru -->
        <form action="{{ url('/stok') }}" method="POST"
            class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm space-y-3">
            @csrf
            <h3 class="text-sm font-bold text-[#1B2A4A]">+ Tambah Barang Baru</h3>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-xl p-3">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <input type="text" name="nama_barang" required placeholder="Nama barang (misal: Kresek Hitam 28)"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">

            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="text-[11px] text-slate-500 mb-1 block">Harga Beli / Modal</label>
                    <input type="text" inputmode="numeric" id="harga_beli" name="harga_beli" required placeholder="Rp"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
                </div>
                <div>
                    <label class="text-[11px] text-slate-500 mb-1 block">Harga Jual</label>
                    <input type="text" inputmode="numeric" id="harga_jual" name="harga_jual" required placeholder="Rp"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
                </div>
            </div>

            <!-- Info Otomatis Untung per pcs -->
            <div id="info_untung"
                class="bg-emerald-50 border border-emerald-200 rounded-xl p-2.5 flex items-center justify-between text-xs hidden">
                <span class="text-emerald-700">Estimasi Untung / pcs</span>
                <span id="nilai_untung" class="font-bold text-emerald-700">Rp 0</span>
            </div>

            <div>
                <label class="text-[11px] text-slate-500 mb-1 block">Stok Awal</label>
                <input type="number" name="stok" required placeholder="Misal: 50" min="0"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
            </div>

            <div>
                <label class="text-[11px] text-slate-500 mb-1 block">Satuan</label>
                <select name="satuan" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
                    <option value="pcs">pcs</option>
                    <option value="pack">pack</option>
                    <option value="bal">bal</option>
                    <option value="kg">kg</option>
                    <option value="liter">liter</option>
                    <option value="dus">dus</option>
                </select>
            </div>

            <button type="submit"
                class="w-full bg-[#1B2A4A] hover:bg-slate-800 text-white font-semibold py-2.5 rounded-xl text-sm transition active:scale-95">
                Simpan Barang
            </button>
        </form>

        <!-- Daftar Barang -->
        <div class="space-y-3">
            <h3 class="text-sm font-bold text-[#1B2A4A]">Daftar Barang</h3>

            @forelse ($barangs as $item)
                @php
                    $untungPerPcs = $item->harga_jual - $item->harga_beli;
                @endphp
                <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm space-y-3">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="font-bold text-slate-800 text-sm">{{ $item->nama_barang }}</p>
                            <p class="text-[11px] text-emerald-600 font-semibold mt-0.5">
                                Untung: Rp {{ number_format($untungPerPcs, 0, ',', '.') }} / pcs
                            </p>
                        </div>
                        <span
                            class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $item->stok <= 5 ? 'bg-red-100 text-red-700' : 'bg-slate-100 text-slate-700' }}">
                            Stok: {{ $item->stok }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between text-xs border-t border-slate-100 pt-2">
                        <span class="text-slate-500">Modal: <b>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</b></span>
                        <span class="text-[#1B2A4A]">Jual: <b>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</b></span>
                    </div>

                    @if (($item->total_terjual ?? 0) > 0)
                        <div
                            class="bg-blue-50 border border-blue-100 rounded-xl px-3 py-2 flex items-center justify-between text-[11px]">
                            <span class="text-blue-700 font-medium">
                                Terjual: <b>{{ $item->total_terjual }} {{ $item->satuan ?? 'pcs' }}</b>
                            </span>
                            <span class="text-emerald-700 font-semibold">
                                Untung: Rp {{ number_format($item->total_untung ?? 0, 0, ',', '.') }}
                            </span>
                        </div>
                    @else
                        <div class="bg-slate-50 border border-slate-100 rounded-xl px-3 py-2 text-[11px] text-slate-400">
                            Belum ada penjualan
                        </div>
                    @endif

                    <!-- Form Tambah Stok Cepat (Restok) -->
                    <form action="{{ url('/stok/' . $item->id . '/restok') }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="number" name="tambah_stok" required min="1" placeholder="Jumlah restok..."
                            class="flex-1 px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <button type="submit"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition active:scale-95">
                            + Restok
                        </button>
                    </form>

                    <div class="flex items-center gap-2 pt-2 border-t border-slate-100 mt-2">
                        <button type="button"
                            onclick="bukaModalEdit({{ $item->id }}, '{{ addslashes($item->nama_barang) }}', '{{ addslashes($item->satuan) }}', {{ $item->harga_beli }}, {{ $item->harga_jual }}, {{ $item->stok }})"
                            class="flex-1 flex items-center justify-center gap-1.5 py-2 rounded-xl bg-blue-50 text-blue-700 text-xs font-semibold active:scale-95 transition">
                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                            Edit
                        </button>

                        <form action="{{ url('/stok/' . $item->id) }}" method="POST"
                            onsubmit="return confirm('Yakin mau hapus barang {{ addslashes($item->nama_barang) }}?')"
                            class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full flex items-center justify-center gap-1.5 py-2 rounded-xl bg-rose-50 text-rose-600 text-xs font-semibold active:scale-95 transition">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                Hapus
                            </button>
                        </form>
                    </div>

                </div>
            @empty
                <div class="bg-white rounded-2xl p-6 text-center border border-slate-100 text-slate-400 text-sm">
                    Belum ada barang yang dicatat 📦
                </div>
            @endforelse
        </div>

    </div>

    <script>
        const inputBeli = document.getElementById('harga_beli');
        const inputJual = document.getElementById('harga_jual');
        const infoUntung = document.getElementById('info_untung');
        const nilaiUntung = document.getElementById('nilai_untung');

        function formatRupiah(el) {
            let angka = el.value.replace(/\D/g, '');
            el.value = angka ? parseInt(angka, 10).toLocaleString('id-ID') : '';
        }

        function hitungUntung() {
            let beli = parseInt(inputBeli.value.replace(/\D/g, '')) || 0;
            let jual = parseInt(inputJual.value.replace(/\D/g, '')) || 0;

            if (beli > 0 || jual > 0) {
                let untung = jual - beli;
                infoUntung.classList.remove('hidden');
                nilaiUntung.textContent = (untung < 0 ? '-Rp ' : 'Rp ') + Math.abs(untung).toLocaleString('id-ID');
                nilaiUntung.className = untung < 0 ? 'font-bold text-red-600' : 'font-bold text-emerald-700';
            } else {
                infoUntung.classList.add('hidden');
            }
        }

        inputBeli.addEventListener('input', () => { formatRupiah(inputBeli); hitungUntung(); });
        inputJual.addEventListener('input', () => { formatRupiah(inputJual); hitungUntung(); });
    </script>

    <!-- Modal Edit Barang -->
    <!-- Modal Edit Barang -->
    <div id="modalEdit" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="bg-white w-full max-w-sm rounded-2xl p-5 space-y-4 shadow-xl">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-[#1B2A4A]">Edit Barang</h3>
                <button type="button" onclick="tutupModalEdit()" class="text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form id="formEdit" method="POST" class="space-y-3">
                @csrf
                @method('PUT')

                <div>
                    <label class="text-xs font-semibold text-slate-600 mb-1 block">Nama Barang</label>
                    <input type="text" id="edit_nama" name="nama_barang" required
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-semibold text-slate-600 mb-1 block">Satuan</label>
                        <select id="edit_satuan" name="satuan" required
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
                            <option value="pcs">pcs</option>
                            <option value="pack">pack</option>
                            <option value="bal">bal</option>
                            <option value="dus">dus</option>
                            <option value="kg">kg</option>
                            <option value="ikat">ikat</option>
                            <option value="roll">roll</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-600 mb-1 block">Sisa Stok</label>
                        <input type="number" id="edit_stok" name="stok" required min="0"
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-semibold text-slate-600 mb-1 block">Harga Beli (Modal)</label>
                        <input type="text" inputmode="numeric" id="edit_harga_beli_display" required
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
                        <input type="hidden" id="edit_harga_beli" name="harga_beli">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-600 mb-1 block">Harga Jual</label>
                        <input type="text" inputmode="numeric" id="edit_harga_jual_display" required
                            class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
                        <input type="hidden" id="edit_harga_jual" name="harga_jual">
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-[#1B2A4A] text-white text-sm font-bold py-2.5 rounded-xl active:scale-95 transition">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <script>
        function formatRibuan(angka) {
            const numberString = angka.toString().replace(/\D/g, '');
            if (!numberString) return '';
            return parseInt(numberString, 10).toLocaleString('id-ID');
        }

        function setupInputRupiah(displayId, hiddenId) {
            const displayEl = document.getElementById(displayId);
            const hiddenEl = document.getElementById(hiddenId);

            displayEl.addEventListener('input', function () {
                const raw = this.value.replace(/\D/g, '');
                hiddenEl.value = raw;
                this.value = raw ? parseInt(raw, 10).toLocaleString('id-ID') : '';
            });
        }

        setupInputRupiah('edit_harga_beli_display', 'edit_harga_beli');
        setupInputRupiah('edit_harga_jual_display', 'edit_harga_jual');

        function bukaModalEdit(id, nama, satuan, hargaBeli, hargaJual, stok) {
            document.getElementById('formEdit').action = '/stok/' + id;
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_satuan').value = satuan;
            document.getElementById('edit_stok').value = stok;

            // Format otomatis saat modal dibuka
            document.getElementById('edit_harga_beli').value = hargaBeli;
            document.getElementById('edit_harga_beli_display').value = formatRibuan(hargaBeli);

            document.getElementById('edit_harga_jual').value = hargaJual;
            document.getElementById('edit_harga_jual_display').value = formatRibuan(hargaJual);

            const modal = document.getElementById('modalEdit');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModalEdit() {
            const modal = document.getElementById('modalEdit');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>

@endsection