<?php

namespace App\Http\Requests\Team;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeamRequest extends FormRequest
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
            'images' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'images.image' => 'File yang diunggah harus berupa gambar.',
            'images.mimes' => 'Format gambar harus jpeg, jpg, atau png.',
            'images.max' => 'Ukuran gambar maksimal 2MB.',

            'name.required' => 'Nama wajib diisi.',
            'name.string' => 'Nama harus berupa teks.',
            'name.max' => 'Nama maksimal 255 karakter.',

            'position.required' => 'Jabatan wajib diisi.',
            'position.string' => 'Jabatan harus berupa teks.',
            'position.max' => 'Posisi maksimal 255 karakter.',
        ];
    }
}
