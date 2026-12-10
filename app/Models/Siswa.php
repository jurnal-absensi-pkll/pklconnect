<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'user_id',
        'nisn',
        'kelas',
        'jurusan',
        'jenis_kelamin',
        'alamat',
        'no_hp',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function penempatan()
    {
        return $this->hasMany(PenempatanPkl::class);
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }

    public function jurnal()
    {
        return $this->hasMany(Jurnal::class);
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class);
    }

    public function laporan()
    {
        return $this->hasMany(Laporan::class);
    }

    public function sertifikat()
    {
        return $this->hasMany(Sertifikat::class);
    }
}
