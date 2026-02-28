<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'penilaians';

    protected $fillable = [
        'user_id',
        'kelas_id',
        'tanggal_penilaian',
        'total_skor',
        'catatan',
        'foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function detail()
    {
        return $this->hasMany(DetailPenilaian::class);
    }
}
