@extends('layouts.app')

@section('title', 'Profil Saya — Gizi-Kita')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <h1 class="text-2xl font-bold text-slate-900">Pengaturan Profil</h1>
        <p class="mt-1 text-sm text-slate-500">Perbarui informasi pribadi dan kata sandi akun Anda.</p>

        <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal Lahir</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Jenis Kelamin</label>
                    <select name="gender" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                        <option value="L" @selected(old('gender', $user->gender) === 'L')>Laki-laki</option>
                        <option value="P" @selected(old('gender', $user->gender) === 'P')>Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tinggi Badan (cm)</label>
                    <input type="number" step="0.1" min="100" max="250" name="height_cm" value="{{ old('height_cm', $user->profile?->height_cm) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Berat Badan (kg)</label>
                    <input type="number" step="0.1" min="20" max="300" name="weight_kg" value="{{ old('weight_kg', $user->profile?->weight_kg) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tingkat Aktivitas</label>
                    <select name="activity_level" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                        <option value="">-- Pilih Aktivitas --</option>
                        @foreach(\App\Services\NutritionService::ACTIVITY_LABELS as $key => $label)
                            <option value="{{ $key }}" @selected(old('activity_level', $user->activity_level) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tujuan</label>
                    <select name="goal" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                        <option value="">-- Pilih Tujuan --</option>
                        @foreach(\App\Services\NutritionService::GOAL_LABELS as $key => $label)
                            <option value="{{ $key }}" @selected(old('goal', $user->goal) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi Baru (opsional)</label>
                    <input type="password" name="password" minlength="8" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" minlength="8" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-emerald-500 focus:outline-none">
                </div>
            </div>
            <p class="text-xs text-slate-500">Jika ingin mengganti kata sandi: minimal 8 karakter, wajib mengandung huruf besar, huruf kecil, angka, dan karakter khusus (mis. <code>GiziKita1!</code>).</p>

            <div class="pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-semibold text-sm hover:bg-emerald-700 transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <div class="mt-6 bg-white rounded-2xl border border-rose-200 p-6 sm:p-8 shadow-sm">
        <h2 class="text-lg font-bold text-rose-700">Hapus Akun &amp; Data Pribadi</h2>
        <p class="mt-1 text-sm text-slate-600">Sesuai perlindungan data pribadi, Anda dapat menghapus akun beserta seluruh riwayat pengukuran, food diary, target, olahraga, dan resep secara permanen.</p>

        <form method="POST" action="{{ route('profile.destroy') }}" class="mt-4 flex flex-col sm:flex-row gap-3" onsubmit="return confirm('Yakin ingin menghapus akun dan seluruh data pribadi Anda secara permanen?')">
            @csrf
            @method('DELETE')
            <input type="password" name="delete_password" required placeholder="Masukkan kata sandi untuk konfirmasi" class="flex-1 rounded-xl border border-rose-300 px-3.5 py-2 text-sm">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 text-white text-sm font-semibold hover:bg-rose-700 cursor-pointer">
                Hapus Akun Permanen
            </button>
        </form>
    </div>
</div>
@endsection
