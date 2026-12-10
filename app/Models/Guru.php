<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';

    protected $fillable = [
        'user_id',
        'nip',
        'no_hp',
        'alamat',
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
