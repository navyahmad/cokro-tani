<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class WilayahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run(): void
    {
        $data = [
            // === KABUPATEN ===
            ['nama_kabupaten' => 'Kabupaten Bangkalan', 'latitude' => -7.0456, 'longitude' => 112.7356],
            ['nama_kabupaten' => 'Kabupaten Banyuwangi', 'latitude' => -8.2192, 'longitude' => 114.3691],
            ['nama_kabupaten' => 'Kabupaten Blitar', 'latitude' => -8.0985, 'longitude' => 112.1682],
            ['nama_kabupaten' => 'Kabupaten Bojonegoro', 'latitude' => -7.1502, 'longitude' => 111.8817],
            ['nama_kabupaten' => 'Kabupaten Bondowoso', 'latitude' => -7.9135, 'longitude' => 113.8214],
            ['nama_kabupaten' => 'Kabupaten Gresik', 'latitude' => -7.1539, 'longitude' => 112.6561],
            ['nama_kabupaten' => 'Kabupaten Jember', 'latitude' => -8.1845, 'longitude' => 113.7031],
            ['nama_kabupaten' => 'Kabupaten Jombang', 'latitude' => -7.5458, 'longitude' => 112.2333],
            ['nama_kabupaten' => 'Kabupaten Kediri', 'latitude' => -7.8468, 'longitude' => 112.0178],
            ['nama_kabupaten' => 'Kabupaten Lamongan', 'latitude' => -7.1166, 'longitude' => 112.4166],
            ['nama_kabupaten' => 'Kabupaten Lumajang', 'latitude' => -8.1335, 'longitude' => 113.2247],
            ['nama_kabupaten' => 'Kabupaten Madiun', 'latitude' => -7.6298, 'longitude' => 111.5239],
            ['nama_kabupaten' => 'Kabupaten Magetan', 'latitude' => -7.6439, 'longitude' => 111.3566],
            ['nama_kabupaten' => 'Kabupaten Malang', 'latitude' => -8.1666, 'longitude' => 112.6333],
            ['nama_kabupaten' => 'Kabupaten Mojokerto', 'latitude' => -7.4664, 'longitude' => 112.4338],
            ['nama_kabupaten' => 'Kabupaten Nganjuk', 'latitude' => -7.6051, 'longitude' => 111.9035],
            ['nama_kabupaten' => 'Kabupaten Ngawi', 'latitude' => -7.4039, 'longitude' => 111.4461],
            ['nama_kabupaten' => 'Kabupaten Pacitan', 'latitude' => -8.2066, 'longitude' => 111.0875],
            ['nama_kabupaten' => 'Kabupaten Pamekasan', 'latitude' => -7.1568, 'longitude' => 113.4746],
            ['nama_kabupaten' => 'Kabupaten Pasuruan', 'latitude' => -7.6453, 'longitude' => 112.9075],
            ['nama_kabupaten' => 'Kabupaten Ponorogo', 'latitude' => -7.8745, 'longitude' => 111.4623],
            ['nama_kabupaten' => 'Kabupaten Probolinggo', 'latitude' => -7.7543, 'longitude' => 113.2159],
            ['nama_kabupaten' => 'Kabupaten Sampang', 'latitude' => -7.1875, 'longitude' => 113.2394],
            ['nama_kabupaten' => 'Kabupaten Sidoarjo', 'latitude' => -7.4478, 'longitude' => 112.7183],
            ['nama_kabupaten' => 'Kabupaten Situbondo', 'latitude' => -7.7063, 'longitude' => 114.0095],
            ['nama_kabupaten' => 'Kabupaten Sumenep', 'latitude' => -7.0167, 'longitude' => 113.8667],
            ['nama_kabupaten' => 'Kabupaten Trenggalek', 'latitude' => -8.0500, 'longitude' => 111.7167],
            ['nama_kabupaten' => 'Kabupaten Tuban', 'latitude' => -6.8974, 'longitude' => 112.0641],
            ['nama_kabupaten' => 'Kabupaten Tulungagung', 'latitude' => -8.0645, 'longitude' => 111.9023],

            // === KOTA ===
            ['nama_kabupaten' => 'Kota Batu', 'latitude' => -7.8700, 'longitude' => 112.5250],
            ['nama_kabupaten' => 'Kota Blitar', 'latitude' => -8.0983, 'longitude' => 112.1681],
            ['nama_kabupaten' => 'Kota Kediri', 'latitude' => -7.8467, 'longitude' => 112.0178],
            ['nama_kabupaten' => 'Kota Madiun', 'latitude' => -7.6304, 'longitude' => 111.5237],
            ['nama_kabupaten' => 'Kota Malang', 'latitude' => -7.9666, 'longitude' => 112.6326],
            ['nama_kabupaten' => 'Kota Mojokerto', 'latitude' => -7.4664, 'longitude' => 112.4338],
            ['nama_kabupaten' => 'Kota Pasuruan', 'latitude' => -7.6453, 'longitude' => 112.9075],
            ['nama_kabupaten' => 'Kota Probolinggo', 'latitude' => -7.7543, 'longitude' => 113.2159],
            ['nama_kabupaten' => 'Kota Surabaya', 'latitude' => -7.2504, 'longitude' => 112.7688],
        ];

        DB::table('wilayah')->insert($data);
    }
}
