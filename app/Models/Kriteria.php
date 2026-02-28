<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $table = 'kriterias';

    protected $fillable = [
        'nama_kriteria',
        'bobot',
        'is_active',
    ];

    public function detail()
    {
        return $this->hasMany(DetailPenilaian::class);
    }
}
