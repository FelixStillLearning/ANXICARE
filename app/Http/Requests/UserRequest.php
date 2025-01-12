<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp' => 'required|string|max:15',
            'role' => 'required|in:admin,pasien,psikolog',
        ];

        // Only require password on create
        if ($this->isMethod('post')) {
            $rules['password'] = 'required|min:8|confirmed';
        }

        // For updates, only validate email if it changed
        if ($this->isMethod('put')) {
            $rules['email'] = 'required|email|max:255|unique:users,email,' . $this->user->id;
        }

        return $rules;
    }
}