@extends('layouts.app')

@section('title', 'Laporan & Analisis — Gizi-Kita')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Laporan &amp; Analisis Gizi</h1>
            <p class="text-sm text-slate-500">Ringkasan rata-rata kalori, makronutrisi, olahraga, dan tren berat badan ({{ $days }} hari terakhir).</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('reports.index', ['periode' => 'minggu']) }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold {{ $period === 'minggu' ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-700' }}">7 Hari</a>
            <a href="{{ route('reports.index', ['periode' => 'bulan']) }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold {{ $period === 'bulan' ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-700' }}">30 Hari</a>
            <a href="{{ route('reports.export', ['periode' => $period]) }}" class="px-3.5 py-2 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 text-sm font-semibold hover:bg-emerald-100">Ekspor CSV</a>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <div class="text-xs uppercase font-semibold text-slate-500">Rata-rata Kalori</div>
            <div class="mt-1 text-2xl font-extrabold text-emerald-700">{{ number_format($report['avg_calories']) }}</div>
            <div class="text-xs text-slate-500">kkal / hari tercatat @if($target) (target {{ number_format($target->calories) }}) @endif</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <div class="text-xs uppercase font-semibold text-slate-500">Rata-rata Karbo</div>
            <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ number_format($report['avg_carbohydrate'], 1) }} g</div>
            <div class="text-xs text-slate-500">@if($target) target {{ $target->carbohydrate_g }} g @endif</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <div class="text-xs uppercase font-semibold text-slate-500">Rata-rata Protein</div>
            <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ number_format($report['avg_protein'], 1) }} g</div>
            <div class="text-xs text-slate-500">@if($target) target {{ $target->protein_g }} g @endif</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <div class="text-xs uppercase font-semibold text-slate-500">Rata-rata Lemak</div>
            <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ number_format($report['avg_fat'], 1) }} g</div>
            <div class="text-xs text-slate-500">@if($target) target {{ $target->fat_g }} g @endif</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <div class="text-xs uppercase font-semibold text-slate-500">Total Olahraga</div>
            <div class="mt-1 text-2xl font-extrabold text-sky-600">{{ number_format($report['total_burned']) }}</div>
            <div class="text-xs text-slate-500">kkal terbakar ({{ $days }} hari)</div>
        </div>
    </div>

    @if($report['avg_balance_vs_tdee'] !== null)
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-wrap items-center justify-between gap-4 text-sm">
            <div>
                <span class="text-slate-500">Rata-rata Defisit/Surplus Bersih:</span>
                <strong class="{{ $report['avg_balance_vs_tdee'] <= 0 ? 'text-emerald-700' : 'text-sky-700' }}">
                    {{ $report['avg_balance_vs_tdee'] <= 0 ? 'Defisit '.abs($report['avg_balance_vs_tdee']).' kkal/hari' : 'Surplus +'.$report['avg_balance_vs_tdee'].' kkal/hari' }}
                </strong>
            </div>
            @if($report['est_weight_change_kg'] !== null)
                <div>
                    <span class="text-slate-500">Estimasi perubahan berat periode ini:</span>
                    <strong class="text-slate-900">{{ $report['est_weight_change_kg'] > 0 ? '+'.$report['est_weight_change_kg'] : $report['est_weight_change_kg'] }} kg</strong>
                </div>
            @endif
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="font-bold text-slate-900 mb-3">Insight Progres</h2>
        <ul class="list-disc list-inside space-y-1 text-sm text-slate-700">
            @foreach($report['insights'] as $insight)
                <li>{{ $insight }}</li>
            @endforeach
        </ul>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="font-bold text-slate-900 mb-4">Tren Kalori Harian &amp; Berat Badan</h2>
        <div class="h-72">
            <canvas id="reportTrendChart"></canvas>
        </div>
    </div>

    <x-disclaimer :text="$disclaimer" />
</div>
@endsection

@push('scripts')
<script>
    const daily = @json($report['daily']);
    new Chart(document.getElementById('reportTrendChart'), {
        type: 'bar',
        data: {
            labels: daily.map(d => d.label),
            datasets: [
                {
                    label: 'Kalori Masuk (kkal)',
                    data: daily.map(d => d.calories),
                    backgroundColor: 'rgba(5, 150, 105, 0.75)',
                    yAxisID: 'y',
                    order: 2
                },
                {
                    label: 'Berat Badan (kg)',
                    data: daily.map(d => d.weight),
                    type: 'line',
                    borderColor: '#0284c7',
                    backgroundColor: '#0284c7',
                    spanGaps: true,
                    tension: 0.3,
                    yAxisID: 'y1',
                    order: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, title: { display: true, text: 'Kalori (kkal)' } },
                y1: { position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'Berat (kg)' } }
            }
        }
    });
</script>
@endpush
