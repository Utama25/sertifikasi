<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Krs extends Model
{
    protected $table = 'krs';

    protected $fillable = ['mahasiswa_id', 'tahun_akademik_id', 'semester', 'status'];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function tahunAkademik()
    {
        return $this->belongsTo(TahunAkademik::class);
    }

    public function krsMataKuliah()
    {
        return $this->hasMany(KrsMataKuliah::class);
    }

    public function mataKuliah()
    {
        return $this->belongsToMany(MataKuliah::class, 'krs_mata_kuliah')
                    ->withPivot('dosen_id')
                    ->withTimestamps();
    }
}
