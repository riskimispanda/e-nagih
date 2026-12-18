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
        Schema::table('BeritaAcara', function (Blueprint $table) {
            $table->index(['created_at', 'id'], 'berita_acara_created_at_id_idx');
            $table->index('tanggal_ba', 'berita_acara_tanggal_ba_idx');
            $table->index('tanggal_selesai_ba', 'berita_acara_tanggal_selesai_ba_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('BeritaAcara', function (Blueprint $table) {
            $table->dropIndex('berita_acara_created_at_id_idx');
            $table->dropIndex('berita_acara_tanggal_ba_idx');
            $table->dropIndex('berita_acara_tanggal_selesai_ba_idx');
        });
    }
};
