<?php

namespace App\Imports;

use App\Models\Penduduk;
use App\Models\Rt;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class PendudukImport implements ToModel, WithHeadingRow, WithValidation
{
    private $rts;

    public function __construct()
    {
        // Cache data RT untuk menghindari query berulang di dalam loop
        $this->rts = Rt::all()->keyBy('nomor_rt');
    }

    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        $rt = $this->rts->get($row['nomor_rt']);

        // Jika RT ditemukan, buat data penduduk baru
        if ($rt) {
            return new Penduduk([
                'nama_lengkap' => $row['nama_lengkap'],
                'nik'          => $row['nik'],
                'kk'           => $row['kk'],
                'alamat'       => $row['alamat'],
                'rt_id'        => $rt->id,
            ]);
        }

        // Jika RT tidak ditemukan, lewati baris ini
        return null;
    }

    /**
     * Aturan validasi untuk setiap baris di file Excel.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|string|digits:16|unique:penduduks,nik',
            'kk' => 'required|string|digits:16',
            'alamat' => 'required|string',
            'nomor_rt' => 'required|exists:rts,nomor_rt',
        ];
    }

    /**
     * Pesan kustom untuk validasi.
     *
     * @return array
     */
    public function customValidationMessages()
    {
        return [
            'nik.unique' => 'NIK pada baris :row sudah terdaftar di sistem.',
            'nomor_rt.exists' => 'Nomor RT pada baris :row tidak ditemukan di sistem.',
        ];
    }
}
