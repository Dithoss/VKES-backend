<?php
namespace App\Http\Requests\HealthCheck;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreHealthCheckRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'screening_id' => 'required|exists:health_screenings,id',
            'patient_name' => 'required|string|max:255',
            'gender' => ['required', Rule::in(['Perempuan', 'Laki-laki'])],
            'age_range' => ['required', Rule::in(['<35', '35-44', '45-54', '55-64', '65+'])],
            'height' => 'required|integer|min:100|max:250', 
            'weight' => 'required|numeric|min:20|max:300', 
            'blood_pressure' => ['required', Rule::in(['<80', '80-88', '89-93', '94-102', '>102'])],
            'check_date' => 'nullable|date|before_or_equal:today',
            'notes' => 'nullable|string|max:1000'
        ];
    }

    public function messages()
    {
        return [
            'screening_id.required' => 'Pilih jenis screening kesehatan',
            'screening_id.exists' => 'Jenis screening tidak valid',
            'patient_name.required' => 'Nama pasien wajib diisi',
            'patient_name.max' => 'Nama pasien maksimal 255 karakter',
            'gender.required' => 'Jenis kelamin wajib dipilih',
            'gender.in' => 'Jenis kelamin tidak valid',
            'age_range.required' => 'Kelompok usia wajib dipilih',
            'age_range.in' => 'Kelompok usia tidak valid',
            'height.required' => 'Tinggi badan wajib diisi',
            'height.integer' => 'Tinggi badan harus berupa angka',
            'height.min' => 'Tinggi badan minimal 100 cm',
            'height.max' => 'Tinggi badan maksimal 250 cm',
            'weight.required' => 'Berat badan wajib diisi',
            'weight.numeric' => 'Berat badan harus berupa angka',
            'weight.min' => 'Berat badan minimal 20 kg',
            'weight.max' => 'Berat badan maksimal 300 kg',
            'blood_pressure.required' => 'Tekanan darah wajib dipilih',
            'blood_pressure.in' => 'Tekanan darah tidak valid',
            'check_date.date' => 'Format tanggal tidak valid',
            'check_date.before_or_equal' => 'Tanggal pemeriksaan tidak boleh melebihi hari ini',
            'notes.max' => 'Catatan maksimal 1000 karakter'
        ];
    }

    protected function prepareForValidation()
    {
        if (!$this->has('check_date') || !$this->check_date) {
            $this->merge([
                'check_date' => now()->toDateString()
            ]);
        }
    }
}
