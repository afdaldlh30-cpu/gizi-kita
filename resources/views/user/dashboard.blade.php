@extends('layouts.app')

@section('title', 'Dashboard Pengguna — Gizi-Kita')

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Halo, {{ $user->name }}!</h1>
            <p class="text-sm text-slate-500">Ringkasan status gizi dan riwayat pemantauan Anda.</p>
        </div>
        <a href="{{ route('pemantauan.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 shadow-sm">
            + Catat Pengukuran Baru
        </a>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Profil Singkat</h2>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Nama</dt><dd class="font-semibold text-slate-900">{{ $user->name }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Usia</dt><dd class="font-semibold text-slate-900">{{ $user->age }} tahun</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Jenis Kelamin</dt><dd class="font-semibold text-slate-900">{{ $user->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd></div>
            </dl>
            <a href="{{ route('profile.edit') }}" class="mt-4 inline-block text-xs font-semibold text-emerald-700 hover:underline">Edit Profil &rarr;</a>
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

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <h2 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tren Berat Badan (kg)</h2>
                <a href="{{ route('pemantauan.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">Detail</a>
            </div>
            @if($chartMeasurements->isNotEmpty())
                <div class="mt-3 h-32">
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
@if($chartMeasurements->isNotEmpty())
<script>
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
</script>
@endif
@endpush
