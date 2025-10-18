<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blogs = [
            [
                'title' => 'Cara Tepat Menggunakan Pupuk Urea untuk Tanaman Padi',
                'excerpt' => 'Pupuk urea adalah salah satu jenis pupuk nitrogen yang paling banyak digunakan petani padi di Indonesia.',
                'content' => '<p>Pupuk urea merupakan sumber nitrogen yang sangat penting untuk pertumbuhan tanaman padi. Nitrogen berperan dalam pembentukan klorofil dan protein yang dibutuhkan tanaman.</p><p>Untuk hasil optimal, aplikasi pupuk urea sebaiknya dilakukan 3 kali: saat tanam, fase anakan, dan fase bunting. Dosis yang dianjurkan adalah 200-300 kg per hektar tergantung kondisi lahan.</p><p>Hindari pemupukan saat hujan deras karena dapat menyebabkan pencucian nutrisi. Lakukan pemupukan di pagi atau sore hari untuk hasil maksimal.</p>',
                'published_at' => Carbon::now()->subDays(5),
            ],
            [
                'title' => 'Manfaat Pupuk NPK untuk Meningkatkan Hasil Panen Jagung',
                'excerpt' => 'Pupuk NPK mengandung tiga unsur hara makro penting: Nitrogen, Fosfor, dan Kalium yang sangat dibutuhkan tanaman jagung.',
                'content' => '<p>Jagung membutuhkan nutrisi seimbang untuk tumbuh optimal. Pupuk NPK menyediakan nitrogen untuk pertumbuhan vegetatif, fosfor untuk perkembangan akar dan biji, serta kalium untuk ketahanan tanaman.</p><p>Aplikasi pupuk NPK pada jagung sebaiknya dilakukan 2-3 kali selama masa pertumbuhan. Dosis anjuran adalah 250-350 kg per hektar dengan formula yang disesuaikan kondisi tanah.</p><p>Pemupukan pertama saat tanaman berumur 10-15 hari, kedua saat 30-35 hari, dan ketiga menjelang fase pembungaan.</p>',
                'published_at' => Carbon::now()->subDays(12),
            ],
            [
                'title' => 'Tips Budidaya Kedelai untuk Petani Pemula',
                'excerpt' => 'Kedelai adalah tanaman legum yang kaya protein dan memiliki nilai ekonomis tinggi. Berikut panduan lengkap budidayanya.',
                'content' => '<p>Kedelai dapat tumbuh di berbagai jenis tanah, namun optimal di tanah lempung berpasir dengan pH 5.8-7.0. Persiapan lahan yang baik sangat penting untuk keberhasilan budidaya.</p><p>Pemilihan benih berkualitas dan varietas unggul menjadi kunci sukses. Jarak tanam yang ideal adalah 40x15 cm atau 40x20 cm tergantung varietas.</p><p>Pemupukan kedelai relatif lebih sedikit dibanding padi atau jagung karena kedelai dapat mengikat nitrogen dari udara. Pupuk NPK 100-150 kg/ha dan pupuk kandang 1-2 ton/ha sudah cukup.</p>',
                'published_at' => Carbon::now()->subDays(18),
            ],
            [
                'title' => 'Program Subsidi Pupuk 2025: Apa yang Perlu Petani Ketahui',
                'excerpt' => 'Pemerintah terus melanjutkan program subsidi pupuk untuk membantu petani meningkatkan produktivitas pertanian nasional.',
                'content' => '<p>Program subsidi pupuk 2025 mencakup empat jenis pupuk: Urea, NPK, ZA, dan pupuk organik. Harga eceran tertinggi (HET) ditetapkan untuk memastikan pupuk terjangkau bagi petani.</p><p>Syarat mendapatkan pupuk bersubsidi: terdaftar sebagai petani, memiliki kartu tani atau identitas petani, dan membeli di kios/distributor resmi yang ditunjuk.</p><p>Penyaluran pupuk bersubsidi diatur berdasarkan rencana definitif kebutuhan kelompok (RDKK) yang disusun oleh kelompok tani setempat. Pastikan bergabung dengan kelompok tani untuk mendapatkan akses pupuk bersubsidi.</p>',
                'published_at' => Carbon::now()->subDays(25),
            ],
            [
                'title' => 'Teknologi Pertanian Precision Farming untuk Efisiensi Pupuk',
                'excerpt' => 'Precision farming menggunakan teknologi untuk mengoptimalkan penggunaan input pertanian termasuk pupuk.',
                'content' => '<p>Precision farming atau pertanian presisi adalah pendekatan manajemen pertanian yang menggunakan teknologi informasi untuk memastikan tanaman menerima input yang tepat pada waktu yang tepat.</p><p>Teknologi yang digunakan meliputi GPS, sensor tanah, drone, dan sistem informasi geografis (GIS). Data yang dikumpulkan membantu petani menentukan dosis pupuk yang tepat untuk setiap bagian lahan.</p><p>Manfaatnya: efisiensi penggunaan pupuk hingga 20-30%, peningkatan hasil panen, pengurangan dampak lingkungan, dan penghematan biaya produksi jangka panjang.</p>',
                'published_at' => Carbon::now()->subDays(30),
            ],
        ];

        foreach ($blogs as $blog) {
            DB::table('blogs')->insert([
                'title' => $blog['title'],
                'slug' => Str::slug($blog['title']),
                'excerpt' => $blog['excerpt'],
                'content' => $blog['content'],
                'image' => null,
                'published_at' => $blog['published_at'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
