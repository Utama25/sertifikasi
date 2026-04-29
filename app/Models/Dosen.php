<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';

    protected $fillable = ['nip', 'nama', 'email', 'jabatan', 'is_pembimbing'];

    protected $casts = ['is_pembimbing' => 'boolean'];

    public function mahasiswaBimbingan()
    {
        return $this->hasMany(Mahasiswa::class, 'dosen_pembimbing_id');
    }

    public function mataKuliah()
    {
        return $this->hasMany(MataKuliah::class);
    }
}
