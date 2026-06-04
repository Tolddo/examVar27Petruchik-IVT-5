<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $car = $this->route('car');
        $required = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'brand' => [$required, 'string', 'max:100'],
            'model' => [$required, 'string', 'max:100'],
            'manufacture_year' => [$required, 'integer', 'min:1980', 'max:'.(date('Y') + 1)],
            'vin' => ['nullable', 'string', 'max:50', Rule::unique('cars', 'vin')->ignore($car?->id)],
            'registration_number' => ['nullable', 'string', 'max:20'],
            'daily_price' => [$required, 'integer', 'min:0'],
            'status' => [$required, Rule::in(['available', 'rented', 'service'])],
        ];
    }
}
