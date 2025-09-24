<?php

namespace App\Http\Requests\ProfileWebsite;

use Illuminate\Foundation\Http\FormRequest;

class StoreProfileWebsiteRequest extends FormRequest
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
            'about' => 'required|string|min:150',
            'visi' => 'required|string',
            'misi' => 'required|string',
            'image' => 'required|file|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }

    public function messages(): array {
        return [
            'about.required' => 'About wajib diisi',
            'about.string' => 'About harus berupa string',
            'about.min' => 'About harus minimal 150 karakter',
            'visi.required' => 'Visi wajib diisi',
            'visi.string' => 'Visi harus berupa string',
            'misi.required' => 'Misi wajib diisi',
            'misi.string' => 'Misi harus berupa string',
            'image.required' => 'Image wajib diisi',
            'image.image' => 'File harus berupa gambar',
            'image.max' => 'Image tidak boleh melebihi 2MB',
        ];
    }
}
