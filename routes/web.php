<?php

use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\PiutangController;
use Illuminate\Support\Facades\Route;
use App\Models\Penjualan;
use App\Models\Pengeluaran;
use App\Models\Piutang;

Route::get('/', function () {
    $hariIni = date('Y-m-d');

    $omzetHariIni = Penjualan::whereDate('tanggal', $hariIni)->sum('total_harga');
    $pengeluaranHariIni = Pengeluaran::whereDate('tanggal', $hariIni)->sum('nominal');
    $totalPiutang = Piutang::where('status', 'belum_lunas')->sum('jumlah_hutang')
                    - Piutang::where('status', 'belum_lunas')->sum('sudah_dibayar');
    $transaksiTerbaru = Penjualan::latest()->take(5)->get();

    return view('home', compact('omzetHariIni', 'pengeluaranHariIni', 'totalPiutang', 'transaksiTerbaru'));
});

Route::get('/penjualan', [PenjualanController::class, 'index']);
Route::post('/penjualan', [PenjualanController::class, 'store']);

Route::get('/pengeluaran', [PengeluaranController::class, 'index']);
Route::post('/pengeluaran', [PengeluaranController::class, 'store']);

Route::get('/piutang', [PiutangController::class, 'index']);
Route::post('/piutang', [PiutangController::class, 'store']);
Route::post('/piutang/{id}/bayar', [PiutangController::class, 'bayar']);