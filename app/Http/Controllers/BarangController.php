<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::withSum('penjualans as total_terjual', 'qty')
            ->withSum('penjualans as total_untung', 'keuntungan')
            ->latest()
            ->get();

        return view('stok', compact('barangs'));
    }

    public function store(Request $request)
    {
        $hargaBeli = str_replace('.', '', $request->harga_beli);
        $hargaJual = str_replace('.', '', $request->harga_jual);

        $request->merge([
            'harga_beli' => $hargaBeli,
            'harga_jual' => $hargaJual,
        ]);

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|numeric|min:0',
        ]);

        Barang::create([
            'nama_barang' => $request->nama_barang,
            'harga_beli' => $hargaBeli,
            'harga_jual' => $hargaJual,
            'stok' => $request->stok,
            'satuan' => $request->satuan ?? 'pcs',
        ]);

        return redirect('/stok')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function restok(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'tambah_stok' => 'required|numeric|min:1',
        ]);

        $barang->stok += $request->tambah_stok;
        $barang->save();

        return redirect('/stok')->with('success', 'Stok berhasil ditambah!');
    }

    // Update & Destroy
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update([
            'nama_barang' => $request->nama_barang,
            'satuan' => $request->satuan,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'stok' => $request->stok,
        ]);

        return back()->with('success', 'Data barang "' . $barang->nama_barang . '" berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $nama = $barang->nama_barang;
        $barang->delete();

        return back()->with('success', 'Barang "' . $nama . '" berhasil dihapus!');
    }

}