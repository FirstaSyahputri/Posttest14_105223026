<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    /**
     * Jalankan seeders database.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'name' => 'Alat Praktikum Kimia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Alat Praktikum Fisika',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Komponen Elektronika',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bahan Habis Pakai',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
