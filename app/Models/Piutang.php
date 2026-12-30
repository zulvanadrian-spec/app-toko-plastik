<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Piutang extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pelanggan',
        'jumlah_hutang',
        'sudah_dibayar',
        'status',
        'jatuh_tempo',
    ];
}