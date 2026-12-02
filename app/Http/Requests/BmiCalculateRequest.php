<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BmiCalculateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'weight_kg' => ['required', 'numeric', 'min:20', 'max:300'],
            'height_cm' => ['required', 'numeric', 'min:100', 'max:250'],
            'age' => ['nullable', 'integer', 'min:1', 'max:120'],
        ];
    }

    public function messages(): array
    {
        return [
            'weight_kg.min' => 'Berat badan minimal 20 kg.',
            'weight_kg.max' => 'Berat badan maksimal 300 kg.',
            'height_cm.min' => 'Tinggi badan minimal 100 cm.',
            'height_cm.max' => 'Tinggi badan maksimal 250 cm.',
        ];
    }
}
