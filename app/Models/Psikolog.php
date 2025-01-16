<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Psikolog extends Model
{
    use HasFactory;

    protected $table = 'psikologs';

    protected $fillable = [
        'id_user',
        'alamat',
        'foto',
        'tanggal_lahir',
        'spesialisasi',
        'pengalaman_tahun',
        'gelar',
        'biaya_konsultasi',
        'status_aktif',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'biaya_konsultasi' => 'decimal:2',
        'status_aktif' => 'boolean'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}