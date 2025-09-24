<?php

namespace App\Http\Requests\ProfileWebsite;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileWebsiteRequest extends FormRequest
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
            'about' => 'sometimes|string|min:150',
            'visi' => 'sometimes|string',
            'misi' => 'sometimes|string',
            'image' => 'sometimes|file|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'about.string' => 'About harus berupa string',
            'about.min' => 'About harus minimal 150 karakter',
            'visi.string' => 'Visi harus berupa string',
            'misi.string' => 'Misi harus berupa string',
            'image.image' => 'File harus berupa gambar',
            'image.max' => 'Image tidak boleh melebihi 2MB',
        ];
    }
}
