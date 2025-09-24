<?php

namespace App\Http\Requests;

use App\Helpers\ResponseHelper;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class TransactionRequest extends FormRequest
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
            'method' => 'required|string',
            'amount' => 'required|numeric|min:1',
            'training_register_id' => 'required|uuid|exists:training_register,id',
        ];
    }

    public function messages()
    {
        return [
            'method.required'   => 'Metode pembayaran harus dipilih.',
            'method.string'     => 'Metode pembayaran harus berupa teks.',

            'amount.required'   => 'Jumlah pembayaran harus diisi.',
            'amount.numeric'    => 'Jumlah pembayaran harus berupa angka.',
            'amount.min'        => 'Jumlah pembayaran minimal Rp1.',

            'training-register_id.required' => 'Training register harus diisi',
            'training_register_id.uuid'  => 'ID training register harus berupa UUID yang valid.',
            'training_register_id.exists' => 'Training register yang dipilih tidak valid.',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        return ResponseHelper::error($validator->errors(), trans('alert.validation_errors'));
    }
}
