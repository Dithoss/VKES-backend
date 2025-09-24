<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHealthScreeningRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'sometimes|string|max:20',
            'description' => 'nullable|string|max:300',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

            'questionnaires' => 'sometimes|array|min:1',
            'questionnaires.*.id' => 'nullable|string|exists:questionnaires,id',
            'questionnaires.*.question' => 'required_with:questionnaires|string|max:255',
            'questionnaires.*.order_number' => 'required_with:questionnaires|integer|min:1',
            'questionnaires.*.question_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',

            'questionnaires.*.options' => 'sometimes|array|min:1',
            'questionnaires.*.options.*.id' => 'nullable|string|exists:questionnaire_options,id',
            'questionnaires.*.options.*.option_text' => 'required_with:questionnaires.*.options|string|max:255',
            'questionnaires.*.options.*.points' => 'required_with:questionnaires.*.options|integer|min:0',
            'questionnaires.*.options.*.order_number' => 'required_with:questionnaires.*.options|integer|min:1',
            'questionnaires.*.options.*.option_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:512',
        ];
    }

    public function messages()
    {
        return [
            'questionnaires.*.question.required_with' => 'Pertanyaan harus diisi',
            'questionnaires.*.order_number.required_with' => 'Nomor urut pertanyaan harus diisi',
            'questionnaires.*.options.required_with' => 'Pilihan jawaban harus diisi',
            'questionnaires.*.options.*.option_text.required_with' => 'Teks pilihan jawaban harus diisi',
            'questionnaires.*.options.*.points.required_with' => 'Points jawaban harus diisi',
            'questionnaires.*.options.*.order_number.required_with' => 'Nomor urut pilihan jawaban harus diisi',
        ];
    }
}
