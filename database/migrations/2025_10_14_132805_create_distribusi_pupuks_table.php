<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distribusi_pupuks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wilayah_id')->constrained('wilayah')->onDelete('cascade');
            $table->foreignId('komoditas_id')->constrained('komoditas')->onDelete('cascade');
            $table->foreignId('alokasi_pupuk_id')->constrained('alokasi_pupuks')->onDelete('cascade');
            $table->decimal('distribusi_urea', 10, 2)->default(0);
            $table->decimal('distribusi_npk', 10, 2)->default(0);
            $table->timestamps();
            
            // PERBAIKAN: Berikan nama custom yang lebih pendek
            $table->unique(['wilayah_id', 'komoditas_id', 'alokasi_pupuk_id'], 'dist_pupuk_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distribusi_pupuks');
    }
};