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
        Schema::create('ahps', function (Blueprint $table) {
            $table->id();
            $table->enum('tahun', ['2023', '2024', '2025']);
            $table->foreignId('komoditas_id')->constrained('komoditas')->onDelete('cascade');
            $table->decimal('luas_lahan', 10, 2);
            $table->decimal('alokasi_urea', 10, 2);
            $table->decimal('distribusi_urea', 10, 2);
            $table->decimal('alokasi_npk', 10, 2);
            $table->decimal('distribusi_npk', 10, 2);
            $table->decimal('bobot_luas_lahan', 10, 3);
            $table->decimal('bobot_alokasi_urea', 10, 3);
            $table->decimal('bobot_distribusi_urea', 10, 3);
            $table->decimal('bobot_alokasi_npk', 10, 3);
            $table->decimal('bobot_distribusi_npk', 10, 3);
            $table->decimal('total', 10, 3);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ahps');
    }
};
