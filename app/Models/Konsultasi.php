<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_psikolog',
        'id_pasien',
        'tanggal_konsultasi',
        'status_konsultasi',
        'keluhan_awal',
        'durasi',
    ];

    public function psikolog()
    {
        return $this->belongsTo(Psikolog::class, 'id_psikolog');
    }

    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'id_pasien');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'id_konsultasi');
    }

}