<?php

namespace App\Http\Requests\Questionnaires;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Questionnaire;
class UpdateQuestionnaireRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'question' => 'required|string|max:1000',
            'order_number' => 'nullable|integer|min:1',
            'options' => 'nullable|array|min:2|max:10',
            'options.*.text' => 'required_with:options|string|max:255',
            'options.*.points' => 'required_with:options|integer|min:0|max:100'
        ];
    }

    public function messages()
    {
        return [
            'question.required'     => 'Pertanyaan wajib diisi.',
            'question.string'       => 'Pertanyaan harus berupa teks.',
            'question.max'          => 'Pertanyaan maksimal 1000 karakter.',
            'order_number.integer'  => 'Nomor urut harus berupa angka.',
            'order_number.min'      => 'Nomor urut minimal 1.',
            'options.array'         => 'Opsi jawaban harus berupa array.',
            'options.min'           => 'Minimal harus ada 2 opsi jawaban.',
            'options.max'           => 'Maksimal hanya boleh ada 10 opsi jawaban.',
            'options.*.text.required_with'  => 'Setiap opsi harus memiliki teks.',
            'options.*.text.string'         => 'Teks opsi harus berupa teks.',
            'options.*.text.max'            => 'Teks opsi maksimal 255 karakter.',
            'options.*.points.required_with' => 'Setiap opsi harus memiliki nilai poin.',
            'options.*.points.integer'       => 'Nilai poin harus berupa angka.',
            'options.*.points.min'           => 'Nilai poin minimal 0.',
            'options.*.points.max'           => 'Nilai poin maksimal 100.',
        ];
    }
}
