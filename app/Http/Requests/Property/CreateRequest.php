<?php

namespace App\Http\Requests\Property;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class CreateRequest extends FormRequest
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
            'property_type' => 'required|in:apartment,house,land',
            'deal_type' => 'required|in:sale,rent',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|in:RUB,USD,EUR,KZT,TRY,CNY,AED',
            'area' => 'required|numeric|min:0',
            'address' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'images' => 'sometimes|array|min:1',
            'images.*' => 'required|file|image|mimes:png,jpg,jpeg,webp|max:10240',
            'watermark' => 'sometimes|file|image|mimes:png,jpg,jpeg,webp|max:10240',
            'watermark_position' => 'sometimes|in:center,top-left,top-center,top-right,middle-left,middle-right,bottom-left,bottom-center,bottom-right',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'message' => 'validation failed',
                'errors' => $validator->errors()
            ], 400)
        );
    }
}
