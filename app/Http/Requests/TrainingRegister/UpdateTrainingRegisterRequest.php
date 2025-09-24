<?php

namespace App\Http\Requests\TrainingRegister;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTrainingRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'nullable|uuid|exists:users,id',
            'training_id' => 'nullable|uuid|exists:trainings,id',
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|max:255',
            'institute' => 'sometimes|nullable|string|max:255',
            'phone' => 'sometimes|nullable|string|max:20',
            'position' => 'sometimes|nullable|in:Mahasiswa,Dosen,Umum',
            'status' => 'sometimes|string|in:pending,lunas,dibatalkan',
            'payment_date' => 'sometimes|nullable|date',
            'payment_type' => 'sometimes|nullable|string|max:50',
            'payment_method' => 'sometimes|nullable|string|max:50',
            'transaction_id' => 'sometimes|nullable|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.uuid' => 'Format user_id harus UUID yang valid.',
            'user_id.exists' => 'User tidak ditemukan.',
            'training_id.uuid' => 'Format training_id harus UUID yang valid.',
            'training_id.exists' => 'Training tidak ditemukan.',
            'name.string' => 'Nama harus berupa teks.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'phone.string' => 'Nomor telepon harus berupa teks.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'position.in' => 'Posisi harus salah satu dari: Mahasiswa, Dosen, Umum.',
            'status.in' => 'Status harus salah satu dari: pending, lunas, dibatalkan',
            'payment_date.date' => 'Tanggal pembayaran harus berupa format tanggal yang valid.',
            'payment_type.max' => 'Jenis pembayaran maksimal 50 karakter.',
            'payment_method.max' => 'Metode pembayaran maksimal 50 karakter.',
            'transaction_id.max' => 'ID transaksi maksimal 100 karakter.',
        ];
    }
}
