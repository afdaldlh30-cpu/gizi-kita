<?php

namespace App\Http\Requests;

use App\Services\EnergyRequirementService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'gender' => ['nullable', Rule::in(['L', 'P'])],
            'body_fat' => ['nullable', 'numeric', 'min:2', 'max:70'],
            'body_fat_method' => ['nullable', 'string', 'max:100'],
            'fat_distribution' => ['nullable', Rule::in(['none', 'abdomen', 'multiple', 'prefer_not_to_say'])],
            'body_notes' => ['nullable', 'string', 'max:500'],
            'activity_level' => ['nullable', Rule::in(array_keys(EnergyRequirementService::ACTIVITY_LABELS))],
        ];
    }

    public function messages(): array
    {
        return [
            'weight_kg.min' => 'Berat badan minimal 20 kg.',
            'weight_kg.max' => 'Berat badan maksimal 300 kg.',
            'height_cm.min' => 'Tinggi badan minimal 100 cm.',
            'height_cm.max' => 'Tinggi badan maksimal 250 cm.',
            'body_fat.min' => 'Persentase Body Fat minimal 2%.',
            'body_fat.max' => 'Persentase Body Fat maksimal 70%.',
        ];
    }
}
