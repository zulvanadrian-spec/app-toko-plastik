<?php

use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\BarangController;
use Illuminate\Support\Facades\Route;
use App\Models\Penjualan;
use App\Models\Barang;
use Carbon\Carbon;

Route::get('/', function () {
    $hariIni = Carbon::today();
    $bulanIni = Carbon::now()->month;
    $tahunIni = Carbon::now()->year;

    $penjualanHariIni = Penjualan::whereDate('tanggal', $hariIni)->sum('total_harga');
    $untungHariIni = Penjualan::whereDate('tanggal', $hariIni)->sum('keuntungan');
    $untungBulanIni = Penjualan::whereMonth('tanggal', $bulanIni)
        ->whereYear('tanggal', $tahunIni)
        ->sum('keuntungan');
    $stokMenipis = Barang::where('stok', '<=', 5)->count();
    $transaksiTerbaru = Penjualan::with('barang')
        ->whereNotNull('barang_id')
        ->latest()
        ->take(5)
        ->get();

    return view('home', compact(
        'penjualanHariIni',
        'untungHariIni',
        'untungBulanIni',
        'stokMenipis',
        'transaksiTerbaru'
    ));
});

// Penjualan
Route::get('/penjualan', [PenjualanController::class, 'index']);
Route::post('/penjualan', [PenjualanController::class, 'store']);

// Stok barang
Route::get('/stok', [BarangController::class, 'index']);
Route::post('/stok', [BarangController::class, 'store']);
Route::post('/stok/{id}/restok', [BarangController::class, 'restok']);

// Riwayat
Route::get('/riwayat', [PenjualanController::class, 'riwayat']);

// Edit Stok
Route::put('/stok/{id}', [BarangController::class, 'update']);
Route::delete('/stok/{id}', [BarangController::class, 'destroy']);