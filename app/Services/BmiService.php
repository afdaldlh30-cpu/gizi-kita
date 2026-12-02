<?php

namespace App\Services;

class BmiService
{
    public const DISCLAIMER = 'Kategori IMT dewasa tidak digunakan untuk menilai status gizi anak. Hasil perhitungan merupakan informasi awal, bukan diagnosis medis. Untuk penilaian lebih lanjut, silakan konsultasi dengan dokter atau ahli gizi.';

    /**
     * Hitung IMT = berat (kg) / (tinggi (m) * tinggi (m)).
     */
    public static function calculate(float $weightKg, float $heightCm): float
    {
        $m = $heightCm / 100;

        return round($weightKg / ($m * $m), 1);
    }

    /**
     * Kategori IMT Kemenkes RI untuk orang dewasa (>= 18 tahun).
     */
    public static function category(float $bmi): string
    {
        return match (true) {
            $bmi < 17.0 => 'Sangat kurus',
            $bmi < 18.5 => 'Kurus',
            $bmi <= 25.0 => 'Normal',
            $bmi <= 27.0 => 'Gemuk',
            default => 'Obesitas',
        };
    }

    /**
     * Metadata tampilan badge dan saran singkat berdasarkan kategori Kemenkes RI.
     *
     * @return array{label: string, badge_class: string, advice: string}
     */
    public static function meta(string $category): array
    {
        return match ($category) {
            'Sangat kurus' => [
                'label' => 'Sangat kurus',
                'badge_class' => 'bg-sky-100 text-sky-800 border-sky-200',
                'advice' => 'Tingkatkan asupan energi dan protein seimbang secara bertahap serta konsultasikan dengan ahli gizi.',
            ],
            'Kurus' => [
                'label' => 'Kurus',
                'badge_class' => 'bg-cyan-100 text-cyan-800 border-cyan-200',
                'advice' => 'Perbanyak makanan padat gizi (karbohidrat kompleks, protein hewani/nabati, dan lemak sehat).',
            ],
            'Normal' => [
                'label' => 'Normal',
                'badge_class' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                'advice' => 'Pertahankan pola makan gizi seimbang dan aktivitas fisik teratur minimal 30 menit per hari.',
            ],
            'Gemuk' => [
                'label' => 'Gemuk (Kelebihan berat badan)',
                'badge_class' => 'bg-amber-100 text-amber-800 border-amber-200',
                'advice' => 'Atur porsi makan, kurangi gula dan lemak jenuh, serta tingkatkan aktivitas fisik harian.',
            ],
            default => [
                'label' => 'Obesitas',
                'badge_class' => 'bg-rose-100 text-rose-800 border-rose-200',
                'advice' => 'Sangat disarankan berkonsultasi dengan dokter atau ahli gizi untuk program penurunan berat badan yang aman.',
            ],
        };
    }
}
