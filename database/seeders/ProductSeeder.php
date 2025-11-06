<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Products;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'nama_produk' => 'Pil KB',
                'deskripsi' => 'Pil kontrasepsi yang diminum setiap hari untuk mencegah kehamilan.',
                'cara_penggunaan' => 'Minum satu pil setiap hari pada waktu yang sama.',
                'file_name' => 'pil_kb.jpeg',
                // store relative path under storage/app/public (use asset('storage/' . $product->file_path) in views)
                'file_path' => 'products/pil_kb.jpeg',
                'harga' => 30000,
            ],
            [
                'nama_produk' => 'Kondom',
                'deskripsi' => 'Alat kontrasepsi yang digunakan saat berhubungan untuk mencegah kehamilan dan infeksi.',
                'cara_penggunaan' => 'Gunakan saat sebelum berhubungan, pastikan tidak rusak.',
                'file_name' => 'kondom.jpeg',
                'file_path' => 'products/kondom.jpeg',
                'harga' => 15000,
            ],
            [
                'nama_produk' => 'Implan',
                'deskripsi' => 'Batang kecil yang ditanam di bawah kulit untuk mencegah kehamilan hingga 3 tahun.',
                'cara_penggunaan' => 'Dipasang oleh tenaga medis, biasanya di lengan atas.',
                // fallback to an existing image in storage if specific image not present
                'file_name' => 'implan.jpg',
                'file_path' => 'products/implan.jpg',
                'harga' => 35000,
            ],
            [
                'nama_produk' => 'IUD (Spiral)',
                'deskripsi' => 'Alat kontrasepsi yang dipasang di rahim oleh tenaga medis.',
                'cara_penggunaan' => 'Pemasangan dilakukan oleh bidan atau dokter.',
                'file_name' => 'pil_ibu_hami.jpeg',
                'file_path' => 'products/pil_ibu_hami.jpeg',
                'harga' => 300000,
            ],
            [
                'nama_produk' => 'Suntik 3 Bulan',
                'deskripsi' => 'Kontrasepsi dengan cara suntikan setiap 3 bulan sekali.',
                'cara_penggunaan' => 'Datang ke bidan setiap 3 bulan untuk penyuntikan.',
                'file_name' => 'suntik.jpeg',
                'file_path' => 'products/suntik.jpeg',
                'harga' => 60000,
            ],
            [
                'nama_produk' => 'Suntik 1 Bulan',
                'deskripsi' => 'Suntikan kontrasepsi yang diberikan setiap 1 bulan sekali.',
                'cara_penggunaan' => 'Datang ke bidan setiap 1 bulan untuk penyuntikan rutin.',
                'file_name' => 'suntik.jpeg',
                'file_path' => 'products/suntik.jpeg',
                'harga' => 40000,
            ],
        ];

        // To avoid duplicate entries when re-running seeders, delete any existing
        // products that match these file_names then recreate them. This keeps the
        // products list idempotent for these sample items.
        $fileNames = array_column($products, 'file_name');
        Products::whereIn('file_name', $fileNames)->delete();

        foreach ($products as $p) {
            Products::create($p);
        }
    }
}
