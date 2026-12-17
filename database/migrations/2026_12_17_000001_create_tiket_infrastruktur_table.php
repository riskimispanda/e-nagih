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
        Schema::create('tiket_infrastruktur', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket', 50)->unique();
            $table->enum('target_type', ['olt', 'odc', 'odp']);
            $table->unsignedBigInteger('target_id');
            $table->string('kategori_gangguan', 120);
            $table->enum('prioritas', ['normal', 'high', 'critical'])->default('normal');
            $table->text('keterangan');
            $table->string('redaman_awal', 30)->nullable();
            $table->string('foto_awal')->nullable();
            $table->unsignedInteger('affected_customers_count')->default(0);
            $table->enum('status', ['open', 'in_progress', 'closed', 'cancelled'])->default('open');
            $table->text('root_cause')->nullable();
            $table->text('tindakan_perbaikan')->nullable();
            $table->string('redaman_akhir', 30)->nullable();
            $table->string('foto_selesai')->nullable();
            $table->text('alasan_batal')->nullable();
            $table->unsignedBigInteger('old_modem_detail_id')->nullable();
            $table->unsignedBigInteger('old_modem_status')->nullable();
            $table->unsignedBigInteger('new_modem_detail_id')->nullable();
            $table->json('material_digunakan')->nullable();
            $table->unsignedBigInteger('opened_by');
            $table->unsignedBigInteger('teknisi_id')->nullable();
            $table->unsignedBigInteger('closed_by')->nullable();
            $table->unsignedBigInteger('cancelled_by')->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['target_type', 'target_id']);
            $table->index('status');
            $table->index('opened_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tiket_infrastruktur');
    }
};
