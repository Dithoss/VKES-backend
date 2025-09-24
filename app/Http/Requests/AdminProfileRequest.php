<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminProfileRequest extends FormRequest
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
        $userId = $this->user()->id;

        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => [
                'sometimes', 'email',
                Rule::unique('users', 'email')->ignore($userId)
            ],
            'photo' => ['nullable', 'image', 'max:2048'],
            'old_password' => ['sometimes', 'required_with:new_password'],
            'new_password' => ['sometimes', 'required_with:old_password', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.string'   => 'Nama harus berupa teks.',
            'name.max'      => 'Nama maksimal 255 karakter.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email ini sudah digunakan.',
            'photo.image' => 'Foto harus berupa file gambar.',
            'photo.max'   => 'Ukuran foto maksimal 2MB.',
            'old_password.required_with' => 'Password lama wajib diisi jika ingin mengganti password.',
            'new_password.required_with' => 'Password baru wajib diisi jika password lama diberikan.',
            'new_password.min'           => 'Password baru minimal 8 karakter.',
        ];
    }
}
