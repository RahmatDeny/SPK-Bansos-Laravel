<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penduduk extends Model
{
    use HasFactory;

    protected $fillable = ['rt_id', 'nama_lengkap', 'nik', 'kk', 'alamat'];

    public function rt()
    {
        return $this->belongsTo(Rt::class);
    }

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class);
    }
}
