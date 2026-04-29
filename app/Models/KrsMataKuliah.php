<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KrsMataKuliah extends Model
{
    protected $table = 'krs_mata_kuliah';

    protected $fillable = ['krs_id', 'mata_kuliah_id', 'dosen_id'];

    public function krs()
    {
        return $this->belongsTo(Krs::class);
    }

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }
}
