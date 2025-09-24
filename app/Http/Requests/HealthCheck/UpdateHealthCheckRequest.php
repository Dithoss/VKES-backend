<?php
namespace App\Http\Requests\HealthCheck;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHealthCheckRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'patient_name' => 'sometimes|required|string|max:255',
            'gender' => ['sometimes', 'required', Rule::in(['Perempuan', 'Laki-laki'])],
            'age_range' => ['sometimes', 'required', Rule::in(['<35', '35-44', '45-54', '55-64', '65+'])],
            'height' => 'sometimes|required|integer|min:100|max:250',
            'weight' => 'sometimes|required|numeric|min:20|max:300',
            'blood_pressure' => ['sometimes', 'required', Rule::in(['<80', '80-88', '89-93', '94-102', '>102'])],
            'check_date' => 'sometimes|nullable|date|before_or_equal:today',
            'status' => ['sometimes', Rule::in(['draft', 'in_progress', 'completed', 'reviewed'])],
            'result' => 'sometimes|nullable|string',
            'notes' => 'sometimes|nullable|string|max:1000'
        ];
    }

    public function messages()
    {
        return [
            'patient_name.required' => 'Nama pasien wajib diisi',
            'gender.in' => 'Jenis kelamin tidak valid',
            'age_range.in' => 'Kelompok usia tidak valid',
            'height.min' => 'Tinggi badan minimal 100 cm',
            'height.max' => 'Tinggi badan maksimal 250 cm',
            'weight.min' => 'Berat badan minimal 20 kg',
            'weight.max' => 'Berat badan maksimal 300 kg',
            'blood_pressure.in' => 'Tekanan darah tidak valid',
            'check_date.date' => 'Format tanggal tidak valid',
            'check_date.before_or_equal' => 'Tanggal tidak boleh melebihi hari ini',
            'status.in' => 'Status tidak valid',
            'notes.max' => 'Catatan maksimal 1000 karakter'
        ];
    }
}