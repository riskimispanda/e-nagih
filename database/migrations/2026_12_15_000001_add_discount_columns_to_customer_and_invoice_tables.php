<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer', function (Blueprint $table) {
            if (!Schema::hasColumn('customer', 'diskon_persen')) {
                $table->decimal('diskon_persen', 5, 2)->default(0)->after('paket_id');
            }
            if (!Schema::hasColumn('customer', 'catatan_diskon')) {
                $table->string('catatan_diskon', 255)->nullable()->after('diskon_persen');
            }
        });

        Schema::table('invoice', function (Blueprint $table) {
            if (!Schema::hasColumn('invoice', 'diskon_persen')) {
                $table->decimal('diskon_persen', 5, 2)->default(0)->after('tagihan');
            }
            if (!Schema::hasColumn('invoice', 'diskon_nominal')) {
                $table->unsignedBigInteger('diskon_nominal')->default(0)->after('diskon_persen');
            }
            if (!Schema::hasColumn('invoice', 'catatan_diskon')) {
                $table->string('catatan_diskon', 255)->nullable()->after('diskon_nominal');
            }
            if (!Schema::hasColumn('invoice', 'diskon_updated_by')) {
                $table->unsignedBigInteger('diskon_updated_by')->nullable()->after('catatan_diskon');
            }
        });
    }

    public function down(): void
    {
        Schema::table('invoice', function (Blueprint $table) {
            $columns = array_values(array_filter([
                'diskon_persen',
                'diskon_nominal',
                'catatan_diskon',
                'diskon_updated_by',
            ], fn (string $col) => Schema::hasColumn('invoice', $col)));

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });

        Schema::table('customer', function (Blueprint $table) {
            $columns = array_values(array_filter([
                'diskon_persen',
                'catatan_diskon',
            ], fn (string $col) => Schema::hasColumn('customer', $col)));

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
