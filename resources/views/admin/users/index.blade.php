@extends('layouts.admin')

@section('title', 'Kelola Pengguna — Admin Gizi-Kita')
@section('header', 'Kelola Pengguna')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3 text-left font-semibold">Nama</th>
                    <th class="px-5 py-3 text-left font-semibold">Email</th>
                    <th class="px-5 py-3 text-center font-semibold">Usia / JK</th>
                    <th class="px-5 py-3 text-right font-semibold">Pengukuran</th>
                    <th class="px-5 py-3 text-left font-semibold">Status</th>
                    <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $user)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 font-semibold text-slate-900">{{ $user->name }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $user->email }}</td>
                        <td class="px-5 py-3 text-center text-slate-600">{{ $user->age ?? '-' }} th ({{ $user->gender ?? '-' }})</td>
                        <td class="px-5 py-3 text-right text-slate-600">{{ $user->measurements_count }}</td>
                        <td class="px-5 py-3">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $user->email_verified_at ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $user->email_verified_at ? 'Terverifikasi' : 'Belum Verifikasi' }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap space-x-3">
                            <a href="{{ route('admin.pengguna.edit', $user) }}" class="text-xs font-semibold text-emerald-700 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.pengguna.destroy', $user) }}" class="inline" onsubmit="return confirm('Hapus pengguna ini beserta seluruh data pengukurannya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
        <div class="px-5 py-3 border-t border-slate-100">{{ $users->links() }}</div>
    @endif
</div>
@endsection
