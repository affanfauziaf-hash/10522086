<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategori = [
            ['nama_kategori' => 'Baju'],
            ['nama_kategori' => 'Celana'],
            ['nama_kategori' => 'Sepatu'],
            ['nama_kategori' => 'Jaket'],
            ['nama_kategori' => 'Topi'],
            ['nama_kategori' => 'Sarung'],
        ];

        foreach ($kategori as $data) {
            Kategori::create($data);
        }
    }
}
