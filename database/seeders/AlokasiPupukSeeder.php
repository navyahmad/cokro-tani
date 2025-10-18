<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AlokasiPupuk;
use App\Models\Wilayah;

class AlokasiPupukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil beberapa wilayah untuk test
        $wilayahIds = Wilayah::take(5)->pluck('id');
        
        // Buat alokasi pupuk untuk tahun 2023, 2024, 2025
        foreach (['2023', '2024', '2025'] as $tahun) {
            foreach ($wilayahIds as $wilayahId) {
                AlokasiPupuk::create([
                    'wilayah_id' => $wilayahId,
                    'tahun' => $tahun,
                    'alokasi_urea' => rand(100, 500), // Random antara 100-500 ton
                    'alokasi_npk' => rand(50, 300),   // Random antara 50-300 ton
                ]);
            }
        }
    }
}
