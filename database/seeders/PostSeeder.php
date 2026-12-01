<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@blog.test')->first();

        // [kategori, judul, tampil di slider?]
        $data = [
            ['Nasional',  'Festival Budaya Nusantara Ramaikan Akhir Pekan di Ibu Kota', true],
            ['Nasional',  'Wisata Pegunungan Jadi Pilihan Favorit Libur Panjang Akhir Tahun', false],
            ['Teknologi', 'Startup Pertanian Perkenalkan Sensor Tanah Berbasis IoT', false],
            ['Teknologi', 'Kampus Lokal Kembangkan Aplikasi Pemantau Kualitas Udara', true],
            ['Ekonomi',   'Harga Kebutuhan Pokok Stabil Menjelang Akhir Tahun', false],
            ['Ekonomi',   'UMKM Digital Tumbuh Pesat, Transaksi Daring Naik Dua Kali Lipat', false],
            ['Olahraga',  'Atlet Pelajar Raih Medali Emas Kejuaraan Renang', false],
            ['Olahraga',  'Tim Muda Daerah Juarai Turnamen Sepak Bola Antarprovinsi', true],
            ['Hiburan',   'Konser Musik Amal Galang Dana untuk Pendidikan Anak', true],
        ];

        foreach ($data as [$kategori, $judul, $slider]) {
            // lewat relasi, jadi user_id terisi otomatis
            $admin->posts()->create([
                'category_id'  => Category::where('slug', Str::slug($kategori))->value('id'),
                'title'        => $judul,
                'slug'         => Str::slug($judul),
                'excerpt'      => $judul . '. Simak informasi selengkapnya di sini.',
                'body'         => $judul . ".\n\nInformasi ini disusun sebagai contoh isi berita untuk praktikum.\n\nPembaca dapat mengikuti perkembangan selanjutnya di portal ini.",
                'is_featured'  => $slider,
                'is_published' => true,
                'published_at' => now(),
            ]);
        }
    }
}