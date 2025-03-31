<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UserAddressRequest extends FormRequest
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
        $rules = [
            'first_name' => 'required',
            'last_name' => 'required',
            'address_line1' => 'required',
            'mobile_no' => 'required|between:10,10',
            'city' => 'required',
            'postal_code' => 'required|between:6,6',
        ];

        return $rules;
    }

    public function attributes()
    {
        return [
            'address_line1' => 'address',
            'state_id' => 'state',
            'mobile_no' => 'mobile number'
        ];
    }


    public function messages()
    {
        return [
            'mobile_no.between' => 'The mobile number field must be 10 digit.',
            'postal_code.between' => 'The postal code field must be 6 digit.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()->first()
            ], 422)
        );
    }
}
