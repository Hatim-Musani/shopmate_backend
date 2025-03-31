<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class HomeSliderRequest extends FormRequest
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
            'display_order' => 'required|numeric|min:1',
        ];

        if(!empty($this->is_scheduled)){
            $rules['scheduled_date'] = 'required';
        }

        if(empty($this->old_image_url)){
            $rules['image_url'] = 'required|image|mimes:jpeg,png,jpg,webp';
        }

        return $rules;
    }

    public function attributes()
    {
        return [
            'image_url' => 'image',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'success' => 'error',
                'message' => 'Validation failed!',
                'errors' => $validator->errors(),
                'data' => [],
                'redirectTo' => '',
            ], 400)
        );
    }
}
