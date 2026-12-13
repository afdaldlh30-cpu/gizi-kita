@extends('layouts.app')

@section('title', 'Target Kalori & Makronutrisi — Gizi-Kita')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Target Kalori &amp; Makronutrisi</h1>
        <p class="text-sm text-slate-500">Hitung kebutuhan kalori harian (BMR &amp; TDEE Mifflin-St Jeor) atau atur target secara manual.</p>
    </div>

    @if(! $user->isAdult())
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6 text-sm text-amber-900">
            <h2 class="font-bold text-base">Khusus Pengguna Dewasa (≥ 18 Tahun)</h2>
            <p class="mt-1">Fitur perhitungan target kalori BMR/TDEE hanya tersedia untuk pengguna dewasa (usia ≥ 18 tahun). Untuk anak dan remaja, konsultasikan kebutuhan gizi dengan dokter atau ahli gizi.</p>
        </div>
    @else
        @if($target)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <h2 class="text-sm font-bold uppercase tracking-wide text-slate-500">Target Harian Aktif</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $target->is_manual ? 'bg-slate-100 text-slate-700' : 'bg-emerald-50 text-emerald-700' }}">
                        {{ $target->is_manual ? 'Manual' : 'Otomatis (BMR/TDEE)' }}
                    </span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
                    <div class="rounded-xl bg-emerald-50/70 border border-emerald-200 p-4">
                        <div class="text-xs text-emerald-700 font-semibold uppercase">Kalori</div>
                        <div class="mt-1 text-2xl font-extrabold text-emerald-800">{{ number_format($target->calories) }}</div>
                        <div class="text-xs text-emerald-700">kkal / hari</div>
                    </div>
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
                        <div class="text-xs text-slate-500 font-semibold uppercase">Karbohidrat</div>
                        <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ $target->carbohydrate_g }}</div>
                        <div class="text-xs text-slate-500">gram</div>
                    </div>
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
                        <div class="text-xs text-slate-500 font-semibold uppercase">Protein</div>
                        <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ $target->protein_g }}</div>
                        <div class="text-xs text-slate-500">gram</div>
                    </div>
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
                        <div class="text-xs text-slate-500 font-semibold uppercase">Lemak</div>
                        <div class="mt-1 text-2xl font-extrabold text-slate-900">{{ $target->fat_g }}</div>
                        <div class="text-xs text-slate-500">gram</div>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Hitung Otomatis (Mifflin-St Jeor)</h2>
                <p class="text-xs text-slate-500 mt-1">Pembagian makro default: 50% karbohidrat, 20% protein, 30% lemak.</p>

                <form method="POST" action="{{ route('targets.update') }}" class="mt-4 space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="mode" value="auto">

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Berat Badan (kg)</label>
                            <input type="number" step="0.1" min="20" max="300" name="weight_kg" value="{{ old('weight_kg', $weightKg ?: '') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Tinggi Badan (cm)</label>
                            <input type="number" step="0.1" min="100" max="250" name="height_cm" value="{{ old('height_cm', $heightCm ?: '') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tingkat Aktivitas</label>
                        <select name="activity_level" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            @foreach(\App\Services\NutritionService::ACTIVITY_LABELS as $key => $label)
                                <option value="{{ $key }}" @selected(old('activity_level', $activity) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tujuan</label>
                        <select name="goal" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                            @foreach(\App\Services\NutritionService::GOAL_LABELS as $key => $label)
                                <option value="{{ $key }}" @selected(old('goal', $goal) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    @if($calculated)
                        <div class="rounded-xl bg-slate-50 border border-slate-200 p-3 text-xs text-slate-600 space-y-1">
                            <div>Estimasi saat ini: <strong>BMR {{ number_format($calculated['bmr']) }} kkal</strong> &bull; <strong>TDEE {{ number_format($calculated['tdee']) }} kkal</strong></div>
                            <div>Rekomendasi target: <strong class="text-emerald-700">{{ number_format($calculated['calories']) }} kkal/hari</strong></div>
                        </div>
                    @endif

                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition cursor-pointer">
                        Hitung &amp; Simpan Target
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-900">Atur Target Manual</h2>
                <p class="text-xs text-slate-500 mt-1">Sesuaikan angka kalori dan makronutrisi secara manual jika diperlukan.</p>

                <form method="POST" action="{{ route('targets.update') }}" class="mt-4 space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="mode" value="manual">

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Target Kalori (kkal/hari)</label>
                        <input type="number" min="800" max="6000" name="calories" value="{{ old('calories', $target?->calories ?? $calculated['calories'] ?? 2000) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Karbo (g)</label>
                            <input type="number" min="10" max="900" name="carbohydrate_g" value="{{ old('carbohydrate_g', $target?->carbohydrate_g ?? $calculated['macros']['carbohydrate_g'] ?? 250) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Protein (g)</label>
                            <input type="number" min="10" max="500" name="protein_g" value="{{ old('protein_g', $target?->protein_g ?? $calculated['macros']['protein_g'] ?? 100) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Lemak (g)</label>
                            <input type="number" min="10" max="300" name="fat_g" value="{{ old('fat_g', $target?->fat_g ?? $calculated['macros']['fat_g'] ?? 67) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl border border-slate-300 text-slate-800 text-sm font-semibold hover:bg-slate-50 transition cursor-pointer">
                        Simpan Target Manual
                    </button>
                </form>
            </div>
        </div>
    @endif

    <x-disclaimer :text="$disclaimer" />
</div>
@endsection
