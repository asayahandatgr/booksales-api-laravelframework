<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('genres')->insert([
            ['name' => 'Fiksi', 'description' => 'Buku bergenre fiksi dan cerita imajinatif.'],
            ['name' => 'Non-Fiksi', 'description' => 'Buku berdasarkan fakta dan kejadian nyata.'],
            ['name' => 'Teknologi', 'description' => 'Buku seputar teknologi dan perkembangan digital.'],
            ['name' => 'Pendidikan', 'description' => 'Buku yang mendukung proses belajar mengajar.'],
            ['name' => 'Motivasi', 'description' => 'Buku yang memberikan inspirasi hidup.'],
        ]);
    }
}
