<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('category') ?? $this->route('id');

        return [
            'name' => ['sometimes','required','string','max:191', Rule::unique('categories','name')->ignore($id)],
            'description' => 'nullable|string',
        ];
    }
    public function messages():array{
        return [
            'name.required'=> 'Nama kategori wajib diisi.',
            'name.string'=> 'Nama kategori harus berupa teks.',
            'name.max'=> 'Nama kategori maksimal 191 karakter.',
            'name.unique'=> 'Nama kategori sudah digunakan.',


        ];
    }

    
}