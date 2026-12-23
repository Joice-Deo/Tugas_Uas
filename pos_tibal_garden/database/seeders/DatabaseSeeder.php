<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Login Awal (Admin & Kasir)
        DB::table('penggunas')->insert([
            ['nama' => 'Admin Tibal', 'username' => 'admin', 'password' => '123', 'hak_akses' => 'Admin'],
            ['nama' => 'Kasir Octa',  'username' => 'kasir', 'password' => '123', 'hak_akses' => 'Kasir'],
        ]);

        // 2. Data Menu Awal Sesuai Wireframe SRS
        DB::table('produks')->insert([
            ['nama_produk' => 'Es Kopi Susu Tibal',  'kategori' => 'Coffee',      'harga' => 18000, 'stok_porsi' => 30],
            ['nama_produk' => 'Americano Classic',    'kategori' => 'Coffee',      'harga' => 15000, 'stok_porsi' => 25],
            ['nama_produk' => 'Matcha Latte',         'kategori' => 'Non-Coffee',  'harga' => 22000, 'stok_porsi' => 20],
            ['nama_produk' => 'Nasi Goreng Spesial',  'kategori' => 'Main Course', 'harga' => 28000, 'stok_porsi' => 15],
            ['nama_produk' => 'Ayam Bakar Tibal',     'kategori' => 'Main Course', 'harga' => 32000, 'stok_porsi' => 15],
            ['nama_produk' => 'Pisang Goreng Keju',   'kategori' => 'Snacks',      'harga' => 15000, 'stok_porsi' => 20],
        ]);
    }
}