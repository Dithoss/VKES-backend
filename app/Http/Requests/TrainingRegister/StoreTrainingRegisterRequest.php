<?php

namespace App\Http\Requests\TrainingRegister;

use Illuminate\Foundation\Http\FormRequest;

class StoreTrainingRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'nullable|uuid|exists:users,id',
            'training_id' => 'required|exists:trainings,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'institute' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'position' => 'nullable|in:Mahasiswa,Dosen,Umum',
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.uuid' => 'User ID harus berupa UUID yang valid.',
            'user_id.exists' => 'User tidak ditemukan.',
            'training_id.required' => 'Training wajib dipilih.',
            'training_id.exists' => 'Training tidak ditemukan.',
            'name.required' => 'Nama wajib diisi.',
            'name.string' => 'Nama harus berupa teks.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'institute.string' => 'Institusi harus berupa teks.',
            'institute.max' => 'Institusi maksimal 255 karakter.',
            'phone.string' => 'Nomor telepon harus berupa teks.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'position.in' => 'Posisi hanya boleh Mahasiswa, Dosen, atau Umum.',
        ];
    }
}
