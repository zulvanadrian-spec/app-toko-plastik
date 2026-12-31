<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $fillable = [
        'barang_id',
        'qty',
        'nama_pembeli',
        'total_harga',
        'total_modal',
        'keuntungan',
        'metode_bayar',
        'tanggal',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}