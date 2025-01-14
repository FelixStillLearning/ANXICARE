<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KonsultasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_psikolog' => 'required|exists:psikologs,id',
            'id_pasien' => 'required|exists:pasiens,id',
            'tanggal_konsultasi' => 'required|date',
            'status_konsultasi' => 'required|in:terjadwal,berlangsung,selesai,dibatalkan',
            'keluhan_awal' => 'nullable|string',
            'durasi' => 'required|integer',
        ];
    }
}