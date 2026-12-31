<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            if (!Schema::hasColumn('barangs', 'harga_beli')) {
                $table->bigInteger('harga_beli')->default(0)->after('nama_barang');
            }
            if (!Schema::hasColumn('barangs', 'harga_jual')) {
                $table->bigInteger('harga_jual')->default(0)->after('harga_beli');
            }
            if (!Schema::hasColumn('barangs', 'stok')) {
                $table->integer('stok')->default(0)->after('harga_jual');
            }
        });
    }

    public function down(): void
    {
        Schema::table('barangs', function (Blueprint $table) {
            if (Schema::hasColumn('barangs', 'harga_beli')) {
                $table->dropColumn('harga_beli');
            }
        });
    }
};