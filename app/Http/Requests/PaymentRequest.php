<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_konsultasi' => 'required|exists:konsultasis,id',
            'nomor_invoice' => 'required|string|max:50|unique:payments,nomor_invoice',
            'metode_pembayaran' => 'required|string|max:50',
            'jumlah_bayar' => 'required|numeric|min:0',
            'status_bayar' => 'required|in:pending,sukses,gagal,refund',
            'tanggal_bayar' => 'required|date',
            'bukti_pembayaran' => 'nullable|string|max:255',
        ];
    }
}