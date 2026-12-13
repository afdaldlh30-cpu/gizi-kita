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

    /**
     * Interpretasi IMT anak & remaja (< 18 tahun) berdasarkan usia dan jenis kelamin
     * (mengacu pada rentang IMT/U WHO 2007, bukan kategori dewasa Kemenkes RI).
     *
     * @return array{label: string, badge_class: string, advice: string, reference_range: string}
     */
    public static function youthInterpretation(float $bmi, int $age, string $gender): array
    {
        // Perkiraan batas P5 (kurus), P85 (gizi lebih), P95 (obesitas) menurut usia & jenis kelamin (5-17 tahun).
        $clampedAge = max(5, min(17, $age));
        $t = ($clampedAge - 5) / 12;

        if ($gender === 'L') {
            $thin = 13.8 + $t * 3.7;
            $over = 16.8 + $t * 7.6;
            $obese = 18.4 + $t * 9.6;
        } else {
            $thin = 13.5 + $t * 3.8;
            $over = 17.0 + $t * 7.8;
            $obese = 18.8 + $t * 10.2;
        }

        $genderLabel = $gender === 'L' ? 'laki-laki' : 'perempuan';
        $rangeText = sprintf('Referensi IMT/U usia %d th (%s): normal sekitar %.1f – %.1f', $age, $genderLabel, $thin, $over);

        return match (true) {
            $bmi < $thin => [
                'label' => 'Di Bawah Rentang Normal Usia (IMT/U)',
                'badge_class' => 'bg-sky-100 text-sky-800 border-sky-200',
                'advice' => 'Berdasarkan usia dan jenis kelamin, IMT berada di bawah rentang normal pertumbuhan. Fokus pada asupan bergizi seimbang dan konsultasikan kurva pertumbuhan Z-score dengan tenaga kesehatan.',
                'reference_range' => $rangeText,
            ],
            $bmi <= $over => [
                'label' => 'Dalam Rentang Normal Usia (IMT/U)',
                'badge_class' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                'advice' => 'Berdasarkan usia dan jenis kelamin, IMT berada dalam rentang pertumbuhan normal. Pertahankan pola makan bergizi seimbang dan aktivitas fisik harian.',
                'reference_range' => $rangeText,
            ],
            $bmi <= $obese => [
                'label' => 'Di Atas Rentang Normal Usia (IMT/U)',
                'badge_class' => 'bg-amber-100 text-amber-800 border-amber-200',
                'advice' => 'Berdasarkan usia dan jenis kelamin, IMT berada di atas rentang normal pertumbuhan. Dorong kebiasaan makan seimbang, kurangi minuman manis, dan tingkatkan aktivitas bermain/olahraga tanpa diet ketat.',
                'reference_range' => $rangeText,
            ],
            default => [
                'label' => 'Jauh di Atas Rentang Normal Usia (IMT/U)',
                'badge_class' => 'bg-rose-100 text-rose-800 border-rose-200',
                'advice' => 'Berdasarkan usia dan jenis kelamin, IMT perlu dievaluasi lebih lanjut pada kurva pertumbuhan resmi (IMT/U) bersama dokter anak atau ahli gizi.',
                'reference_range' => $rangeText,
            ],
        };
    }
}
