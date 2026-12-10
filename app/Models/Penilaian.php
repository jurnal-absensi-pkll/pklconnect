<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'penilaian';

    protected $fillable = [
        'siswa_id',
        'dudi_id',
        'guru_id',
        'nilai_kedisiplinan',
        'nilai_kerjasama',
        'nilai_keterampilan',
        'nilai_tanggung_jawab',
        'nilai_akhir',
        'catatan',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function dudi()
    {
        return $this->belongsTo(Dudi::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}
