<?php

namespace App\Http\Controllers;

use App\Http\Requests\BmiCalculateRequest;
use App\Models\User;
use App\Services\BmiService;
use App\Services\EnergyRequirementService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BmiController extends Controller
{
    public const FAT_DISTRIBUTION_OPTIONS = [
        'none' => 'Tidak ada pengamatan khusus',
        'abdomen' => 'Lebih terlihat pada area perut',
        'multiple' => 'Terlihat pada beberapa area',
        'prefer_not_to_say' => 'Tidak tahu / tidak ingin mengisi',
    ];

    public const BODY_FAT_METHODS = [
        'BIA' => 'BIA (Bioelectrical Impedance Analysis / Timbangan Pintar)',
        'Skinfold Caliper' => 'Skinfold Caliper',
        'DEXA' => 'DEXA Scan',
        'Lainnya' => 'Metode lainnya',
    ];

    public function index(): View
    {
        /** @var User|null $user */
        $user = Auth::guard('web')->user();
        $user?->load('profile');

        return view('public.bmi', [
            'user' => $user,
            'disclaimer' => BmiService::DISCLAIMER,
            'fatDistributionOptions' => self::FAT_DISTRIBUTION_OPTIONS,
            'bodyFatMethods' => self::BODY_FAT_METHODS,
            'activityOptions' => EnergyRequirementService::ACTIVITY_LABELS,
        ]);
    }

    public function calculate(BmiCalculateRequest $request): View
    {
        /** @var User|null $user */
        $user = Auth::guard('web')->user();
        $user?->load('profile');

        $data = $request->validated();
        $weight = (float) $data['weight_kg'];
        $height = (float) $data['height_cm'];

        // Prioritaskan usia & jenis kelamin dari profil jika user login; jika tamu, gunakan input form.
        $age = (int) ($user?->age ?? $data['age'] ?? 20);
        $gender = $user?->gender ?? ($data['gender'] ?? 'L');
        $isUnderage = $age < 18;

        $bmi = BmiService::calculate($weight, $height);

        if ($isUnderage) {
            $interpretation = BmiService::youthInterpretation($bmi, $age, $gender);
            $category = $interpretation['label'];
        } else {
            $category = BmiService::category($bmi);
            $interpretation = BmiService::meta($category);
        }

        // Body Fat bersifat opsional dan TIDAK pernah dihitung otomatis dari IMT.
        $bodyFat = isset($data['body_fat']) && $data['body_fat'] !== '' ? (float) $data['body_fat'] : null;
        $bodyFatMethod = $bodyFat !== null ? ($data['body_fat_method'] ?: 'Tidak disebutkan') : null;

        $fatDistKey = $data['fat_distribution'] ?? null;
        $fatDistributionLabel = $fatDistKey ? (self::FAT_DISTRIBUTION_OPTIONS[$fatDistKey] ?? null) : null;
        $bodyNotes = isset($data['body_notes']) && trim((string) $data['body_notes']) !== ''
            ? trim((string) $data['body_notes'])
            : null;

        $energy = EnergyRequirementService::estimate(
            $weight,
            $height,
            $age,
            $gender,
            $data['activity_level'] ?? null
        );

        $result = [
            'bmi' => $bmi,
            'category' => $category,
            'meta' => $interpretation,
            'weight_kg' => $weight,
            'height_cm' => $height,
            'age' => $age,
            'gender' => $gender,
            'is_underage' => $isUnderage,
            'body_fat' => $bodyFat,
            'body_fat_method' => $bodyFatMethod,
            'fat_distribution_label' => $fatDistributionLabel,
            'body_notes' => $bodyNotes,
            'energy' => $energy,
        ];

        return view('public.bmi', [
            'user' => $user,
            'result' => $result,
            'isUnderage' => $isUnderage,
            'age' => $age,
            'gender' => $gender,
            'disclaimer' => BmiService::DISCLAIMER,
            'fatDistributionOptions' => self::FAT_DISTRIBUTION_OPTIONS,
            'bodyFatMethods' => self::BODY_FAT_METHODS,
            'activityOptions' => EnergyRequirementService::ACTIVITY_LABELS,
        ]);
    }
}
