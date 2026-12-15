<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('invoice_bundles')) {
            Schema::create('invoice_bundles', function (Blueprint $table) {
                $table->id();
                $table->string('token', 64)->unique();
                $table->unsignedBigInteger('customer_id')->index();
                $table->string('merchant_ref', 80)->nullable()->unique();
                $table->string('reference', 120)->nullable()->index();
                $table->string('metode_bayar', 60)->nullable();
                $table->unsignedBigInteger('total_amount')->default(0);
                $table->string('status', 20)->default('unpaid')->index();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('invoice_bundle_items')) {
            Schema::create('invoice_bundle_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('invoice_bundle_id')->index();
                $table->unsignedBigInteger('invoice_id')->index();
                $table->unsignedBigInteger('amount_snapshot')->default(0);
                $table->timestamps();

                $table->unique(['invoice_bundle_id', 'invoice_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_bundle_items');
        Schema::dropIfExists('invoice_bundles');
    }
};
