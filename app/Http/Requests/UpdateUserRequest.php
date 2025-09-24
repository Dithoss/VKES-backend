<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rules\Password;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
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
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users',
            'role' => 'sometimes|string|in:Admin,Mahasiswa,Karyawan',
            'password' => ['nullable', Password::min(8)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.string' => 'Name harus berupa teks',
            'name.max' => 'Nama terlalu panjang',
            'email.email' => 'Email tidak valid',
            'email.unique' => 'Email telah digunakan',
            'role.in' => 'Role hanya bisa Admin, Mahasiswa atau Karyawan',
            'password.confirmed' => 'Password tidak sama',
            'password.min' => 'Password minimal 8 karakter',
        ];
    }
}
