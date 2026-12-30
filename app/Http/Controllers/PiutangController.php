<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Piutang;

class PiutangController extends Controller
{
    public function index()
    {
        $piutangs = Piutang::orderByRaw("FIELD(status, 'belum_lunas', 'lunas')")
            ->latest()
            ->get();

        $totalBelumLunas = Piutang::where('status', 'belum_lunas')->sum('jumlah_hutang')
            - Piutang::where('status', 'belum_lunas')->sum('sudah_dibayar');

        return view('piutang', compact('piutangs', 'totalBelumLunas'));
    }

    public function store(Request $request)
    {
        $jumlahBersih = str_replace('.', '', $request->jumlah_hutang);
        $request->merge(['jumlah_hutang' => $jumlahBersih]);

        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'jumlah_hutang' => 'required|numeric|min:1',
            'jatuh_tempo' => 'nullable|date',
        ]);

        Piutang::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'jumlah_hutang' => $jumlahBersih,
            'sudah_dibayar' => 0,
            'status' => 'belum_lunas',
            'jatuh_tempo' => $request->jatuh_tempo,
        ]);

        return redirect('/piutang')->with('success', 'Piutang berhasil dicatat!');
    }

    public function bayar(Request $request, $id)
    {
        $piutang = Piutang::findOrFail($id);

        $bayarBersih = str_replace('.', '', $request->nominal_bayar);
        $request->merge(['nominal_bayar' => $bayarBersih]);

        $request->validate([
            'nominal_bayar' => 'required|numeric|min:1',
        ]);

        $piutang->sudah_dibayar += $bayarBersih;

        if ($piutang->sudah_dibayar >= $piutang->jumlah_hutang) {
            $piutang->sudah_dibayar = $piutang->jumlah_hutang;
            $piutang->status = 'lunas';
        }

        $piutang->save();

        return redirect('/piutang')->with('success', 'Pembayaran piutang berhasil dicatat!');
    }
}