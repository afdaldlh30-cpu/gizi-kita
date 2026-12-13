@extends('layouts.app')

@section('title', 'Dashboard Saya — Gizi-Kita')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold text-slate-900">Halo, {{ $user->name }}!</h1>
                @if($streak > 0)
                    <span class="px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold">
                        Streak: {{ $streak }} hari
                    </span>
                @endif
            </div>
            <p class="text-sm text-slate-500">Ringkasan asupan kalori, makronutrisi, dan status gizi pribadi Anda.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('diary.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 shadow-sm">
                + Catat Makanan
            </a>
            <a href="{{ route('exercise.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50">
                + Catat Olahraga
            </a>
            <a href="{{ route('pemantauan.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-700 text-sm font-semibold hover:bg-slate-50">
                + Catat Pengukuran
            </a>
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <h2 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kalori Hari Ini</h2>
                <a href="{{ route('targets.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">Atur Target</a>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-3xl font-extrabold text-slate-900">{{ number_format($todaySummary['consumed']['calories']) }}</span>
                <span class="text-sm text-slate-500">/ {{ number_format($todaySummary['target_calories']) }} kkal</span>
            </div>
            <div class="mt-2 flex flex-wrap items-center gap-2">
                <span class="px-2 py-0.5 rounded-full text-xs font-semibold border {{ $todaySummary['goal_status']['badge_class'] }}">
                    {{ $todaySummary['goal_status']['label'] }}
                </span>
                <span class="text-xs {{ $todaySummary['remaining_calories'] >= 0 ? 'text-emerald-700' : 'text-rose-600' }} font-medium">
                    Sisa: {{ number_format($todaySummary['remaining_calories']) }} kkal
                    @if($todaySummary['burned_calories'] > 0)
                        (+{{ number_format($todaySummary['burned_calories']) }} olahraga)
                    @endif
                </span>
            </div>
            <p class="mt-1.5 text-xs text-slate-500">{{ $todaySummary['goal_status']['detail'] }}</p>
            <a href="{{ route('diary.index') }}" class="mt-3 inline-block text-xs font-semibold text-emerald-700 hover:underline">Buka Food Diary &rarr;</a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Makronutrisi Hari Ini</h2>
            @php $pct = $todaySummary['macro_pct']; @endphp
            @if(($pct['carbohydrate'] + $pct['protein'] + $pct['fat']) > 0)
                <div class="mt-3 flex items-center gap-4">
                    <div class="h-24 w-24 flex-shrink-0">
                        <canvas id="macroDonutChart"></canvas>
                    </div>
                    <div class="text-xs space-y-1 text-slate-600">
                        <div>Karbo: <strong class="text-slate-900">{{ $pct['carbohydrate'] }}%</strong> ({{ number_format($todaySummary['consumed']['carbohydrate'], 1) }} g)</div>
                        <div>Protein: <strong class="text-slate-900">{{ $pct['protein'] }}%</strong> ({{ number_format($todaySummary['consumed']['protein'], 1) }} g)</div>
                        <div>Lemak: <strong class="text-slate-900">{{ $pct['fat'] }}%</strong> ({{ number_format($todaySummary['consumed']['fat'], 1) }} g)</div>
                    </div>
                </div>
            @else
                <p class="mt-4 text-sm text-slate-400">Belum ada makanan tercatat hari ini.</p>
                <a href="{{ route('diary.index') }}" class="mt-2 inline-block text-xs font-semibold text-emerald-700 hover:underline">Catat makanan &rarr;</a>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="text-xs font-semibold uppercase tracking-wide text-slate-500">IMT Terakhir</h2>
            @if($latestMeasurement)
                <div class="mt-3 flex items-baseline gap-3">
                    <span class="text-4xl font-extrabold text-slate-900">{{ number_format($latestMeasurement->bmi, 1, ',', '.') }}</span>
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $latestBmiMeta['badge_class'] ?? 'bg-slate-100 text-slate-700' }}">
                        {{ $latestMeasurement->bmi_category }}
                    </span>
                </div>
                <p class="mt-2 text-xs text-slate-500">
                    Berat {{ $latestMeasurement->weight_kg }} kg &bull; Tinggi {{ $latestMeasurement->height_cm }} cm ({{ $latestMeasurement->measured_at->format('d M Y') }})
                </p>
            @else
                <p class="mt-3 text-sm text-slate-500">Belum ada data pengukuran.</p>
                <a href="{{ route('pemantauan.index') }}" class="mt-2 inline-block text-xs font-semibold text-emerald-700 hover:underline">Mulai catat sekarang &rarr;</a>
            @endif
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Profil Singkat</h2>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Nama</dt><dd class="font-semibold text-slate-900">{{ $user->name }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Usia</dt><dd class="font-semibold text-slate-900">{{ $user->age !== null ? $user->age . ' tahun' : '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Jenis Kelamin</dt><dd class="font-semibold text-slate-900">{{ $user->gender === 'L' ? 'Laki-laki' : ($user->gender === 'P' ? 'Perempuan' : '-') }}</dd></div>
            </dl>
            <a href="{{ route('profile.edit') }}" class="mt-4 inline-block text-xs font-semibold text-emerald-700 hover:underline">Edit Profil &rarr;</a>
        </div>

        <div class="md:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <h2 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tren Berat Badan (kg)</h2>
                <a href="{{ route('pemantauan.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">Detail</a>
            </div>
            @if($chartMeasurements->isNotEmpty())
                <div class="mt-3 h-36">
                    <canvas id="miniWeightChart"></canvas>
                </div>
            @else
                <p class="mt-4 text-sm text-slate-400">Grafik akan muncul setelah Anda mencatat pengukuran.</p>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-bold text-slate-900">Riwayat Pemantauan Terbaru (5 Terakhir)</h2>
            <a href="{{ route('pemantauan.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline">Lihat semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold">Tanggal</th>
                        <th class="px-5 py-3 text-right font-semibold">Berat (kg)</th>
                        <th class="px-5 py-3 text-right font-semibold">Tinggi (cm)</th>
                        <th class="px-5 py-3 text-right font-semibold">IMT</th>
                        <th class="px-5 py-3 text-left font-semibold">Kategori</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentMeasurements as $item)
                        <tr>
                            <td class="px-5 py-3 text-slate-700">{{ $item->measured_at->format('d M Y') }}</td>
                            <td class="px-5 py-3 text-right font-medium">{{ $item->weight_kg }}</td>
                            <td class="px-5 py-3 text-right">{{ $item->height_cm }}</td>
                            <td class="px-5 py-3 text-right font-bold text-slate-900">{{ number_format($item->bmi, 1, ',', '.') }}</td>
                            <td class="px-5 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">{{ $item->bmi_category }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-6 text-center text-slate-500">Belum ada riwayat pengukuran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-slate-900">Artikel Terbaru</h2>
            <a href="{{ route('articles.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline">Semua artikel &rarr;</a>
        </div>
        <div class="grid md:grid-cols-3 gap-5">
            @foreach($latestArticles as $article)
                <a href="{{ route('articles.show', $article->slug) }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-emerald-300 transition">
                    <span class="text-xs font-semibold text-emerald-700">{{ $article->category->name }}</span>
                    <h3 class="mt-1.5 font-bold text-slate-900 line-clamp-2">{{ $article->title }}</h3>
                    <p class="mt-2 text-xs text-slate-500 line-clamp-2">{{ $article->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
@if(($todaySummary['macro_pct']['carbohydrate'] + $todaySummary['macro_pct']['protein'] + $todaySummary['macro_pct']['fat']) > 0)
    new Chart(document.getElementById('macroDonutChart'), {
        type: 'doughnut',
        data: {
            labels: ['Karbohidrat', 'Protein', 'Lemak'],
            datasets: [{
                data: [
                    {{ $todaySummary['macro_pct']['carbohydrate'] }},
                    {{ $todaySummary['macro_pct']['protein'] }},
                    {{ $todaySummary['macro_pct']['fat'] }}
                ],
                backgroundColor: ['#f59e0b', '#059669', '#0ea5e9'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: { legend: { display: false } }
        }
    });
@endif

@if($chartMeasurements->isNotEmpty())
    new Chart(document.getElementById('miniWeightChart'), {
        type: 'line',
        data: {
            labels: @json($chartMeasurements->map(fn ($m) => $m->measured_at->format('d/m'))),
            datasets: [{
                label: 'Berat (kg)',
                data: @json($chartMeasurements->pluck('weight_kg')->map(fn ($v) => (float) $v)),
                borderColor: '#059669',
                backgroundColor: 'rgba(5, 150, 105, 0.12)',
                fill: true,
                tension: 0.3,
                pointRadius: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { ticks: { maxTicksLimit: 4 } }
            }
        }
    });
@endif
</script>
@endpush
