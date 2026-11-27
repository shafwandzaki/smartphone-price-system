<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prediksi', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();                 // dipakai di URL hasil
            $table->string('session_id', 100);              // pemilik riwayat (tanpa login)
            $table->enum('status', ['processing', 'completed', 'failed'])->default('processing');
            $table->text('error_message')->nullable();

            // Input dari form
            $table->string('brand', 60);
            $table->string('model', 120);
            $table->unsignedTinyInteger('ram_gb');
            $table->unsignedSmallInteger('storage_gb');
            $table->unsignedSmallInteger('service_life_months');   // lama pemakaian (bulan)
            $table->unsignedTinyInteger('battery_health')->nullable();   // persen, opsional
            $table->boolean('has_warranty');                // garansi resmi aktif
            $table->boolean('has_box');                     // kelengkapan kotak
            $table->boolean('has_accessories');             // aksesoris bawaan

            // Hasil Random Forest
            $table->unsignedBigInteger('market_price')->nullable();
            $table->unsignedBigInteger('market_price_min')->nullable();
            $table->unsignedBigInteger('market_price_max')->nullable();

            // Hasil CNN
            $table->decimal('condition_score', 5, 2)->nullable();   // 0-100, 100 = terbaik
            $table->string('condition_category', 30)->nullable();
            $table->json('detected_damage')->nullable();

            // Hasil Fuzzy
            $table->decimal('fuzzy_ratio', 5, 1)->nullable();       // persen dari harga pasar
            $table->unsignedBigInteger('recommended_price')->nullable();
            $table->unsignedBigInteger('recommended_price_min')->nullable();
            $table->unsignedBigInteger('recommended_price_max')->nullable();
            $table->json('active_rules')->nullable();               // untuk penjelasan hasil

            $table->json('warnings')->nullable();
            $table->string('rf_version', 60)->nullable();
            $table->string('cnn_version', 60)->nullable();
            $table->string('fuzzy_version', 60)->nullable();
            $table->unsignedInteger('duration_ms')->nullable();
            $table->timestamps();

            $table->index(['session_id', 'created_at']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prediksi');
    }
};