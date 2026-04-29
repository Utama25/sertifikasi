<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    protected $table = 'mata_kuliah';

    protected $fillable = ['kode', 'nama', 'sks', 'semester', 'dosen_id'];

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }

    public function krsMataKuliah()
    {
        return $this->hasMany(KrsMataKuliah::class);
    }
}
