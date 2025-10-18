<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HasilPanen;
use App\Models\Wilayah;
use App\Models\Komoditas;

class HasilPanenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil semua wilayah dan komoditas
        $wilayahs = Wilayah::all();
        $komoditas = Komoditas::all();
        $tahuns = ['2023', '2024', '2025'];

        // Data produksi per komoditas (dalam ton per hektar)
        $produksiPerHektar = [
            'Padi' => [
                'min' => 4.5, // ton/ha
                'max' => 7.2  // ton/ha
            ],
            'Jagung' => [
                'min' => 3.8, // ton/ha
                'max' => 6.5  // ton/ha
            ],
            'Kedelai' => [
                'min' => 1.2, // ton/ha
                'max' => 2.8  // ton/ha
            ]
        ];

        // Data luas lahan per wilayah (dalam hektar)
        $luasLahanPerWilayah = [
            'Surabaya' => ['min' => 800, 'max' => 1200],
            'Malang' => ['min' => 1500, 'max' => 2200],
            'Kediri' => ['min' => 1200, 'max' => 1800],
            'Mojokerto' => ['min' => 1000, 'max' => 1500],
            'Pasuruan' => ['min' => 900, 'max' => 1400],
            'Probolinggo' => ['min' => 1100, 'max' => 1700],
            'Lumajang' => ['min' => 800, 'max' => 1200],
            'Jember' => ['min' => 2000, 'max' => 3000],
            'Banyuwangi' => ['min' => 1800, 'max' => 2500],
            'Bondowoso' => ['min' => 700, 'max' => 1100],
            'Situbondo' => ['min' => 600, 'max' => 1000],
            'Tuban' => ['min' => 1300, 'max' => 2000],
            'Lamongan' => ['min' => 1400, 'max' => 2100],
            'Bojonegoro' => ['min' => 1600, 'max' => 2400],
            'Gresik' => ['min' => 1000, 'max' => 1500],
            'Sidoarjo' => ['min' => 1200, 'max' => 1800],
            'Madiun' => ['min' => 1000, 'max' => 1500],
            'Ngawi' => ['min' => 1100, 'max' => 1700],
            'Magetan' => ['min' => 800, 'max' => 1200],
            'Ponorogo' => ['min' => 900, 'max' => 1400],
            'Pacitan' => ['min' => 600, 'max' => 1000],
            'Trenggalek' => ['min' => 700, 'max' => 1100],
            'Tulungagung' => ['min' => 1000, 'max' => 1500],
            'Blitar' => ['min' => 1100, 'max' => 1700],
            'Kediri' => ['min' => 1200, 'max' => 1800],
            'Nganjuk' => ['min' => 900, 'max' => 1400],
            'Jombang' => ['min' => 1000, 'max' => 1500],
            'Mojokerto' => ['min' => 1000, 'max' => 1500],
            'Sampang' => ['min' => 800, 'max' => 1200],
            'Pamekasan' => ['min' => 700, 'max' => 1100],
            'Sumenep' => ['min' => 600, 'max' => 1000],
            'Bangkalan' => ['min' => 900, 'max' => 1400],
            'Sidoarjo' => ['min' => 1200, 'max' => 1800],
            'Gresik' => ['min' => 1000, 'max' => 1500],
            'Lamongan' => ['min' => 1400, 'max' => 2100],
            'Tuban' => ['min' => 1300, 'max' => 2000],
            'Bojonegoro' => ['min' => 1600, 'max' => 2400],
            'Kota Pasuruan' => ['min' => 400, 'max' => 600],
            'Kota Malang' => ['min' => 300, 'max' => 500],
            'Kota Kediri' => ['min' => 350, 'max' => 550],
            'Kota Mojokerto' => ['min' => 300, 'max' => 500],
            'Kota Madiun' => ['min' => 400, 'max' => 600],
            'Kota Blitar' => ['min' => 350, 'max' => 550],
            'Kota Batu' => ['min' => 200, 'max' => 400],
            'Kota Probolinggo' => ['min' => 300, 'max' => 500],
            'Kota Surabaya' => ['min' => 500, 'max' => 800]
        ];

        $dataCount = 0;

        foreach ($wilayahs as $wilayah) {
            foreach ($komoditas as $kom) {
                foreach ($tahuns as $tahun) {
                    // Tentukan luas lahan berdasarkan nama wilayah
                    $luasLahanRange = $luasLahanPerWilayah[$wilayah->nama_kabupaten] ?? ['min' => 500, 'max' => 1000];
                    $luasLahan = rand($luasLahanRange['min'], $luasLahanRange['max']);

                    // Tentukan produksi per hektar berdasarkan komoditas
                    $produksiRange = $produksiPerHektar[$kom->nama_komoditas] ?? ['min' => 2.0, 'max' => 4.0];
                    $produksiPerHa = $produksiRange['min'] + (rand(0, 100) / 100) * ($produksiRange['max'] - $produksiRange['min']);

                    // Hitung total hasil panen
                    $hasilPanen = $luasLahan * $produksiPerHa;

                    // Tambahkan variasi tahun (produksi sedikit meningkat setiap tahun)
                    $tahunMultiplier = 1.0;
                    if ($tahun === '2024') $tahunMultiplier = 1.05;
                    if ($tahun === '2025') $tahunMultiplier = 1.10;

                    $hasilPanen = $hasilPanen * $tahunMultiplier;

                    // Simpan data
                    HasilPanen::create([
                        'wilayah_id' => $wilayah->id,
                        'komoditas_id' => $kom->id,
                        'tahun' => $tahun,
                        'luas_lahan' => $luasLahan,
                        'hasil_panen' => round($hasilPanen, 2)
                    ]);

                    $dataCount++;
                }
            }
        }

        $this->command->info("HasilPanenSeeder berhasil membuat {$dataCount} data hasil panen");
        $this->command->info("Data mencakup:");
        $this->command->info("- " . $wilayahs->count() . " wilayah");
        $this->command->info("- " . $komoditas->count() . " komoditas");
        $this->command->info("- " . count($tahuns) . " tahun");
    }
}
