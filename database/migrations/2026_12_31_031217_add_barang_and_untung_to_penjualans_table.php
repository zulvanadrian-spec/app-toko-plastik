<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penjualans', function (Blueprint $table) {
            $table->foreignId('barang_id')->nullable()->constrained('barangs')->nullOnDelete()->after('id');
            $table->integer('qty')->default(1)->after('barang_id');
            $table->bigInteger('total_modal')->default(0)->after('total_harga');
            $table->bigInteger('keuntungan')->default(0)->after('total_modal');
        });
    }

    public function down(): void
    {
        Schema::table('penjualans', function (Blueprint $table) {
            $table->dropForeign(['barang_id']);
            $table->dropColumn(['barang_id', 'qty', 'total_modal', 'keuntungan']);
        });
    }
};