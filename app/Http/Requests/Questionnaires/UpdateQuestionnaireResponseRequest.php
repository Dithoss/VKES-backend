<?php

namespace App\Http\Requests\Questionnaires;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\QuestionnaireResponse;
class UpdateQuestionnaireResponseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'respondent_name' => 'sometimes|string|max:255',
            'respondent_email' => 'sometimes|nullable|email|max:255',
            'respondent_phone' => 'sometimes|nullable|string|max:20',
            'age' => 'sometimes|nullable|integer|min:1|max:120',
            'gender' => 'sometimes|nullable|in:' . implode(',', array_keys(QuestionnaireResponse::getGenders())),
            'status' => 'sometimes|in:' . implode(',', array_keys(QuestionnaireResponse::getStatuses())),
            'result_summary' => 'sometimes|nullable|string',
            'personality_type' => 'sometimes|nullable|string|max:10',
        ];
    }

    public function messages(): array
    {
        return [
            'respondent_name.max' => 'Nama responden maksimal 255 karakter',
            'respondent_email.email' => 'Format email tidak valid',
            'age.min' => 'Umur minimal 1 tahun',
            'age.max' => 'Umur maksimal 120 tahun',
            'gender.in' => 'Jenis kelamin tidak valid',
        ];
    }
}