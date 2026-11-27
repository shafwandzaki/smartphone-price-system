<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('statistik', function (Blueprint $table) {
            $table->id();
            $table->string('icon', 40);
            $table->string('label', 100);
            $table->string('manual_value', 40)->nullable();   // dipakai jika value_source = manual
            $table->enum('value_source', ['manual', 'catalog_models', 'dataset_rows', 'avg_duration'])
                  ->default('manual');                         // selain manual: dihitung dari data nyata
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('statistik');
    }
};