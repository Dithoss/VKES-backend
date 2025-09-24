<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitAnswerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'answers' => 'required|array|min:1',
            'answers.*.questionnaire_id' => 'required|exists:questionnaires,id',
            'answers.*.selected_option_id' => 'required|exists:questionnaire_options,id'
        ];
    }

    public function messages(): array
    {
        return [
            'answers.required' => 'Jawaban kuesioner harus diisi',
            'answers.array' => 'Format jawaban tidak valid',
            'answers.min' => 'Minimal harus ada satu jawaban',
            'answers.*.questionnaire_id.required' => 'ID pertanyaan harus diisi',
            'answers.*.questionnaire_id.exists' => 'Pertanyaan tidak ditemukan',
            'answers.*.selected_option_id.required' => 'Pilihan jawaban harus dipilih',
            'answers.*.selected_option_id.exists' => 'Pilihan jawaban tidak valid'
        ];
    }

    public function attributes(): array
    {
        return [
            'answers' => 'jawaban',
            'answers.*.questionnaire_id' => 'ID pertanyaan',
            'answers.*.selected_option_id' => 'pilihan jawaban'
        ];
    }
}