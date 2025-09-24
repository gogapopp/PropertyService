<?php

namespace App\Http\Requests\Property;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateRequest extends FormRequest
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
            'property_type' => 'sometimes|in:apartment,house,land',
            'deal_type' => 'sometimes|in:sale,rent',
            'price' => 'sometimes|numeric|min:0',
            'currency' => 'sometimes|in:RUB,USD,EUR,KZT,TRY,CNY,AED',
            'area' => 'sometimes|numeric|min:0',
            'address' => 'sometimes|string|max:255',
            'latitude' => 'sometimes|numeric|between:-90,90',
            'longitude' => 'sometimes|numeric|between:-180,180',
            'status' => 'sometimes|in:active,inactive',
            'images' => 'sometimes|array|min:1',
            'images.*' => 'required|file|image|mimes:png,jpg,jpeg,webp|max:10240',
            'watermark' => 'sometimes|file|image|mimes:png,jpg,jpeg,webp|max:10240',
            'watermark_position' => 'sometimes|in:top-left,top,top-right,center-left,center,center-right,bottom-left,bottom,bottom-right',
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
