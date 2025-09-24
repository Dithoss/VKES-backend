<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone_number' => 'required|string|max:20',
            'message' => 'required|string'
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Nama tidak boleh kosong',
            'full_name.string' => 'Nama harus berupa teks',
            'full_name.max' => 'Nama terlalu panjang',

            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Format email tidak valid',
            'email.max' => 'Email terlalu panjang',

            'phone_number.required' => 'Nomor telepon tidak boleh kosong',
            'phone_number.string' => 'Nomor telepon harus berupa teks',
            'phone_number.max' => 'Nomor telepon terlalu panjang',

            'message.required' => 'Pesan tidak boleh kosong',
            'message.string' => 'Pesan harus berupa teks'
        ];
    }
}
