<?php

namespace App\Services;

class EnergyRequirementService
{
    public const ACTIVITY_LABELS = [
        'sedentary' => 'Sedentary (aktivitas harian minimal)',
        'low_active' => 'Low Active (aktivitas ringan / harian)',
        'active' => 'Active (olahraga / aktivitas sedang–rutin)',
        'very_active' => 'Very Active (aktivitas fisik berat / intensif)',
    ];

    private const PA_MALE = [
        'sedentary' => 1.00,
        'low_active' => 1.11,
        'active' => 1.25,
        'very_active' => 1.48,
    ];

    private const PA_FEMALE = [
        'sedentary' => 1.00,
        'low_active' => 1.12,
        'active' => 1.27,
        'very_active' => 1.45,
    ];

    /**
     * Hitung estimasi kebutuhan energi harian menggunakan metode EER (IOM/DRI) untuk dewasa >= 19 tahun,
     * atau berikan pendekatan edukasi gizi pertumbuhan untuk usia < 19 tahun.
     *
     * @return array<string, mixed>
     */
    public static function estimate(
        float $weightKg,
        float $heightCm,
        int $age,
        string $gender,
        ?string $activityLevel = null
    ): array {
        if ($age < 19) {
            return [
                'is_adult' => false,
                'eer_kcal' => null,
                'activity_key' => $activityLevel,
                'activity_label' => $activityLevel ? (self::ACTIVITY_LABELS[$activityLevel] ?? $activityLevel) : null,
                'assumed_activity' => false,
                'guidance_title' => 'Pendekatan Edukasi Gizi Sesuai Tahap Pertumbuhan (< 19 Tahun)',
                'guidance' => 'Pada usia anak dan remaja, kebutuhan energi mendukung pertumbuhan tinggi badan, perkembangan organ, dan aktivitas belajar. Tidak dianjurkan melakukan pembatasan kalori atau program penurunan berat badan mandiri; fokuskan pada pola makan seimbang (Isi Piringku), kecukupan protein, sayur, buah, dan aktivitas fisik rutin.',
                'assumption_note' => 'Untuk usia di bawah 19 tahun, estimasi EER dewasa tidak ditampilkan dan kebutuhan energi spesifik sebaiknya dikonsultasikan dengan dokter atau ahli gizi.',
            ];
        }

        $assumed = empty($activityLevel);
        $resolvedActivity = $assumed ? 'low_active' : $activityLevel;
        $paTable = $gender === 'L' ? self::PA_MALE : self::PA_FEMALE;
        $pa = $paTable[$resolvedActivity] ?? $paTable['low_active'];
        $heightM = $heightCm / 100;

        $eer = $gender === 'L'
            ? 662 - (9.53 * $age) + $pa * ((15.91 * $weightKg) + (539.6 * $heightM))
            : 354 - (6.91 * $age) + $pa * ((9.36 * $weightKg) + (726.0 * $heightM));

        $activityLabel = self::ACTIVITY_LABELS[$resolvedActivity] ?? $resolvedActivity;
        $assumptionNote = $assumed
            ? "Tingkat aktivitas tidak diisi, sehingga estimasi EER dihitung dengan asumsi aktivitas rendah ({$activityLabel})."
            : "Estimasi EER dihitung menggunakan metode IOM/DRI berdasarkan usia, jenis kelamin, berat, tinggi, dan tingkat aktivitas ({$activityLabel}).";

        return [
            'is_adult' => true,
            'eer_kcal' => (int) round(max(800, $eer)),
            'activity_key' => $resolvedActivity,
            'activity_label' => $activityLabel,
            'assumed_activity' => $assumed,
            'guidance_title' => 'Estimasi Kebutuhan Energi Harian (EER)',
            'guidance' => 'Angka ini merupakan estimasi kebutuhan energi harian untuk mempertahankan keseimbangan energi tubuh dan bukan merupakan resep atau diagnosis medis.',
            'assumption_note' => $assumptionNote,
        ];
    }
}
