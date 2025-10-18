<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Hapus semua foreign key dan constraint yang terkait dengan komoditas_id menggunakan raw SQL
        DB::statement("
            SET FOREIGN_KEY_CHECKS = 0;
        ");
        
        // Hapus foreign key constraint
        try {
            DB::statement("ALTER TABLE distribusi_pupuks DROP FOREIGN KEY distribusi_pupuks_komoditas_id_foreign");
        } catch (Exception $e) {
            // Lanjutkan jika tidak ada
        }
        
        // Hapus unique constraint
        try {
            DB::statement("ALTER TABLE distribusi_pupuks DROP INDEX dist_pupuk_unique");
        } catch (Exception $e) {
            // Lanjutkan jika tidak ada
        }
        
        // Hapus kolom komoditas_id
        try {
            DB::statement("ALTER TABLE distribusi_pupuks DROP COLUMN komoditas_id");
        } catch (Exception $e) {
            // Lanjutkan jika tidak ada
        }
        
        // Buat unique constraint baru
        DB::statement("
            ALTER TABLE distribusi_pupuks 
            ADD UNIQUE KEY dist_pupuk_unique_new (wilayah_id, alokasi_pupuk_id)
        ");
        
        DB::statement("
            SET FOREIGN_KEY_CHECKS = 1;
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('distribusi_pupuks', function (Blueprint $table) {
            // Hapus unique constraint baru
            $table->dropUnique('dist_pupuk_unique_new');
            
            // Tambahkan kembali kolom komoditas_id
            $table->foreignId('komoditas_id')->constrained('komoditas')->onDelete('cascade');
            
            // Tambahkan kembali unique constraint lama
            $table->unique(['wilayah_id', 'komoditas_id', 'alokasi_pupuk_id'], 'dist_pupuk_unique');
        });
    }
};
