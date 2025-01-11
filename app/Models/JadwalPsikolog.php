<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalPsikolog extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_psikolog',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'kuota',
    ];

    public function psikolog()
    {
        return $this->belongsTo(Psikolog::class, 'id_psikolog');
    }
}