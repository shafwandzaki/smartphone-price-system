<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_situs', function (Blueprint $table) {
            $table->id();
            $table->string('section', 30);      // beranda | tentang | umum
            $table->string('name', 80);         // mis. hero_title, story_text, vision_text, cta_title
            $table->text('value')->nullable();
            $table->timestamps();

            $table->unique(['section', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_situs');
    }
};