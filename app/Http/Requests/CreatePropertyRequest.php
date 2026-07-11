<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreatePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string'],
            'state' => ['required', 'string'],
            'geo_lat' => ['nullable', 'numeric'],
            'geo_lng' => ['nullable', 'numeric'],
            'rent_amount' => ['required', 'numeric', 'min:0'],
            'caution_deposit' => ['nullable', 'numeric', 'min:0'],
            'agent_fee_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'property_type' => ['required', 'string', 'in:apartment,house,condo,shared'],
        ];
    }
}
