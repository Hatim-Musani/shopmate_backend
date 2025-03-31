<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ProductRequest extends FormRequest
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
            'name' => 'required',
            'default_price' => 'required',
            'display_order' => 'required',
            'short_description' => 'required',
            'description' => 'required',
            'product_details' => 'required',
            'category_id' => 'required',
            'weight' => ['required', 'numeric', 'min:0.01'],
            'weight_mou' => 'required|in:GMS,KGS',
            'gst_per' => 'required',
            'hsncode' => 'required',
        ];

        return $rules;
    }

    public function attributes()
    {
        return [
            'name' => 'product name',
            'hsncode'=> 'HSN Code'
        ];
    }

    public function messages()
    {
        return [
            'category_id.required' => 'Please select category.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        $message = 'Validation failed!';
        if($validator->errors()->first() == 'Please select category.'){
            $message = $validator->errors()->first();
        }
        throw new HttpResponseException(
            response()->json([
                'success' => 'error',
                'message' => $message,
                'errors' => $validator->errors(),
                'data' => [],
                'redirectTo' => '',
            ], 400)
        );
    }
}
