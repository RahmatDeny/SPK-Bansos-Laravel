<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Rt;
use App\Models\Penduduk;
use App\Models\Kriteria;
use App\Models\SubKriteria;
use App\Models\Penilaian;

class DataMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Buat Data RT
        $rt = Rt::create(['nomor_rt' => '001', 'ketua_rt' => 'Ketua RT 01']);

        // 2. Buat Data Penduduk (Alternatif)
        $pendudukData = [
            ['nama_lengkap' => 'Bapak Budi', 'nik' => '1111111111111111', 'kk' => '2222222222222222', 'alamat' => 'Alamat Bapak Budi', 'rt_id' => $rt->id],
            ['nama_lengkap' => 'Ibu Siti', 'nik' => '3333333333333333', 'kk' => '4444444444444444', 'alamat' => 'Alamat Ibu Siti', 'rt_id' => $rt->id],
            ['nama_lengkap' => 'Bapak Karto', 'nik' => '5555555555555555', 'kk' => '6666666666666666', 'alamat' => 'Alamat Bapak Karto', 'rt_id' => $rt->id],
        ];
        foreach ($pendudukData as $data) {
            Penduduk::create($data);
        }

        // 3. Buat Data Kriteria dan Sub Kriteria
        $kriteria1 = Kriteria::create(['nama_kriteria' => 'Penghasilan per Bulan', 'bobot' => 0.4, 'sifat' => 'cost', 'tipe' => 'fuzzy_linear', 'batas_bawah' => 500000, 'batas_atas' => 2000000]);
        $kriteria2 = Kriteria::create(['nama_kriteria' => 'Jumlah Tanggungan', 'bobot' => 0.3, 'sifat' => 'benefit', 'tipe' => 'fuzzy_linear', 'batas_bawah' => 1, 'batas_atas' => 5]);
        $kriteria3 = Kriteria::create(['nama_kriteria' => 'Pekerjaan', 'bobot' => 0.2, 'sifat' => 'cost', 'tipe' => 'skor_bobot']);
        SubKriteria::create(['kriteria_id' => $kriteria3->id, 'nama_sub' => 'Buruh Harian / Tidak Tetap', 'skor' => 1.0]);
        SubKriteria::create(['kriteria_id' => $kriteria3->id, 'nama_sub' => 'Wiraswasta Kecil', 'skor' => 0.6]);
        SubKriteria::create(['kriteria_id' => $kriteria3->id, 'nama_sub' => 'Karyawan Tetap', 'skor' => 0.2]);
        $kriteria4 = Kriteria::create(['nama_kriteria' => 'Keikutsertaan Program Pemerintah Lain', 'bobot' => 0.1, 'sifat' => 'cost', 'tipe' => 'skor_bobot']);
        SubKriteria::create(['kriteria_id' => $kriteria4->id, 'nama_sub' => 'Tidak Ada (0 program)', 'skor' => 1.0]);
        SubKriteria::create(['kriteria_id' => $kriteria4->id, 'nama_sub' => '1 Program', 'skor' => 0.5]);
        SubKriteria::create(['kriteria_id' => $kriteria4->id, 'nama_sub' => '2 atau lebih program', 'skor' => 0.0]);

        // 4. Buat Data Penilaian
        $penilaianData = [
            'Bapak Budi' => [
                'Penghasilan per Bulan' => 700000,
                'Jumlah Tanggungan' => 5,
                'Pekerjaan' => 'Buruh Harian / Tidak Tetap',
                'Keikutsertaan Program Pemerintah Lain' => 'Tidak Ada (0 program)',
            ],
            'Ibu Siti' => [
                'Penghasilan per Bulan' => 1200000,
                'Jumlah Tanggungan' => 3,
                'Pekerjaan' => 'Wiraswasta Kecil',
                'Keikutsertaan Program Pemerintah Lain' => '1 Program',
            ],
            'Bapak Karto' => [
                'Penghasilan per Bulan' => 1800000,
                'Jumlah Tanggungan' => 2,
                'Pekerjaan' => 'Karyawan Tetap',
                'Keikutsertaan Program Pemerintah Lain' => '2 atau lebih program',
            ],
        ];

        foreach ($penilaianData as $namaPenduduk => $penilaians) {
            $penduduk = Penduduk::where('nama_lengkap', $namaPenduduk)->first();
            foreach ($penilaians as $namaKriteria => $nilai) {
                $kriteria = Kriteria::where('nama_kriteria', $namaKriteria)->first();
                $nilaiUntukDisimpan = $nilai;
                if ($kriteria->tipe == 'skor_bobot') {
                    $subKriteria = SubKriteria::where('kriteria_id', $kriteria->id)->where('nama_sub', $nilai)->first();
                    $nilaiUntukDisimpan = $subKriteria->id;
                }
                Penilaian::create([
                    'penduduk_id' => $penduduk->id,
                    'kriteria_id' => $kriteria->id,
                    'nilai' => $nilaiUntukDisimpan,
                ]);
            }
        }
    }
}