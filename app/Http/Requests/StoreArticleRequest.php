<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreArticleRequest extends FormRequest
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
            'title' => 'required|string|max:50',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'image' =>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'published' => 'sometimes|boolean'
        ];

    }
   public function messages(): array
    {
    return [
        'title.required' => 'Judul wajib diisi.',
        'title.string'   => 'Judul harus berupa teks.',
        'title.max'      => 'Judul maksimal 50 karakter.',

        'category_id.required' => 'Kategori perlu diisi.',
        'category_id.exists'   => 'Kategori tidak ditemukan.',

        'image.image' => 'File harus berupa gambar.',
        'image.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
        'image.max'   => 'Ukuran gambar maksimal 2MB.',

        'published.boolean' => 'Nilai published harus berupa boolean.',
    ];
    }

}
