<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prediksi_foto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prediksi_id')->constrained('prediksi')->cascadeOnDelete();
            $table->unsignedTinyInteger('upload_order')->default(0);   // = "index" pada respons API CNN
            $table->enum('side', ['front', 'back', 'other'])->default('front');   // hanya front yang dinilai
            $table->string('path');
            $table->string('original_name');
            $table->string('mime', 100);
            $table->unsignedInteger('size_bytes');
            $table->decimal('condition_score', 5, 2)->nullable();
            $table->json('cnn_probabilities')->nullable();
            $table->boolean('used_in_score')->default(false);
            $table->dateTime('delete_after')->nullable()->index();     // kebijakan retensi foto
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prediksi_foto');
    }
};