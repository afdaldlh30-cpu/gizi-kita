<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class FoodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('admin')->check();
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:food_categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'serving_size_g' => ['required', 'numeric', 'min:1', 'max:5000'],
            'calories' => ['required', 'numeric', 'min:0', 'max:10000'],
            'protein' => ['required', 'numeric', 'min:0', 'max:1000'],
            'carbohydrate' => ['required', 'numeric', 'min:0', 'max:1000'],
            'fat' => ['required', 'numeric', 'min:0', 'max:1000'],
            'fiber' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'sugar' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'sodium' => ['nullable', 'numeric', 'min:0', 'max:100000'],
        ];
    }
}
