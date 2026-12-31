<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Barang;

class PenjualanController extends Controller
{
    public function index()
    {
        $barangs = Barang::where('stok', '>', 0)->orderBy('nama_barang')->get();
        return view('penjualan', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'qty' => 'required|integer|min:1',
            'nama_pembeli' => 'nullable|string|max:255',
            'metode_bayar' => 'required|in:tunai,transfer',
            'tanggal' => 'required|date',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ($request->qty > $barang->stok) {
            return back()->withErrors(['qty' => 'Stok tidak cukup! Sisa stok: ' . $barang->stok])->withInput();
        }

        $totalHarga = $barang->harga_jual * $request->qty;
        $totalModal = $barang->harga_beli * $request->qty;
        $keuntungan = $totalHarga - $totalModal;

        Penjualan::create([
            'barang_id' => $barang->id,
            'qty' => $request->qty,
            'nama_pembeli' => $request->nama_pembeli ?: 'Umum',
            'total_harga' => $totalHarga,
            'total_modal' => $totalModal,
            'keuntungan' => $keuntungan,
            'metode_bayar' => $request->metode_bayar,
            'tanggal' => $request->tanggal,
        ]);

        // Kurangi stok otomatis
        $barang->decrement('stok', $request->qty);

        return redirect('/stok')->with('success', $barang->nama_barang . ' terjual ' . 
        $request->qty . ' ' . 
        ($barang->satuan ?? 'pcs') . '! Sisa stok: ' . 
        $barang->stok . ' (Untung: Rp ' . number_format($keuntungan, 0, ',', '.') . ')');
    }

    // Riwayat
    public function riwayat(Request $request)
{
    $tanggal = $request->input('tanggal');
    $bulan = $request->input('bulan', date('Y-m'));

    $query = Penjualan::with('barang')->whereNotNull('barang_id');

    if ($tanggal) {
        $query->whereDate('tanggal', $tanggal);
    } elseif ($bulan) {
        $tahunBulan = explode('-', $bulan);
        if (count($tahunBulan) === 2) {
            $query->whereYear('tanggal', $tahunBulan[0])
                  ->whereMonth('tanggal', $tahunBulan[1]);
        }
    }

    $riwayat = $query->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();
    $totalOmzet = $riwayat->sum('total_harga');
    $totalModal = $riwayat->sum('total_modal');
    $totalUntung = $riwayat->sum('keuntungan');

    return view('riwayat', compact(
        'riwayat',
        'totalOmzet',
        'totalModal',
        'totalUntung',
        'tanggal',
        'bulan'
    ));
}
}