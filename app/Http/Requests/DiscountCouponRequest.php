<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class DiscountCouponRequest extends FormRequest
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
            'title' => 'required',
            // 'display_order' => 'required|numeric|min:1',
            'code' => 'required',
            'code' => 'required|unique:discount_coupons,code',
            'description' => 'required',
            'min_amount' => 'required|numeric|min:0',
            'coupon_type' => 'required|in:price,percentage',
            'discount' => 'required|numeric|min:0'
        ];

        if($this->ID>0){
            $rules['code'] = $rules['code'].','.$this->ID;
        }

        if(isset($this->is_limited_time) && $this->is_limited_time == 1){
            $rules['start_date'] = 'required|date';
            $rules['end_date'] = 'required|date';
        }

        return $rules;
    }

    public function attributes()
    {
        return [
            'title' => 'coupon title',
            'code' => 'coupon code',
            'description' => 'coupon description',
            'start_date' => 'offer start date',
            'end_date' => 'offer end date',
            'min_amount' => 'minimum order amount',
            'coupon_type' => 'coupon type',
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
