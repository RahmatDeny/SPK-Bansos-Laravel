<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    use HasFactory;

    protected $fillable = ['nama_kriteria', 'bobot', 'sifat', 'tipe', 'batas_bawah', 'batas_atas'];

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class);
    }

    public function subKriterias()
    {
        return $this->hasMany(SubKriteria::class);
    }
}
