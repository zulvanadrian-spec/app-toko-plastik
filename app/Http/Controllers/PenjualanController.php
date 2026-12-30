<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;

class PenjualanController extends Controller
{
    // Menampilkan halaman form catat penjualan
    public function index()
    {
        return view('penjualan');
    }

    // Menyimpan data penjualan ke database
    public function store(Request $request)
    {
        // Buang semua titik (.) supaya "50.000" jadi "50000"
        $totalHargaBersih = str_replace('.', '', $request->total_harga);

        $request->merge(['total_harga' => $totalHargaBersih]);

        $request->validate([
            'nama_pembeli' => 'nullable|string|max:255',
            'total_harga' => 'required|numeric|min:1',
            'metode_bayar' => 'required|in:tunai,transfer,piutang',
            'tanggal' => 'required|date',
        ]);

        Penjualan::create([
            'nama_pembeli' => $request->nama_pembeli ?: 'Umum',
            'total_harga' => $totalHargaBersih,
            'metode_bayar' => $request->metode_bayar,
            'tanggal' => $request->tanggal,
        ]);

        return redirect('/')->with('success', 'Penjualan berhasil dicatat!');
    }
}