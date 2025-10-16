<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Rt;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Buat Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('1'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Cari RT 001 yang akan dibuat oleh DataMasterSeeder
        $rt001 = Rt::where('nomor_rt', '001')->first();

        // Buat Perangkat Desa dan tugaskan ke RT 001
        if ($rt001) {
            $perangkat = User::create([
                'name' => 'Perangkat Desa RT 01',
                'email' => 'perangkat@gmail.com',
                'password' => Hash::make('1'),
                'role' => 'perangkat_desa',
                'email_verified_at' => now(),
            ]);
            $perangkat->rts()->attach($rt001->id);
        }
    }
}