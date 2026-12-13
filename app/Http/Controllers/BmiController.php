<?php

namespace App\Http\Controllers;

use App\Http\Requests\BmiCalculateRequest;
use App\Models\User;
use App\Services\BmiService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BmiController extends Controller
{
    public function index(): View
    {
        $user = Auth::guard('web')->user();

        return view('public.bmi', [
            'user' => $user,
            'disclaimer' => BmiService::DISCLAIMER,
        ]);
    }

    public function calculate(BmiCalculateRequest $request): View
    {
        /** @var User|null $user */
        $user = Auth::guard('web')->user();
        $weight = (float) $request->validated('weight_kg');
        $height = (float) $request->validated('height_cm');

        // Jika user login, prioritaskan usia dari tanggal lahir akun; jika tamu, gunakan input usia (default dewasa jika kosong).
        $age = $user?->age ?? $request->validated('age');
        $isUnderage = $age !== null && (int) $age < 18;

        $result = null;
        if (! $isUnderage) {
            $bmi = BmiService::calculate($weight, $height);
            $category = BmiService::category($bmi);
            $result = [
                'bmi' => $bmi,
                'category' => $category,
                'meta' => BmiService::meta($category),
                'weight_kg' => $weight,
                'height_cm' => $height,
            ];
        }

        return view('public.bmi', [
            'user' => $user,
            'result' => $result,
            'isUnderage' => $isUnderage,
            'age' => $age,
            'disclaimer' => BmiService::DISCLAIMER,
        ]);
    }
}
