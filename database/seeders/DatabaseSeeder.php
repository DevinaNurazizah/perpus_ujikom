<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => 'password',
            'role' => 'admin',
            'alamat' => 'Jl. Admin No. 1'
        ]);

        // Petugas
        User::create([
            'name' => 'Petugas Satu',
            'email' => 'petugas@gmail.com',
            'password' => 'password',
            'role' => 'petugas',
            'alamat' => 'Jl. Petugas No. 1'
        ]);

        // User
        User::create([
            'name' => 'User Satu',
            'email' => 'user@gmail.com',
            'password' => 'password',
            'role' => 'user',
            'alamat' => 'Jl. User No. 1'
        ]);

        // Kategori
        $katNovel = \App\Models\Category::create(['nama' => 'Novel']);
        $katNonFiksi = \App\Models\Category::create(['nama' => 'Nonfiksi']);
        $katKomik = \App\Models\Category::create(['nama' => 'Komik']);
        $katAutobiografi = \App\Models\Category::create(['nama' => 'Autobiografi']);

        // Buku
        $books = [
            [
                'category_id' => $katNovel->id,
                'judul' => 'Laut Bercerita',
                'penulis' => 'Leila S. Chudori',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun' => 2017,
                'stok' => 10,
                'deskripsi' => 'Sebuah novel karya Leila S. Chudori yang mengangkat tema penculikan aktivis di era Orde Baru.',
                'gambar' => '1771651907_Laut Bercerita.jpeg'
            ],
            [
                'category_id' => $katNovel->id,
                'judul' => 'Namaku Alam',
                'penulis' => 'Leila S. Chudori',
                'penerbit' => 'KPG',
                'tahun' => 2023,
                'stok' => 5,
                'deskripsi' => 'Novel terbaru dari Leila S. Chudori yang menceritakan tentang identitas dan pencarian diri.',
                'gambar' => '1773139167_Leila S_ Chudori   Namaku Alam I  2023.jpeg'
            ],
            [
                'category_id' => $katAutobiografi->id,
                'judul' => 'Catatan Seorang Demonstran',
                'penulis' => 'Soe Hok Gie',
                'penerbit' => 'LP3ES',
                'tahun' => 2005,
                'stok' => 4,
                'deskripsi' => 'Buku harian seorang aktivis dan pemikir kritis, Soe Hok Gie.',
                'gambar' => '1773240621_catatan_sseorang_demonstran.jpg'
            ],
            [
                'category_id' => $katNonFiksi->id,
                'judul' => 'Madilog',
                'penulis' => 'Tan Malaka',
                'penerbit' => 'Narasi',
                'tahun' => 2015,
                'stok' => 6,
                'deskripsi' => 'Karya monumental Tan Malaka yang membahas tentang Materialisme, Dialektika, dan Logika.',
                'gambar' => '1773242017_madilog.jpg'
            ],
            [
                'category_id' => $katAutobiografi->id,
                'judul' => 'Bung Karno: Penyambung Lidah Rakyat',
                'penulis' => 'Cindy Adams',
                'penerbit' => 'Yayasan Bung Karno',
                'tahun' => 2014,
                'stok' => 7,
                'deskripsi' => 'Otobiografi resmi presiden pertama Indonesia, Soekarno.',
                'gambar' => '1773297548_bung-karno-penyambung-lidah-rakyat-indonesia-edisi-revisi.jpg'
            ],
            [
                'category_id' => $katAutobiografi->id,
                'judul' => 'Habis Gelap Terbitlah Terang',
                'penulis' => 'R.A. Kartini',
                'penerbit' => 'Balai Pustaka',
                'tahun' => 1911,
                'stok' => 5,
                'deskripsi' => 'Kumpulan surat-surat R.A. Kartini kepada teman-temannya di Belanda yang diterbitkan oleh J.H. Abendanon.',
                'gambar' => null
            ],
            [
                'category_id' => $katKomik->id,
                'judul' => 'Naruto Volume 1',
                'penulis' => 'Masashi Kishimoto',
                'penerbit' => 'Elex Media Komputindo',
                'tahun' => 1999,
                'stok' => 25,
                'deskripsi' => 'Volume pertama dari petualangan ninja muda bernama Naruto Uzumaki.',
                'gambar' => '1773299840_Naruto_volume_1.jpeg'
            ],
            [
                'category_id' => $katKomik->id,
                'judul' => 'Detective Conan',
                'penulis' => 'Gosho Aoyama',
                'penerbit' => 'Elex Media Komputindo',
                'tahun' => 1994,
                'stok' => 20,
                'deskripsi' => 'Kisah detektif SMA yang tubuhnya menyusut menjadi anak kecil.',
                'gambar' => '1773298987_Detective_Conan_Aoyama_Gosho.jpeg'
            ],
            [
                'category_id' => $katNovel->id,
                'judul' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun' => 2005,
                'stok' => 10,
                'deskripsi' => 'Kisah inspiratif tentang perjuangan anak-anak Belitong menggapai mimpi.',
                'gambar' => null
            ],
            [
                'category_id' => $katNovel->id,
                'judul' => 'Bumi',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun' => 2014,
                'stok' => 8,
                'deskripsi' => 'Petualangan Raib di dunia paralel yang penuh keajaiban.',
                'gambar' => null
            ],
            [
                'category_id' => $katKomik->id,
                'judul' => 'Uzumaki',
                'penulis' => 'Junji Ito',
                'penerbit' => 'KPG',
                'tahun' => 1998,
                'stok' => 10,
                'deskripsi' => 'Manga horor klasik tentang sebuah kota yang terobsesi dengan spiral.',
                'gambar' => '1773299475_JACKET_COV-_UZUMAKI_INA.jpg'
            ],
            [
                'category_id' => $katKomik->id,
                'judul' => 'Attack on Titan',
                'penulis' => 'Hajime Isayama',
                'penerbit' => 'Elex Media Komputindo',
                'tahun' => 2010,
                'stok' => 15,
                'deskripsi' => 'Perjuangan umat manusia melawan raksasa pemakan manusia.',
                'gambar' => '1773298174_aot.jpg'
            ],
            [
                'category_id' => $katKomik->id,
                'judul' => 'Jujutsu Kaisen',
                'penulis' => 'Gege Akutami',
                'penerbit' => 'Elex Media Komputindo',
                'tahun' => 2018,
                'stok' => 12,
                'deskripsi' => 'Kisah tentang kutukan dan penyihir jujutsu.',
                'gambar' => '1773298360_jujutse.jpg'
            ]
        ];

        foreach ($books as $book) {
            \App\Models\Book::create($book);
        }
    }
}
