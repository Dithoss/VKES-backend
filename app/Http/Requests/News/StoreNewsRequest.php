<?php

namespace App\Http\Requests\News;

use Illuminate\Foundation\Http\FormRequest;

class StoreNewsRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required|uuid|exists:categories,id'
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul harus diisi!',
            'title.string' => 'Judul harus berupa teks!',
            'title.max' => 'Judul terlalu panjang!',

            'description.string' => 'Deskripsi harus berupa teks!',

            'image.image' => 'File harus berupa gambar!',
            'image.mimes' => 'Format gambar harus jpeg, jpg, png atau gif!',
            'image.max' => 'Ukuran gambar tidak boleh lebih dari 2MB!',

            'category_id.required' => 'Kategori tidak boleh kosong!',
            'category_id.exists' => 'Kategori tidak ada!'
        ];
    }
}
