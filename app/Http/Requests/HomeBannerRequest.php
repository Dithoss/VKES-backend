<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HomeBannerRequest extends FormRequest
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
            'sorting_number' => [
                'sometimes',
                'integer',
                'min:1',
                Rule::unique('home_banners', 'sorting_number')
                    ->where(fn($query) => $query->where('is_active', true))
                    ->ignore($this->homeBanner?->id),
            ],
            'banner' => 'sometimes|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'boolean',
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'banner.image' => 'File banner harus berupa gambar.',
            'banner.mimes' => 'Format banner hanya boleh jpg, jpeg, png, atau webp.',
            'banner.max' => 'Ukuran banner maksimal 2MB.',

            'sorting_number.integer' => 'Nomor urut harus berupa angka.',
            'sorting_number.min' => 'Nomor urut minimal 1.',
            'sorting_number.unique' => 'Nomor urut sudah dipakai dengan status aktif true',

            'is_active.boolean' => 'Status aktif harus berupa true/false.',

            'title.string' => 'Judul harus berupa teks.',
            'title.max' => 'Judul maksimal 255 karakter.',

            'description.string' => 'Deskripsi harus berupa teks.',
        ];
    }
}
