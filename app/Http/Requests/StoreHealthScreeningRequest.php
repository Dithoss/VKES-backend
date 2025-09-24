<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHealthScreeningRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            // Basic health screening fields
            'name' => 'required|string|max:20',
            'description' => 'nullable|string|max:300',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            
            // Questionnaires array validation
            'questionnaires' => 'required|array|min:1',
            'questionnaires.*.question' => 'required|string|max:255',
            'questionnaires.*.order_number' => 'required|integer|min:1',
            'questionnaires.*.question_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
            
            // Options validation
            'questionnaires.*.options' => 'required|array|min:1',
            'questionnaires.*.options.*.option_text' => 'required|string|max:255',
            'questionnaires.*.options.*.points' => 'required|integer|min:0',
            'questionnaires.*.options.*.order_number' => 'required|integer|min:1',
            'questionnaires.*.options.*.option_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:512',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Nama pemeriksaan harus diisi',
            'name.unique' => 'Nama pemeriksaan sudah digunakan',
            'name.max' => 'Nama pemeriksaan maksimal 20 karakter',
            'description.max' => 'Deskripsi maksimal 300 karakter',
            'image_file.image' => 'File harus berupa gambar',
            'image_file.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'image_file.max' => 'Ukuran gambar maksimal 2MB',
            
            'questionnaires.required' => 'Daftar pertanyaan harus diisi',
            'questionnaires.min' => 'Minimal harus ada 1 pertanyaan',
            'questionnaires.*.question.required' => 'Pertanyaan harus diisi',
            'questionnaires.*.question.max' => 'Pertanyaan maksimal 255 karakter',
            'questionnaires.*.order_number.required' => 'Nomor urut pertanyaan harus diisi',
            'questionnaires.*.order_number.integer' => 'Nomor urut harus berupa angka',
            'questionnaires.*.order_number.min' => 'Nomor urut minimal 1',
            'questionnaires.*.question_image.image' => 'File pertanyaan harus berupa gambar',
            'questionnaires.*.question_image.mimes' => 'Format gambar pertanyaan harus jpeg, png, jpg, atau gif',
            'questionnaires.*.question_image.max' => 'Ukuran gambar pertanyaan maksimal 1MB',
            
            'questionnaires.*.options.required' => 'Pilihan jawaban harus diisi',
            'questionnaires.*.options.min' => 'Minimal harus ada 1 pilihan jawaban',
            'questionnaires.*.options.*.option_text.required' => 'Teks pilihan jawaban harus diisi',
            'questionnaires.*.options.*.option_text.max' => 'Teks pilihan jawaban maksimal 255 karakter',
            'questionnaires.*.options.*.points.required' => 'Points jawaban harus diisi',
            'questionnaires.*.options.*.points.integer' => 'Points harus berupa angka',
            'questionnaires.*.options.*.points.min' => 'Points minimal 0',
            'questionnaires.*.options.*.order_number.required' => 'Nomor urut pilihan jawaban harus diisi',
            'questionnaires.*.options.*.order_number.integer' => 'Nomor urut pilihan jawaban harus berupa angka',
            'questionnaires.*.options.*.order_number.min' => 'Nomor urut pilihan jawaban minimal 1',
            'questionnaires.*.options.*.option_image.image' => 'File pilihan jawaban harus berupa gambar',
            'questionnaires.*.options.*.option_image.mimes' => 'Format gambar pilihan jawaban harus jpeg, png, jpg, atau gif',
            'questionnaires.*.options.*.option_image.max' => 'Ukuran gambar pilihan jawaban maksimal 512KB',
        ];
    }
}