<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_user', // pastikan ini sesuai dengan kolom di database
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'foto',
        'riwayat_penyakit',
        'tingkat_kecemasan',
        'gejala',
        'preferensi_psikolog',
        'status_pernikahan',
        'pekerjaan',
        'kontak_darurat',
        'catatan_psikolog',
        'skor_kesehatan_mental',
        'terakhir_login',
        'jumlah_sesi',
    ];

    // Relasi dengan model User
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user'); // pastikan kolom foreign key sesuai
    }

    public function jurnal()
    {
        return $this->hasOne(Jurnal::class, 'id_pasien');
    }
}