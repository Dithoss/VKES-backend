<?php
namespace App\Http\Requests\Questionnaires;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\QuestionnaireResponse;

class StoreQuestionnaireResponseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'questionnaire_id' => 'required|exists:questionnaires,id',
            'respondent_name' => 'required|string|max:255',
            'respondent_email' => 'nullable|email|max:255',
            'respondent_phone' => 'nullable|string|max:20',
            'age' => 'nullable|integer|min:1|max:120',
            'gender' => 'nullable|in:' . implode(',', array_keys(QuestionnaireResponse::getGenders())),
            'status' => 'in:' . implode(',', array_keys(QuestionnaireResponse::getStatuses())),
        ];
    }

    public function messages(): array
    {
        return [
            'questionnaire_id.required' => 'Kuesioner wajib dipilih',
            'questionnaire_id.exists' => 'Kuesioner tidak ditemukan',
            'respondent_name.required' => 'Nama responden wajib diisi',
            'respondent_name.max' => 'Nama responden maksimal 255 karakter',
            'respondent_email.email' => 'Format email tidak valid',
            'age.min' => 'Umur minimal 1 tahun',
            'age.max' => 'Umur maksimal 120 tahun',
            'gender.in' => 'Jenis kelamin tidak valid',
        ];
    }
}