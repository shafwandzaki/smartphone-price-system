<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_call_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prediksi_id')->constrained('prediksi')->cascadeOnDelete();
            $table->enum('service', ['rf', 'cnn', 'fuzzy']);
            $table->boolean('success')->default(false);
            $table->unsignedSmallInteger('status_code')->nullable();
            $table->unsignedInteger('duration_ms')->nullable();
            $table->json('request_payload')->nullable();               // tanpa isi gambar
            $table->json('response_payload')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();

            $table->index(['service', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_call_logs');
    }
};