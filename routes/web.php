<?php

use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\AuthController;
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

    // Data Grafik 7 Hari Terakhir
    $labels7Hari = [];
    $omzet7Hari = [];
    $untung7Hari = [];

    for ($i = 6; $i >= 0; $i--) {
        $tgl = Carbon::today()->subDays($i);
        $labels7Hari[] = $tgl->locale('id')->translatedFormat('D');

        $trxHari = Penjualan::whereDate('tanggal', $tgl->toDateString());
        $omzet7Hari[] = (int) (clone $trxHari)->sum('total_harga');
        $untung7Hari[] = (int) (clone $trxHari)->sum('keuntungan');
    }

    return view('home', compact(
        'untungHariIni',
        'penjualanHariIni',
        'untungBulanIni',
        'stokMenipis',
        'transaksiTerbaru',
        'labels7Hari',
        'omzet7Hari',
        'untung7Hari'
    ));
});

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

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
});