@extends('layouts.app')

@section('title', 'Kalkulator IMT & Kebutuhan Energi — Gizi-Kita')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    <div>
        <h1 class="text-3xl font-bold text-slate-900">Kalkulator Indeks Massa Tubuh (IMT) &amp; Gizi</h1>
        <p class="mt-1 text-sm text-slate-600">Menggunakan standar kategori Kemenkes RI untuk dewasa (&ge; 18 tahun), interpretasi IMT/U untuk anak &amp; remaja, serta estimasi kebutuhan energi (EER).</p>
    </div>

    <div class="grid lg:grid-cols-2 gap-6 items-start">
        <form method="POST" action="{{ route('bmi.calculate') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
            @csrf

            <div class="space-y-4">
                <h2 class="text-sm font-bold uppercase tracking-wide text-slate-700">1. Data Dasar (Wajib)</h2>

                <div class="grid sm:grid-cols-2 gap-4">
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
                </div>

                @if(!$user || $user->age === null || $user->gender === null)
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Usia (tahun)</label>
                            <input type="number" min="1" max="120" name="age" value="{{ old('age', $age ?? 20) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Jenis Kelamin</label>
                            <select name="gender" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                                <option value="L" @selected(old('gender', $gender ?? 'L') === 'L')>Laki-laki</option>
                                <option value="P" @selected(old('gender', $gender ?? 'L') === 'P')>Perempuan</option>
                            </select>
                        </div>
                    </div>
                @else
                    <div class="rounded-xl bg-slate-50 border border-slate-200 px-3.5 py-2.5 text-xs text-slate-600">
                        Profil akun Anda: <strong>{{ $user->age }} tahun</strong> &bull; <strong>{{ $user->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</strong> (diambil dari profil pribadi Anda).
                    </div>
                @endif
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-4">
                <h2 class="text-sm font-bold uppercase tracking-wide text-slate-700">2. Tingkat Aktivitas <span class="text-xs font-normal text-slate-400">(Opsional)</span></h2>
                <div>
                    <select name="activity_level" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                        <option value="">-- Pilih Tingkat Aktivitas (opsional) --</option>
                        @foreach($activityOptions as $key => $label)
                            <option value="{{ $key }}" @selected(old('activity_level') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-slate-400">Jika dikosongkan, estimasi energi dewasa menggunakan asumsi aktivitas rendah.</p>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-4">
                <h2 class="text-sm font-bold uppercase tracking-wide text-slate-700">3. Body Fat <span class="text-xs font-normal text-slate-400">(Opsional)</span></h2>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Persentase Body Fat (%)</label>
                        <input type="number" step="0.1" min="2" max="70" name="body_fat" value="{{ old('body_fat') }}" placeholder="Contoh: 22.5" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                        <p class="mt-1 text-xs text-slate-400">Tidak dihitung otomatis dari IMT.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Metode Pengukuran</label>
                        <select name="body_fat_method" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                            <option value="">-- Pilih Metode (opsional) --</option>
                            @foreach($bodyFatMethods as $key => $label)
                                <option value="{{ $key }}" @selected(old('body_fat_method') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-4">
                <h2 class="text-sm font-bold uppercase tracking-wide text-slate-700">4. Profil Kondisi Tubuh <span class="text-xs font-normal text-slate-400">(Opsional)</span></h2>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Distribusi Lemak Tubuh</label>
                    <select name="fat_distribution" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                        <option value="">-- Pilih jika ingin mencatat (opsional) --</option>
                        @foreach($fatDistributionOptions as $key => $label)
                            <option value="{{ $key }}" @selected(old('fat_distribution') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Catatan Tambahan</label>
                    <textarea name="body_notes" rows="2" maxlength="500" placeholder="Catatan pribadi opsional (tidak disimpan otomatis ke database)..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none">{{ old('body_notes') }}</textarea>
                </div>
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 text-white font-semibold text-sm hover:bg-emerald-700 transition cursor-pointer">
                Hitung IMT &amp; Estimasi Gizi
            </button>
        </form>

        <div class="space-y-4">
            @if(isset($result))
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">1. Hasil Perhitungan IMT</div>
                        <div class="mt-2 flex flex-wrap items-baseline gap-3">
                            <span class="text-4xl font-extrabold text-slate-900">{{ number_format($result['bmi'], 1, ',', '.') }}</span>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold border {{ $result['meta']['badge_class'] }}">
                                {{ $result['meta']['label'] }}
                            </span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">2. Informasi Interpretasi IMT</div>
                        @if($result['is_underage'])
                            <div class="mt-2 rounded-xl border border-sky-200 bg-sky-50 p-3.5 text-xs text-sky-900 space-y-1">
                                <div class="font-bold">Khusus Usia Dewasa (&ge; 18 Tahun) untuk Kategori Kemenkes RI</div>
                                <p>Untuk usia {{ $result['age'] }} tahun ({{ $result['gender'] === 'L' ? 'laki-laki' : 'perempuan' }}), kategori IMT dewasa tidak digunakan. {{ $result['meta']['reference_range'] }}.</p>
                            </div>
                        @endif
                        <p class="mt-2 text-sm text-slate-600">{{ $result['meta']['advice'] }}</p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 grid sm:grid-cols-2 gap-4">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">3. Body Fat</div>
                            @if($result['body_fat'] !== null)
                                <div class="mt-1 text-xl font-bold text-slate-900">{{ number_format($result['body_fat'], 1, ',', '.') }}%</div>
                                @if($result['is_underage'])
                                    <p class="text-xs text-slate-500 mt-0.5">Kategori persentase lemak tubuh dewasa tidak ditampilkan untuk usia di bawah 18 tahun.</p>
                                @endif
                            @else
                                <div class="mt-1 text-sm font-medium text-slate-500">Belum tersedia</div>
                            @endif
                        </div>

                        <div>
                            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">4. Metode Pengukuran</div>
                            <div class="mt-1 text-sm font-semibold text-slate-800">
                                {{ $result['body_fat'] !== null ? $result['body_fat_method'] : 'Belum tersedia' }}
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">5. {{ $result['energy']['guidance_title'] }}</div>
                        @if($result['energy']['is_adult'])
                            <div class="mt-2 flex items-baseline gap-2">
                                <span class="text-2xl font-extrabold text-emerald-700">{{ number_format($result['energy']['eer_kcal']) }}</span>
                                <span class="text-sm text-slate-600">kkal / hari (estimasi EER)</span>
                            </div>
                            <p class="mt-1.5 text-xs text-slate-600">{{ $result['energy']['guidance'] }}</p>
                        @else
                            <div class="mt-2 rounded-xl border border-emerald-200 bg-emerald-50 p-3.5 text-xs text-emerald-900">
                                <p>{{ $result['energy']['guidance'] }}</p>
                            </div>
                        @endif
                    </div>

                    @if($result['fat_distribution_label'] || $result['body_notes'])
                        <div class="pt-4 border-t border-slate-100 space-y-2">
                            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">6. Catatan Kondisi Tubuh (Catatan Pengguna)</div>
                            @if($result['fat_distribution_label'])
                                <p class="text-sm text-slate-700">Distribusi lemak: <strong>{{ $result['fat_distribution_label'] }}</strong></p>
                            @endif
                            @if($result['body_notes'])
                                <p class="text-xs text-slate-600 bg-slate-50 rounded-xl p-3 border border-slate-200">{{ $result['body_notes'] }}</p>
                            @endif
                        </div>
                    @endif

                    <div class="pt-4 border-t border-slate-100">
                        <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">7. Penjelasan &amp; Asumsi Perhitungan</div>
                        <ul class="mt-2 list-disc list-inside space-y-1 text-xs text-slate-600">
                            <li>Rumus IMT: berat badan (kg) &divide; (tinggi badan (m))&sup2; (berlaku sama untuk laki-laki dan perempuan).</li>
                            <li>{{ $result['energy']['assumption_note'] }}</li>
                            <li>Informasi ini tidak disimpan ke database secara otomatis dan bersifat edukatif, bukan diagnosis medis.</li>
                        </ul>
                    </div>

                    @auth('web')
                        <div class="pt-4 border-t border-slate-100 flex flex-wrap gap-4">
                            <a href="{{ route('pemantauan.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline">
                                Simpan &amp; pantau di Pemantauan &rarr;
                            </a>
                            @if($result['energy']['is_adult'])
                                <a href="{{ route('targets.index') }}" class="text-sm font-semibold text-slate-700 hover:text-emerald-700 hover:underline">
                                    Atur Tujuan Defisit / Surplus / Maintenance &rarr;
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="pt-4 border-t border-slate-100 text-xs text-slate-500">
                            Ingin menyimpan riwayat dan melihat grafik perkembangan? <a href="{{ route('register') }}" class="font-semibold text-emerald-700 hover:underline">Daftar akun gratis</a>.
                        </div>
                    @endauth
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 p-5 text-sm">
                <h3 class="font-bold text-slate-900 mb-3">Kategori IMT Dewasa (Kemenkes RI &ge; 18 Tahun)</h3>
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
