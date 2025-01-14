<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PsikologRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_user' => 'required|exists:users,id',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|string|max:100',
            'tanggal_lahir' => 'required|date',
            'spesialisasi' => 'nullable|string|max:100',
            'pengalaman_tahun' => 'nullable|integer',
            'gelar' => 'nullable|string|max:100',
            'biaya_konsultasi' => 'nullable|numeric',
            'status_aktif' => 'required|boolean',
        ];
    }
}