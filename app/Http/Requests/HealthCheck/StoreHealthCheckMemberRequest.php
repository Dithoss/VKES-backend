<?php

namespace App\Http\Requests\HealthCheck;

use Illuminate\Foundation\Http\FormRequest;

class StoreHealthCheckMemberRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'screening_id'   => 'required|exists:health_screenings,id',
            'patient_name'   => 'required|string|max:255',
            'gender'         => 'required|in:Perempuan,Laki-laki',
            'age_range'      => 'required|in:<35,35-44,45-54,55-64,65',
            'height'         => 'required|integer|min:50|max:250',
            'weight'         => 'required|numeric|min:1|max:300',
            'blood_pressure' => 'required|in:<80,80-85,89-93,94-102,>102',
        ];
    }

     public function messages(): array
    {
        return [
            'screening_id.required'   => 'ID screening wajib diisi.',
            'screening_id.exists'     => 'ID screening tidak ditemukan.',
            'patient_name.required'   => 'Nama pasien wajib diisi.',
            'patient_name.string'     => 'Nama pasien harus berupa teks.',
            'patient_name.max'        => 'Nama pasien maksimal 255 karakter.',
            'gender.required'         => 'Jenis kelamin wajib dipilih.',
            'gender.in'               => 'Jenis kelamin harus Perempuan atau Laki-laki.',
            'age_range.required'      => 'Rentang usia wajib dipilih.',
            'age_range.in'            => 'Rentang usia tidak valid.',
            'height.required'         => 'Tinggi badan wajib diisi.',
            'height.integer'          => 'Tinggi badan harus berupa angka bulat.',
            'height.min'              => 'Tinggi badan minimal 50 cm.',
            'height.max'              => 'Tinggi badan maksimal 250 cm.',
            'weight.required'         => 'Berat badan wajib diisi.',
            'weight.numeric'          => 'Berat badan harus berupa angka.',
            'weight.min'              => 'Berat badan minimal 1 kg.',
            'weight.max'              => 'Berat badan maksimal 300 kg.',
            'blood_pressure.required' => 'Tekanan darah wajib dipilih.',
            'blood_pressure.in'       => 'Tekanan darah tidak valid.',
        ];
    }
}
