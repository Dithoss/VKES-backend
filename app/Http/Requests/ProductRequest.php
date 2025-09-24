<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'links'       => 'nullable|url',
            'published'   => 'boolean',
        ];

        if ($this->isMethod('put') || $this->isMethod('patch')) {
            $rules['title']       = 'sometimes|string|max:255';
            $rules['description'] = 'sometimes|nullable|string';
            $rules['image']       = 'sometimes|nullable|image|mimes:jpg,jpeg,png|max:2048';
            $rules['links']       = 'sometimes|nullable|url';
            $rules['published']   = 'sometimes|boolean';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'title.required'   => 'Title wajib diisi.',
            'title.string'     => 'Title harus berupa teks.',
            'title.max'        => 'Title maksimal 255 karakter.',

            'description.string' => 'Description harus berupa teks.',

            'image.image'     => 'File harus berupa gambar.',
            'image.mimes'     => 'Gambar hanya boleh berekstensi jpg, jpeg, atau png.',
            'image.max'       => 'Ukuran gambar maksimal 2MB.',

            'links.url'       => 'Links harus berupa URL yang valid.',

            'published.boolean' => 'Published hanya boleh bernilai true atau false.',
        ];
    }
}
