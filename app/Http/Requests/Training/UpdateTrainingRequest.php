<?php

namespace App\Http\Requests\Training;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTrainingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'start_date' => 'sometimes|required|date|before_or_equal:end_date',
            'end_date' => 'sometimes|required|date|after_or_equal:start_date',
            'description' => 'nullable|string',
            'certificate_template' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'photo' => 'nullable|image|max:2048',
            'price_dosen' => 'nullable|numeric',
            'price_mahasiswa' => 'nullable|numeric',
            'price_umum' => 'nullable|numeric',
            'execution_start_time' => 'nullable|date_format:H:i',
            'execution_end_time' => 'nullable|date_format:H:i',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'         => 'Nama pelatihan wajib diisi jika ada.',
            'name.string'           => 'Nama pelatihan harus berupa teks.',
            'name.max'              => 'Nama pelatihan tidak boleh lebih dari 255 karakter.',
            
            'start_date.required'   => 'Tanggal mulai wajib diisi jika ada.',
            'start_date.date'       => 'Tanggal mulai harus berupa tanggal yang valid.',
            'start_date.before_or_equal' => 'Tanggal mulai harus sebelum atau sama dengan tanggal selesai.',
            
            'end_date.required'     => 'Tanggal selesai wajib diisi jika ada.',
            'end_date.date'         => 'Tanggal selesai harus berupa tanggal yang valid.',
            'end_date.after_or_equal'   => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',

            'description.string'    => 'Deskripsi harus berupa teks.',
            
            'certificate_template.image' => 'File harus berupa gambar.',
            'certificate_template.mimes' => 'Format gambar harus jpeg, jpg, png atau gif.',
            'certificate_template.max' => 'Ukuran gambar tidak boleh lebih dari 2MB.',

            'photo.image' => 'File harus berupa gambar.',
            'photo.max' => 'Ukuran gambar tidak boleh lebih dari 2MB.',

            'price_dosen.numeric' => 'Harga untuk dosen harus berupa angka.',
            'price_mahasiswa.numeric' => 'Harga untuk mahasiswa harus berupa angka.',
            'price_umum.numeric' => 'Harga untuk umum harus berupa angka.',

            'execution_start_time.date_format' => 'Format waktu mulai harus HH:mm.',
            'execution_end_time.date_format' => 'Format waktu selesai harus HH:mm.',
        ];
    }
}
