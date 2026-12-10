<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dudi extends Model
{
    protected $table = 'dudi';

    protected $fillable = [
        'user_id',
        'nama_perusahaan',
        'bidang_usaha',
        'alamat',
        'no_hp',
        'penanggung_jawab',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function penempatan()
    {
        return $this->hasMany(PenempatanPkl::class);
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class);
    }
}
