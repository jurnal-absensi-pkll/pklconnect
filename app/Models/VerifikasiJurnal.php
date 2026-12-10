<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerifikasiJurnal extends Model
{
    protected $table = 'verifikasi_jurnal';

    protected $fillable = [
        'jurnal_id',
        'user_id',
        'tahap',
        'keputusan',
        'catatan',
    ];

    public function jurnal()
    {
        return $this->belongsTo(Jurnal::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
