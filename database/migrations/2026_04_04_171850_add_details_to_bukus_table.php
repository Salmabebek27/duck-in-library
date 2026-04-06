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
        Schema::table('bukus', function (Blueprint $table) {
        $table->string('isbn')->nullable()->after('judul_buku');
        $table->string('kategori')->nullable()->after('isbn');
        $table->string('penerbit')->nullable()->after('kategori');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bukus', function (Blueprint $table) {
        $table->dropColumn(['isbn', 'kategori', 'penerbit', 'stok', 'tersedia']);
    });
    }
};
