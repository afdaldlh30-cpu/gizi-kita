@extends('layouts.app')

@section('title', 'Kalkulator IMT Dewasa — Gizi-Kita')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <div>
        <h1 class="text-3xl font-bold text-slate-900">Kalkulator Indeks Massa Tubuh (IMT)</h1>
        <p class="mt-1 text-sm text-slate-600">Menggunakan standar kategori Kemenkes RI untuk orang dewasa (usia &ge; 18 tahun).</p>
    </div>

    <div class="grid md:grid-cols-2 gap-6 items-start">
        <form method="POST" action="{{ route('bmi.calculate') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Berat Badan (kg)</label>
                <input type="number" step="0.1" min="20" max="300" name="weight_kg" value="{{ old('weight_kg', $result['weight_kg'] ?? '') }}" required placeholder="Contoh: 60" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                <p class="mt-1 text-xs text-slate-400">Rentang valid: 20 – 300 kg</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Tinggi Badan (cm)</label>
                <input type="number" step="0.1" min="100" max="250" name="height_cm" value="{{ old('height_cm', $result['height_cm'] ?? '') }}" required placeholder="Contoh: 165" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                <p class="mt-1 text-xs text-slate-400">Rentang valid: 100 – 250 cm</p>
            </div>

            @if(!$user)
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Usia (tahun)</label>
                    <input type="number" min="1" max="120" name="age" value="{{ old('age', $age ?? 20) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
            @else
                <div class="rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-600">
                    Usia akun Anda: <strong>{{ $user->age }} tahun</strong> (diambil dari tanggal lahir profil).
                </div>
            @endif

            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 text-white font-semibold text-sm hover:bg-emerald-700 transition cursor-pointer">
                Hitung IMT
            </button>
        </form>

        <div class="space-y-4">
            @if(isset($isUnderage) && $isUnderage)
                <div class="rounded-2xl border border-rose-200 bg-rose-50 p-6 text-rose-900">
                    <h2 class="font-bold text-lg">Khusus Usia Dewasa (&ge; 18 Tahun)</h2>
                    <p class="mt-2 text-sm">
                        Usia yang dimasukkan ({{ $age }} tahun) berada di bawah 18 tahun. Kategori IMT dewasa tidak digunakan untuk menilai status gizi anak dan remaja karena memerlukan kurva pertumbuhan khusus (IMT menurut umur).
                    </p>
                </div>
            @elseif(isset($result))
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Hasil Perhitungan IMT</div>
                    <div class="mt-2 flex items-baseline gap-3">
                        <span class="text-4xl font-extrabold text-slate-900">{{ number_format($result['bmi'], 1, ',', '.') }}</span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold border {{ $result['meta']['badge_class'] }}">
                            {{ $result['meta']['label'] }}
                        </span>
                    </div>
                    <p class="mt-3 text-sm text-slate-600">{{ $result['meta']['advice'] }}</p>

                    @auth('web')
                        <div class="mt-4 pt-4 border-t border-slate-100">
                            <a href="{{ route('pemantauan.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline">
                                Simpan &amp; pantau riwayat pengukuran di Halaman Pemantauan &rarr;
                            </a>
                        </div>
                    @else
                        <div class="mt-4 pt-4 border-t border-slate-100 text-xs text-slate-500">
                            Ingin menyimpan riwayat dan melihat grafik perkembangan? <a href="{{ route('register') }}" class="font-semibold text-emerald-700 hover:underline">Daftar akun gratis</a>.
                        </div>
                    @endauth
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 p-5 text-sm">
                <h3 class="font-bold text-slate-900 mb-3">Kategori IMT Dewasa (Kemenkes RI)</h3>
                <ul class="space-y-1.5 text-slate-600 text-xs">
                    <li class="flex justify-between"><span>&lt; 17,0</span><span class="font-semibold text-slate-800">Sangat kurus</span></li>
                    <li class="flex justify-between"><span>17,0 – &lt; 18,5</span><span class="font-semibold text-slate-800">Kurus</span></li>
                    <li class="flex justify-between"><span>18,5 – 25,0</span><span class="font-semibold text-emerald-700">Normal</span></li>
                    <li class="flex justify-between"><span>&gt; 25,0 – 27,0</span><span class="font-semibold text-amber-700">Gemuk</span></li>
                    <li class="flex justify-between"><span>&gt; 27,0</span><span class="font-semibold text-rose-700">Obesitas</span></li>
                </ul>
            </div>
        </div>
    </div>

    @include('components.disclaimer')
</div>
@endsection
