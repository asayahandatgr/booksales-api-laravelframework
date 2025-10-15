<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('authors')->insert([
            ['name' => 'Andrea Hirata', 'photo' => 'andrea.jpg', 'bio' => 'Penulis asal Belitung yang terkenal dengan novel Laskar Pelangi.'],
            ['name' => 'Tere Liye', 'photo' => 'tere.jpg', 'bio' => 'Penulis novel populer dengan karya inspiratif.'],
            ['name' => 'Raditya Dika', 'photo' => 'radit.jpg', 'bio' => 'Penulis dan komedian yang dikenal dengan gaya humoris.'],
            ['name' => 'Dee Lestari', 'photo' => 'dee.jpg', 'bio' => 'Penulis dengan karya sastra dan fiksi ilmiah.'],
            ['name' => 'Fiersa Besari', 'photo' => 'fiersa.jpg', 'bio' => 'Musisi dan penulis buku berisi refleksi kehidupan.'],
        ]);
    }
}
