<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('pinjams', function (Blueprint $table) {
        // Tambahkan kolom baru setelah tanggal_pinjam
        $table->date('tanggal_kembali_estimasi')->nullable()->after('tanggal_pinjam');
        $table->date('tanggal_kembali_real')->nullable()->after('tanggal_kembali');
        $table->integer('denda')->default(0)->after('status');
    });
}

public function down(): void
{
    Schema::table('pinjams', function (Blueprint $table) {
        // Hapus kolom jika migration di-rollback
        $table->dropColumn(['tanggal_kembali_estimasi', 'tanggal_kembali_real', 'denda']);
    });
}
};
