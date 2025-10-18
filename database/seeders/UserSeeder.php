<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Agri',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin_provinsi',
             'wilayah_id' => null,
            'is_approved' => true,
        ]);

         User::create([
            'name' => 'Admin Kota Pasuruan',
            'email' => 'admin@pasuruan.go.id',
            'password' => Hash::make('password123'),
            'role' => 'admin_wilayah',
            'wilayah_id' => 36, // Sesuaikan dengan ID wilayah
            'is_approved' => true,
        ]);

        // Admin Kabupaten Lamongan
        User::create([
            'name' => 'Admin Kabupaten Lamongan',
            'email' => 'admin@lamongan.go.id',
            'password' => Hash::make('password123'),
            'role' => 'admin_wilayah',
            'wilayah_id' => 10,
            'is_approved' => true,
        ]);
    }
}
