<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class CategoryRequest extends FormRequest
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
            'code' => 'required',
            'name' => 'required',
            'display_order' => 'required|numeric|min:1',
            // 'attribute_id' => 'required|array',
        ];

        if ($this->hasFile('icon_image_url')) {
            $rules['icon_image_url'] = 'required|image|mimes:jpeg,png,jpg,webp';
        }

        if ($this->hasFile('image_url')) {
            $rules['image_url'] = 'required|image|mimes:jpeg,png,jpg,webp';
        }

        return $rules;
    }

    public function attributes()
    {
        return [
            'icon_image_url' => 'icon image',
            'image_url' => 'image',
            'name' => 'category name',
            'code' => 'category code',
            'attribute_id' => 'category attribute',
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
