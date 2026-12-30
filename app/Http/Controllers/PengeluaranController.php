<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengeluaran;

class PengeluaranController extends Controller
{
    public function index()
    {
        return view('pengeluaran');
    }

    public function store(Request $request)
    {
        $nominalBersih = str_replace('.', '', $request->nominal);
        $request->merge(['nominal' => $nominalBersih]);

        $request->validate([
            'keterangan' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
        ]);

        Pengeluaran::create([
            'keterangan' => $request->keterangan,
            'nominal' => $nominalBersih,
            'tanggal' => $request->tanggal,
        ]);

        return redirect('/')->with('success', 'Pengeluaran berhasil dicatat!');
    }
}