<?php

namespace App\Http\Requests\Questionnaires;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Questionnaire;

class StoreQuestionnaireRequest extends FormRequest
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
            'options' => 'required|array|min:2|max:5',
            'options.*.text' => 'required|string|max:255',
            'options.*.points' => 'required|integer|min:0|max:100'
        ];
    }

    public function messages()
    {
        return [
            'question.required' => 'Pertanyaan wajib diisi',
            'options.required' => 'Minimal harus ada 2 pilihan jawaban',
            'options.min' => 'Minimal harus ada 2 pilihan jawaban',
            'options.max' => 'Maksimal 15 pilihan jawaban',
            'options.*.text.required' => 'Teks pilihan jawaban wajib diisi',
            'options.*.points.required' => 'Poin untuk setiap pilihan wajib diisi',
            'options.*.points.min' => 'Poin tidak boleh kurang dari 0',
            'options.*.points.max' => 'Poin tidak boleh lebih dari 100'
        ];
    }
}
