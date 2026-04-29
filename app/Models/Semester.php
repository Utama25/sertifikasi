<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    protected $table = 'semester';

    protected $fillable = ['tahun_ajaran', 'semester', 'is_aktif'];

    protected $casts = ['is_aktif' => 'boolean'];

    public function krs()
    {
        return $this->hasMany(Krs::class);
    }

    public function getLabelAttribute(): string
    {
        return 'Semester ' . $this->semester . ' (' . $this->tahun_ajaran . ')';
    }
}
