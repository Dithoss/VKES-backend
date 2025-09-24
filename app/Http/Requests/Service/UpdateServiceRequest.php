<?php

namespace App\Http\Requests\Service;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {

        return [
            'title' => [
                'sometimes',
                'string',
                'max:255',
            ],
            'description' => 'nullable|string|max:2000',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:2048',
            'published' => 'sometimes|boolean',

            'informations' => 'sometimes|array',
            'informations.*.id' => 'sometimes|uuid|exists:service_information,id',
            'informations.*.question' => 'required_with:informations|string|max:500',
            'informations.*.answer' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'title.max' => 'Title tidak boleh lebih dari 255 karakter.',
            'title.unique' => 'Title sudah ada.',
            'description.max' => 'Description tidak boleh lebih dari 2000 karakter.',
            'image.mimes' => 'Image harus berupa file dengan tipe: jpeg, png, jpg, webp.',
            'image.max' => 'Ukuran image maksimal 2MB.',
            'published.boolean' => 'Published harus berupa boolean.',
            'informations.*.id.exists' => 'Informasi yang dipilih tidak ditemukan.',
            'informations.*.question.required_with' => 'Setiap informasi harus punya pertanyaan.',
        ];
    }

    protected function prepareForValidation()
    {
        if ($this->has('informations') && is_array($this->informations)) {
            $infos = array_values(array_filter($this->informations, function ($i) {
                return isset($i['question']) && trim($i['question']) !== '';
            }));
            $this->merge(['informations' => $infos]);
        }
    }
}
