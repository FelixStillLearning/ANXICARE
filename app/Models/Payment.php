<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_konsultasi',
        'nomor_invoice',
        'metode_pembayaran',
        'jumlah_bayar',
        'status_bayar',
        'tanggal_bayar',
        'bukti_pembayaran',
    ];

    public function konsultasi()
    {
        return $this->belongsTo(Konsultasi::class, 'id_konsultasi');
    }
}