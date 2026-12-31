<?php

use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Models\Penjualan;
use App\Models\Barang;
use Carbon\Carbon;

// Route khusus tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Route wajib login (owner & karyawan)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman Utama / Beranda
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

    // Penjualan
    Route::get('/penjualan', [PenjualanController::class, 'index']);
    Route::post('/penjualan', [PenjualanController::class, 'store']);

    // Stok barang
    Route::get('/stok', [BarangController::class, 'index']);
    Route::post('/stok', [BarangController::class, 'store']);
    Route::post('/stok/{id}/restok', [BarangController::class, 'restok']);
    Route::put('/stok/{id}', [BarangController::class, 'update']);
    Route::delete('/stok/{id}', [BarangController::class, 'destroy']);

    // Riwayat
    Route::get('/riwayat', [PenjualanController::class, 'riwayat']);

    // Kelola Akun (Khusus Owner)
    Route::get('/akun', [UserController::class, 'index'])->name('akun.index');
    Route::post('/akun', [UserController::class, 'store'])->name('akun.store');
    Route::put('/akun/{id}', [UserController::class, 'update'])->name('akun.update');
    Route::delete('/akun/{id}', [UserController::class, 'destroy'])->name('akun.destroy');
});