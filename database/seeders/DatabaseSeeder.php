<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Nonaktifkan foreign key check untuk menghindari error saat truncate
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Kosongkan tabel-tabel dalam urutan terbalik dari relasi
        DB::table('penilaians')->truncate();
        DB::table('sub_kriterias')->truncate();
        DB::table('kriterias')->truncate();
        DB::table('penduduks')->truncate();
        DB::table('user_rt')->truncate();
        DB::table('users')->truncate();
        DB::table('rts')->truncate();

        // Aktifkan kembali foreign key check
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Panggil seeder dalam urutan yang benar
        $this->call([
            DataMasterSeeder::class, // Jalankan ini dulu untuk membuat RT
            UserSeeder::class,       // Baru jalankan ini untuk menugaskan user ke RT
        ]);
    }
}
