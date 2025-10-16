<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rt extends Model
{
    use HasFactory;

    protected $fillable = ['nomor_rt', 'ketua_rt'];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_rt');
    }

    public function penduduks()
    {
        return $this->hasMany(Penduduk::class);
    }
}
