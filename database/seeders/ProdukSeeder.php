<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $produk = [
            [
                'kategori_produk' => 'Baju',
                'nama_produk' => 'T-Shirt Putih',
                'stok' => 50,
                'harga_produk' => 45000,
            ],
            [
                'kategori_produk' => 'Baju',
                'nama_produk' => 'T-Shirt Biru',
                'stok' => 35,
                'harga_produk' => 45000,
            ],
            [
                'kategori_produk' => 'Baju',
                'nama_produk' => 'Kemeja Formal',
                'stok' => 20,
                'harga_produk' => 150000,
            ],
            [
                'kategori_produk' => 'Celana',
                'nama_produk' => 'Celana Jeans',
                'stok' => 40,
                'harga_produk' => 120000,
            ],
            [
                'kategori_produk' => 'Celana',
                'nama_produk' => 'Celana Chino',
                'stok' => 25,
                'harga_produk' => 100000,
            ],
            [
                'kategori_produk' => 'Celana',
                'nama_produk' => 'Celana Jogger',
                'stok' => 30,
                'harga_produk' => 80000,
            ],
            [
                'kategori_produk' => 'Sepatu',
                'nama_produk' => 'Sepatu Olahraga',
                'stok' => 45,
                'harga_produk' => 300000,
            ],
            [
                'kategori_produk' => 'Sepatu',
                'nama_produk' => 'Sepatu Casual',
                'stok' => 35,
                'harga_produk' => 250000,
            ],
            [
                'kategori_produk' => 'Sepatu',
                'nama_produk' => 'Sepatu Formal',
                'stok' => 15,
                'harga_produk' => 350000,
            ],
            [
                'kategori_produk' => 'Jaket',
                'nama_produk' => 'Jaket Kulit',
                'stok' => 10,
                'harga_produk' => 500000,
            ],
            [
                'kategori_produk' => 'Jaket',
                'nama_produk' => 'Jaket Denim',
                'stok' => 18,
                'harga_produk' => 250000,
            ],
            [
                'kategori_produk' => 'Topi',
                'nama_produk' => 'Topi Baseball',
                'stok' => 60,
                'harga_produk' => 50000,
            ],
            [
                'kategori_produk' => 'Topi',
                'nama_produk' => 'Topi Bucket',
                'stok' => 40,
                'harga_produk' => 60000,
            ],
            [
                'kategori_produk' => 'Sarung',
                'nama_produk' => 'Sarung Batik',
                'stok' => 25,
                'harga_produk' => 70000,
            ],
            [
                'kategori_produk' => 'Sarung',
                'nama_produk' => 'Sarung Polos',
                'stok' => 35,
                'harga_produk' => 50000,
            ],
        ];

        foreach ($produk as $data) {
            Produk::create($data);
        }
    }
}
