@extends('layouts.app')

@section('title', 'Pemantauan Gizi & Grafik IMT — Gizi-Kita')

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Pemantauan Berat &amp; Tinggi Badan</h1>
        <p class="mt-1 text-sm text-slate-600">Catat pengukuran secara rutin untuk memantau tren berat badan dan IMT Anda.</p>
    </div>

    <form method="POST" action="{{ route('pemantauan.store') }}" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        @csrf
        <h2 class="font-bold text-slate-900 mb-4">Catat Pengukuran Baru</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal</label>
                <input type="date" name="measured_at" value="{{ old('measured_at', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Berat Badan (kg)</label>
                <input type="number" step="0.1" min="20" max="300" name="weight_kg" value="{{ old('weight_kg') }}" required placeholder="60.5" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tinggi Badan (cm)</label>
                <input type="number" step="0.1" min="100" max="250" name="height_cm" value="{{ old('height_cm') }}" required placeholder="165" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan (opsional)</label>
                <input type="text" name="note" value="{{ old('note') }}" maxlength="255" placeholder="Mis. Pagi sebelum sarapan" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
            </div>
            <div>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 text-white font-semibold text-sm hover:bg-emerald-700 transition cursor-pointer">
                    Simpan Data
                </button>
            </div>
        </div>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="font-bold text-slate-900 mb-4">Grafik Perkembangan Berat Badan &amp; IMT</h2>
        @if($chartData->isNotEmpty())
            <div class="h-72">
                <canvas id="monitoringChart"></canvas>
            </div>
        @else
            <p class="text-sm text-slate-500 py-8 text-center">Belum ada data untuk ditampilkan pada grafik.</p>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="font-bold text-slate-900">Riwayat Pengukuran</h2>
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
                        <th class="px-5 py-3 text-left font-semibold">Catatan</th>
                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($measurements as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3">{{ $item->measured_at->format('d M Y') }}</td>
                            <td class="px-5 py-3 text-right font-medium">{{ $item->weight_kg }}</td>
                            <td class="px-5 py-3 text-right">{{ $item->height_cm }}</td>
                            <td class="px-5 py-3 text-right font-bold text-slate-900">{{ number_format($item->bmi, 1, ',', '.') }}</td>
                            <td class="px-5 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">{{ $item->bmi_category }}</span>
                            </td>
                            <td class="px-5 py-3 text-slate-500">{{ $item->note ?? '-' }}</td>
                            <td class="px-5 py-3 text-right whitespace-nowrap space-x-2">
                                <button type="button" onclick="openEditModal({{ $item->id }}, '{{ $item->measured_at->format('Y-m-d') }}', '{{ $item->weight_kg }}', '{{ $item->height_cm }}', @js($item->note ?? ''))" class="text-xs font-semibold text-emerald-700 hover:underline cursor-pointer">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('pemantauan.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus data pengukuran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-slate-500">Belum ada catatan pengukuran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($measurements->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $measurements->links() }}
            </div>
        @endif
    </div>

    @include('components.disclaimer')
</div>

{{-- Modal Edit Pengukuran --}}
<div id="editModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-lg text-slate-900">Edit Pengukuran</h3>
            <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">&times;</button>
        </div>
        <form id="editForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal</label>
                <input type="date" id="edit_measured_at" name="measured_at" max="{{ date('Y-m-d') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Berat (kg)</label>
                    <input type="number" step="0.1" min="20" max="300" id="edit_weight_kg" name="weight_kg" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Tinggi (cm)</label>
                    <input type="number" step="0.1" min="100" max="250" id="edit_height_cm" name="height_cm" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan</label>
                <input type="text" id="edit_note" name="note" maxlength="255" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-200 text-sm">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 cursor-pointer">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openEditModal(id, date, weight, height, note) {
        const form = document.getElementById('editForm');
        form.action = '/pemantauan/' + id;
        document.getElementById('edit_measured_at').value = date;
        document.getElementById('edit_weight_kg').value = weight;
        document.getElementById('edit_height_cm').value = height;
        document.getElementById('edit_note').value = note;
        document.getElementById('editModal').classList.remove('hidden');
    }

    @if($chartData->isNotEmpty())
    new Chart(document.getElementById('monitoringChart'), {
        type: 'line',
        data: {
            labels: @json($chartData->map(fn ($m) => $m->measured_at->format('d M Y'))),
            datasets: [
                {
                    label: 'Berat Badan (kg)',
                    data: @json($chartData->pluck('weight_kg')->map(fn ($v) => (float) $v)),
                    borderColor: '#059669',
                    backgroundColor: 'rgba(5, 150, 105, 0.1)',
                    yAxisID: 'yWeight',
                    tension: 0.3,
                },
                {
                    label: 'IMT',
                    data: @json($chartData->pluck('bmi')->map(fn ($v) => (float) $v)),
                    borderColor: '#0284c7',
                    backgroundColor: 'rgba(2, 132, 199, 0.1)',
                    yAxisID: 'yBmi',
                    tension: 0.3,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            scales: {
                yWeight: { type: 'linear', position: 'left', title: { display: true, text: 'Berat (kg)' } },
                yBmi: { type: 'linear', position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'IMT' } }
            }
        }
    });
    @endif
</script>
@endpush
