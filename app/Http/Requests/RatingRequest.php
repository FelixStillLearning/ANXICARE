<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RatingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_konsultasi' => 'required|exists:konsultasis,id',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string',
        ];
    }
}