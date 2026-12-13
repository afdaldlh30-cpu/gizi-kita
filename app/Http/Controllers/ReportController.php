<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\NutritionService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $user->load('nutritionTarget');

        $period = $request->query('periode', 'minggu') === 'bulan' ? 'bulan' : 'minggu';
        $days = $period === 'bulan' ? 30 : 7;

        $report = $this->buildReport($user, $days);

        return view('user.reports.index', [
            'period' => $period,
            'days' => $days,
            'report' => $report,
            'target' => $user->nutritionTarget,
            'disclaimer' => NutritionService::DISCLAIMER,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $period = $request->query('periode', 'minggu') === 'bulan' ? 'bulan' : 'minggu';
        $days = $period === 'bulan' ? 30 : 7;

        $report = $this->buildReport($user, $days);

        return response()->streamDownload(function () use ($report) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Tanggal', 'Kalori Masuk (kkal)', 'Karbohidrat (g)', 'Protein (g)', 'Lemak (g)', 'Kalori Olahraga (kkal)', 'Berat Badan (kg)']);
            foreach ($report['daily'] as $row) {
                fputcsv($out, [
                    $row['date'],
                    $row['calories'],
                    $row['carbohydrate'],
                    $row['protein'],
                    $row['fat'],
                    $row['burned'],
                    $row['weight'] ?? '',
                ]);
            }
            fclose($out);
        }, "laporan-gizi-{$period}.csv", ['Content-Type' => 'text/csv']);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildReport(User $user, int $days): array
    {
        $end = today();
        $start = today()->subDays($days - 1);

        $foodByDay = $user->foodLogs()
            ->whereBetween('logged_at', [$start->toDateString(), $end->toDateString()])
            ->selectRaw('DATE(logged_at) as d, SUM(calories) as cal, SUM(carbohydrate) as carb, SUM(protein) as prot, SUM(fat) as fat')
            ->groupBy('d')
            ->get()
            ->keyBy(fn ($r) => Carbon::parse($r->d)->toDateString());

        $exerciseByDay = $user->exerciseLogs()
            ->whereBetween('logged_at', [$start->toDateString(), $end->toDateString()])
            ->selectRaw('DATE(logged_at) as d, SUM(calories_burned) as burned')
            ->groupBy('d')
            ->get()
            ->keyBy(fn ($r) => Carbon::parse($r->d)->toDateString());

        $weightByDay = $user->measurements()
            ->whereBetween('measured_at', [$start->toDateString(), $end->toDateString()])
            ->orderBy('measured_at')
            ->get()
            ->keyBy(fn ($m) => $m->measured_at->toDateString());

        $daily = [];
        $loggedDays = 0;
        $proteinBelowDays = 0;
        $target = $user->nutritionTarget;
        $targetProtein = $target?->protein_g ?? 0;

        for ($i = 0; $i < $days; $i++) {
            $d = $start->copy()->addDays($i)->toDateString();
            $f = $foodByDay->get($d);
            $e = $exerciseByDay->get($d);
            $w = $weightByDay->get($d);

            $cal = $f ? round((float) $f->cal, 1) : 0.0;
            $prot = $f ? round((float) $f->prot, 1) : 0.0;

            if ($cal > 0) {
                $loggedDays++;
                if ($targetProtein > 0 && $prot < $targetProtein) {
                    $proteinBelowDays++;
                }
            }

            $daily[] = [
                'date' => $d,
                'label' => Carbon::parse($d)->format('d/m'),
                'calories' => $cal,
                'carbohydrate' => $f ? round((float) $f->carb, 1) : 0.0,
                'protein' => $prot,
                'fat' => $f ? round((float) $f->fat, 1) : 0.0,
                'burned' => $e ? round((float) $e->burned, 1) : 0.0,
                'weight' => $w ? (float) $w->weight_kg : null,
            ];
        }

        $divisor = max(1, $loggedDays);
        $totalCalories = collect($daily)->sum('calories');
        $avgCalories = round($totalCalories / $divisor, 0);
        $avgCarb = round(collect($daily)->sum('carbohydrate') / $divisor, 1);
        $avgProt = round(collect($daily)->sum('protein') / $divisor, 1);
        $avgFat = round(collect($daily)->sum('fat') / $divisor, 1);
        $totalBurned = round(collect($daily)->sum('burned'), 0);
        $avgNetCalories = round(($totalCalories - $totalBurned) / $divisor, 0);

        $tdee = $target?->tdee_kcal;
        $avgBalanceVsTdee = $tdee && $loggedDays > 0 ? (int) round($avgNetCalories - $tdee) : null;
        $estWeightChangeKg = $tdee && $loggedDays > 0
            ? round((($totalCalories - $totalBurned) - ($tdee * $loggedDays)) / 7700, 2)
            : null;

        $insights = [];
        if ($loggedDays === 0) {
            $insights[] = 'Belum ada catatan makanan pada periode ini. Mulai catat makanan di Food Diary untuk melihat analisis.';
        } else {
            $insights[] = "Anda mencatat makanan pada {$loggedDays} dari {$days} hari terakhir.";
            if ($avgBalanceVsTdee !== null) {
                $goalLabel = NutritionService::GOAL_LABELS[$target->goal ?? 'maintain'] ?? 'Target';
                $balanceText = $avgBalanceVsTdee <= 0 ? 'defisit '.abs($avgBalanceVsTdee).' kkal/hari' : "surplus +{$avgBalanceVsTdee} kkal/hari";
                $insights[] = "Tujuan aktif ({$goalLabel}): rata-rata kalori bersih menghasilkan {$balanceText} terhadap TDEE.";
            } elseif ($target && $avgCalories > 0) {
                $diff = $avgCalories - $target->calories;
                $insights[] = $diff > 100
                    ? "Rata-rata kalori masuk (+{$diff} kkal) berada di atas target harian Anda."
                    : ($diff < -100
                        ? 'Rata-rata kalori masuk berada '.abs($diff).' kkal di bawah target harian Anda.'
                        : 'Rata-rata kalori masuk sudah mendekati target harian Anda.');
            }
            if ($targetProtein > 0 && $proteinBelowDays > 0) {
                $insights[] = "Protein di bawah target pada {$proteinBelowDays} dari {$loggedDays} hari tercatat.";
            }
        }

        return [
            'daily' => $daily,
            'logged_days' => $loggedDays,
            'avg_calories' => $avgCalories,
            'avg_net_calories' => $avgNetCalories,
            'avg_balance_vs_tdee' => $avgBalanceVsTdee,
            'est_weight_change_kg' => $estWeightChangeKg,
            'avg_carbohydrate' => $avgCarb,
            'avg_protein' => $avgProt,
            'avg_fat' => $avgFat,
            'total_burned' => $totalBurned,
            'insights' => $insights,
        ];
    }
}
