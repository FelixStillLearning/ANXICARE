<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Psikolog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'alamat',
        'foto',
        'tanggal_lahir',
        'spesialisasi',
        'pengalaman_tahun',
        'gelar',
        'biaya_konsultasi',
        'status_aktif',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}