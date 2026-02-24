<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{

    public function run(): void
    {
       DB::table('kategori')->insert([
        ['ket_kategori' => 'Kerusakan'],
        ['ket_kategori' => 'Kelainan'],
        ['ket_kategori' => 'Keamanan'],
        ['ket_kategori' => 'Lainnya'],

       ]);
}
}