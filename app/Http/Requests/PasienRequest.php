<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PasienRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_user' => 'required|integer|exists:users,id',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|string|max:100',
            'riwayat_penyakit' => 'nullable|string',
            'tingkat_kecemasan' => 'nullable|in:ringan,sedang,berat',
            'gejala' => 'nullable|string',
            'preferensi_psikolog' => 'nullable|in:pria,wanita,tidak_peduli',
            'status_pernikahan' => 'nullable|in:Belum Menikah,Menikah',
            'pekerjaan' => 'nullable|string|max:100',
            'kontak_darurat' => 'nullable|string|max:15',
            'catatan_psikolog' => 'nullable|string',
            'skor_kesehatan_mental' => 'nullable|integer',
            'terakhir_login' => 'nullable|date',
            'jumlah_sesi' => 'nullable|integer|min:0',
        ];
    }
}