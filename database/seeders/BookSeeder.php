<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('books')->insert([
            [
                'title' => 'Laskar Pelangi',
                'description' => 'Kisah perjuangan anak-anak Belitung meraih pendidikan.',
                'price' => 85000,
                'stock' => 10,
                'cover_photo' => 'laskar.jpg',
                'genre_id' => 1,
                'author_id' => 1,
            ],
            [
                'title' => 'Pulang',
                'description' => 'Perjalanan emosional dan konflik batin dalam keluarga.',
                'price' => 95000,
                'stock' => 8,
                'cover_photo' => 'pulang.jpg',
                'genre_id' => 1,
                'author_id' => 2,
            ],
            [
                'title' => 'Manusia Setengah Salmon',
                'description' => 'Kisah lucu tentang perubahan hidup.',
                'price' => 75000,
                'stock' => 12,
                'cover_photo' => 'salmon.jpg',
                'genre_id' => 5,
                'author_id' => 3,
            ],
            [
                'title' => 'Supernova: Ksatria, Puteri, dan Bintang Jatuh',
                'description' => 'Karya fiksi ilmiah penuh makna dan filosofi.',
                'price' => 100000,
                'stock' => 5,
                'cover_photo' => 'supernova.jpg',
                'genre_id' => 1,
                'author_id' => 4,
            ],
            [
                'title' => 'Arah Langkah',
                'description' => 'Kumpulan refleksi perjalanan hidup dan cinta.',
                'price' => 88000,
                'stock' => 9,
                'cover_photo' => 'arah.jpg',
                'genre_id' => 5,
                'author_id' => 5,
            ],
        ]);
    }
}
