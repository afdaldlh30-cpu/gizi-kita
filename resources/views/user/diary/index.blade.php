@extends('layouts.app')

@section('title', 'Food Diary — Gizi-Kita')

@section('content')
@php
    $prevDate = $date->copy()->subDay()->toDateString();
    $nextDate = $date->copy()->addDay()->toDateString();
    $target = $summary['target'];
    $consumed = $summary['consumed'];
    $targetCal = $summary['target_calories'];
    $remaining = $summary['remaining_calories'];
@endphp
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Food Diary Harian</h1>
            <p class="text-sm text-slate-500">Catat asupan makanan harian Anda dan pantau perbandingan terhadap target kalori.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('diary.index', ['tanggal' => $prevDate]) }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50">&larr;</a>
            <form method="GET" action="{{ route('diary.index') }}" class="flex items-center">
                <input type="date" name="tanggal" value="{{ $date->toDateString() }}" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-800">
            </form>
            <a href="{{ route('diary.index', ['tanggal' => $nextDate]) }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50">&rarr;</a>

            <form method="POST" action="{{ route('diary.copy') }}">
                @csrf
                <input type="hidden" name="from_date" value="{{ $prevDate }}">
                <input type="hidden" name="to_date" value="{{ $date->toDateString() }}">
                <button type="submit" class="px-3.5 py-2 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 text-xs font-semibold hover:bg-emerald-100 cursor-pointer">
                    Salin dari Kemarin
                </button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $summary['goal_status']['badge_class'] }}">
                    {{ $summary['goal_status']['label'] }}
                </span>
                <span class="text-xs text-slate-600">{{ $summary['goal_status']['detail'] }}</span>
            </div>
            @if($summary['tdee_calories'])
                <span class="text-xs text-slate-500">TDEE: <strong>{{ number_format($summary['tdee_calories']) }} kkal</strong> &bull; Bersih: <strong>{{ number_format($summary['net_calories']) }} kkal</strong></span>
            @endif
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
            <div>
                <div class="text-xs uppercase font-semibold text-slate-500">Target</div>
                <div class="mt-1 text-xl sm:text-2xl font-extrabold text-slate-900">{{ number_format($targetCal) }} <span class="text-xs font-normal text-slate-500">kkal</span></div>
            </div>
            <div>
                <div class="text-xs uppercase font-semibold text-slate-500">Masuk</div>
                <div class="mt-1 text-xl sm:text-2xl font-extrabold text-emerald-700">{{ number_format($consumed['calories']) }} <span class="text-xs font-normal text-slate-500">kkal</span></div>
            </div>
            <div>
                <div class="text-xs uppercase font-semibold text-slate-500">Olahraga</div>
                <div class="mt-1 text-xl sm:text-2xl font-extrabold text-sky-600">-{{ number_format($summary['burned_calories']) }} <span class="text-xs font-normal text-slate-500">kkal</span></div>
            </div>
            <div>
                <div class="text-xs uppercase font-semibold text-slate-500">Sisa</div>
                <div class="mt-1 text-xl sm:text-2xl font-extrabold {{ $remaining >= 0 ? 'text-slate-900' : 'text-rose-600' }}">{{ number_format($remaining) }} <span class="text-xs font-normal text-slate-500">kkal</span></div>
            </div>
        </div>

        <div class="grid sm:grid-cols-3 gap-4 pt-3 border-t border-slate-100 text-xs">
            @php
                $macros = [
                    ['label' => 'Karbohidrat', 'val' => $consumed['carbohydrate'], 'max' => $target?->carbohydrate_g ?? 250, 'color' => 'bg-amber-500'],
                    ['label' => 'Protein', 'val' => $consumed['protein'], 'max' => $target?->protein_g ?? 100, 'color' => 'bg-emerald-600'],
                    ['label' => 'Lemak', 'val' => $consumed['fat'], 'max' => $target?->fat_g ?? 67, 'color' => 'bg-sky-500'],
                ];
            @endphp
            @foreach($macros as $m)
                @php $pct = min(100, $m['max'] > 0 ? round($m['val'] / $m['max'] * 100) : 0); @endphp
                <div>
                    <div class="flex justify-between font-semibold text-slate-700 mb-1">
                        <span>{{ $m['label'] }}</span>
                        <span>{{ number_format($m['val'], 1) }} / {{ $m['max'] }} g</span>
                    </div>
                    <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full {{ $m['color'] }}" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="space-y-4">
        @foreach($summary['by_meal'] as $mealKey => $meal)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h2 class="font-bold text-slate-900">{{ $meal['label'] }}</h2>
                        <span class="text-xs text-slate-500">{{ number_format($meal['calories'], 0) }} kkal</span>
                    </div>
                    <button type="button" onclick="openDiaryModal('{{ $mealKey }}', '{{ $meal['label'] }}')" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 cursor-pointer">
                        + Tambah
                    </button>
                </div>

                @if($meal['logs']->isEmpty())
                    <div class="px-5 py-4 text-xs text-slate-400">Belum ada makanan dicatat untuk {{ strtolower($meal['label']) }}.</div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($meal['logs'] as $log)
                            <div class="px-5 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-sm">
                                <div>
                                    <div class="font-semibold text-slate-900">{{ $log->food->name }}</div>
                                    <div class="text-xs text-slate-500">
                                        {{ number_format($log->quantity_g, 0) }} g
                                        @if($log->serving_label) ({{ $log->serving_label }}) @endif
                                        &bull; K {{ number_format($log->carbohydrate, 1) }}g &bull; P {{ number_format($log->protein, 1) }}g &bull; L {{ number_format($log->fat, 1) }}g
                                    </div>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                                    <span class="font-bold text-emerald-700">{{ number_format($log->calories, 0) }} kkal</span>
                                    <form method="POST" action="{{ route('diary.update', $log) }}" class="flex flex-wrap items-center gap-1.5">
                                        @csrf
                                        @method('PUT')
                                        <select name="meal_type" class="rounded-lg border border-slate-200 px-2 py-1 text-xs">
                                            @foreach(\App\Services\DailySummaryService::MEAL_TYPES as $mKey => $mLabel)
                                                <option value="{{ $mKey }}" @selected($log->meal_type === $mKey)>{{ $mLabel }}</option>
                                            @endforeach
                                        </select>
                                        <input type="number" step="1" min="1" max="5000" name="quantity_g" value="{{ number_format($log->quantity_g, 0, '.', '') }}" class="w-16 rounded-lg border border-slate-200 px-2 py-1 text-xs text-right">
                                        <button type="submit" class="text-xs font-semibold text-slate-600 hover:text-emerald-700 cursor-pointer">Ubah</button>
                                    </form>
                                    <form method="POST" action="{{ route('diary.destroy', $log) }}" onsubmit="return confirm('Hapus catatan makanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <x-disclaimer :text="$disclaimer" />
</div>

<div id="diary-modal" class="hidden fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-900">Tambah ke <span id="modal-meal-label">Diary</span></h3>
            <button type="button" onclick="closeDiaryModal()" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
        </div>

        <div class="flex flex-wrap gap-2 border-b border-slate-200 pb-2 text-xs font-semibold">
            <button type="button" onclick="switchTab('search')" id="tab-btn-search" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white cursor-pointer">Cari Makanan</button>
            <button type="button" onclick="switchTab('recent')" id="tab-btn-recent" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 cursor-pointer">Terakhir</button>
            <button type="button" onclick="switchTab('favorite')" id="tab-btn-favorite" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 cursor-pointer">Favorit</button>
            <button type="button" onclick="switchTab('recipe')" id="tab-btn-recipe" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 cursor-pointer">Resep Saya</button>
        </div>

        <div id="tab-search" class="space-y-3">
            <input type="text" id="food-search-input" placeholder="Ketik nama makanan (mis. Nasi, Ayam, Tempe)..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-emerald-500 focus:outline-none">
            <div id="food-search-results" class="max-h-52 overflow-y-auto divide-y divide-slate-100 border border-slate-200 rounded-xl text-sm">
                <div class="p-3 text-xs text-slate-400">Ketik minimal 1 huruf untuk mencari dari 5.200+ makanan...</div>
            </div>
        </div>

        <div id="tab-recent" class="hidden max-h-52 overflow-y-auto divide-y divide-slate-100 border border-slate-200 rounded-xl text-sm">
            @forelse($recentFoods as $rf)
                <button type="button" data-food="{{ json_encode(['id' => $rf->id, 'name' => $rf->name, 'serving_size_g' => (float) $rf->serving_size_g, 'calories' => (float) $rf->calories, 'protein' => (float) $rf->protein, 'carbohydrate' => (float) $rf->carbohydrate, 'fat' => (float) $rf->fat, 'servings' => $rf->servings]) }}" onclick="selectFood(JSON.parse(this.dataset.food))" class="w-full text-left px-3 py-2.5 hover:bg-emerald-50 flex justify-between items-center cursor-pointer">
                    <span class="font-medium text-slate-800">{{ $rf->name }}</span>
                    <span class="text-xs text-emerald-700 font-semibold">{{ number_format($rf->calories, 0) }} kkal</span>
                </button>
            @empty
                <div class="p-3 text-xs text-slate-400">Belum ada makanan yang baru dicatat.</div>
            @endforelse
        </div>

        <div id="tab-favorite" class="hidden max-h-52 overflow-y-auto divide-y divide-slate-100 border border-slate-200 rounded-xl text-sm">
            @forelse($favoriteFoods as $ff)
                <button type="button" data-food="{{ json_encode(['id' => $ff->id, 'name' => $ff->name, 'serving_size_g' => (float) $ff->serving_size_g, 'calories' => (float) $ff->calories, 'protein' => (float) $ff->protein, 'carbohydrate' => (float) $ff->carbohydrate, 'fat' => (float) $ff->fat, 'servings' => $ff->servings]) }}" onclick="selectFood(JSON.parse(this.dataset.food))" class="w-full text-left px-3 py-2.5 hover:bg-emerald-50 flex justify-between items-center cursor-pointer">
                    <span class="font-medium text-slate-800">{{ $ff->name }}</span>
                    <span class="text-xs text-emerald-700 font-semibold">{{ number_format($ff->calories, 0) }} kkal</span>
                </button>
            @empty
                <div class="p-3 text-xs text-slate-400">Belum ada makanan favorit.</div>
            @endforelse
        </div>

        <div id="tab-recipe" class="hidden max-h-52 overflow-y-auto divide-y divide-slate-100 border border-slate-200 rounded-xl text-sm">
            @forelse($recipes as $rec)
                @php $recNut = $rec->perServingNutrition(); @endphp
                <form method="POST" action="{{ route('recipes.add-to-diary', $rec) }}" class="px-3 py-2.5 flex flex-wrap items-center justify-between gap-2 hover:bg-emerald-50/50">
                    @csrf
                    <input type="hidden" name="logged_at" value="{{ $date->toDateString() }}">
                    <input type="hidden" name="meal_type" class="recipe-meal-type-input" value="breakfast">
                    <div>
                        <div class="font-medium text-slate-800">{{ $rec->name }}</div>
                        <div class="text-xs text-slate-500">{{ number_format($recNut['calories'], 0) }} kkal/porsi</div>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="number" step="0.25" min="0.25" max="20" name="portions" value="1" class="w-16 rounded-lg border border-slate-300 px-2 py-1 text-xs text-right" title="Porsi">
                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 cursor-pointer">+ Pilih</button>
                    </div>
                </form>
            @empty
                <div class="p-3 text-xs text-slate-400">Belum ada resep pribadi. Buat di menu Resep.</div>
            @endforelse
        </div>

        <form method="POST" action="{{ route('diary.store') }}" id="diary-store-form" class="hidden pt-3 border-t border-slate-200 space-y-3">
            @csrf
            <input type="hidden" name="food_id" id="selected-food-id">
            <input type="hidden" name="logged_at" value="{{ $date->toDateString() }}">
            <input type="hidden" name="meal_type" id="selected-meal-type">
            <input type="hidden" name="serving_label" id="selected-serving-label">

            <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-3">
                <div class="text-xs text-emerald-700 font-semibold">Makanan dipilih:</div>
                <div id="selected-food-name" class="font-bold text-slate-900"></div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Porsi Cepat</label>
                    <select id="serving-select" onchange="applyServing()" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Jumlah (gram)</label>
                    <input type="number" step="0.1" min="0.1" max="5000" name="quantity_g" id="selected-quantity-g" oninput="updatePreview()" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                </div>
            </div>

            <div id="nutrition-preview" class="text-xs text-slate-600 bg-slate-50 rounded-xl p-2.5 text-center font-medium"></div>

            <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 cursor-pointer">
                Simpan ke Diary
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let currentFood = null;
    let searchTimer = null;

    function openDiaryModal(mealKey, mealLabel) {
        document.getElementById('selected-meal-type').value = mealKey;
        document.querySelectorAll('.recipe-meal-type-input').forEach(el => {
            el.value = mealKey;
        });
        document.getElementById('modal-meal-label').textContent = mealLabel;
        document.getElementById('diary-modal').classList.remove('hidden');
        document.getElementById('food-search-input').focus();
    }

    function closeDiaryModal() {
        document.getElementById('diary-modal').classList.add('hidden');
    }

    function switchTab(tab) {
        ['search', 'recent', 'favorite', 'recipe'].forEach(t => {
            document.getElementById('tab-' + t).classList.toggle('hidden', t !== tab);
            const btn = document.getElementById('tab-btn-' + t);
            btn.className = t === tab
                ? 'px-3 py-1.5 rounded-lg bg-emerald-600 text-white cursor-pointer'
                : 'px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 cursor-pointer';
        });
        if (tab === 'recipe') {
            document.getElementById('diary-store-form').classList.add('hidden');
        }
    }

    function selectFood(food) {
        currentFood = food;
        document.getElementById('selected-food-id').value = food.id;
        document.getElementById('selected-food-name').textContent = food.name;

        const select = document.getElementById('serving-select');
        select.innerHTML = `<option value="${food.serving_size_g}" data-label="${food.serving_size_g} g">Standar (${food.serving_size_g} g)</option>`;
        (food.servings || []).forEach(s => {
            select.innerHTML += `<option value="${s.grams}" data-label="${s.label}">${s.label} (${s.grams} g)</option>`;
        });

        document.getElementById('selected-quantity-g').value = food.serving_size_g;
        document.getElementById('selected-serving-label').value = `${food.serving_size_g} g`;
        document.getElementById('diary-store-form').classList.remove('hidden');
        updatePreview();
    }

    function applyServing() {
        const select = document.getElementById('serving-select');
        const opt = select.options[select.selectedIndex];
        document.getElementById('selected-quantity-g').value = select.value;
        document.getElementById('selected-serving-label').value = opt.dataset.label || '';
        updatePreview();
    }

    function updatePreview() {
        if (!currentFood) return;
        const qty = parseFloat(document.getElementById('selected-quantity-g').value) || 0;
        const ratio = qty / (currentFood.serving_size_g || 100);
        const kcal = (currentFood.calories * ratio).toFixed(0);
        const c = (currentFood.carbohydrate * ratio).toFixed(1);
        const p = (currentFood.protein * ratio).toFixed(1);
        const f = (currentFood.fat * ratio).toFixed(1);
        document.getElementById('nutrition-preview').textContent = `Perkiraan: ${kcal} kkal • Karbo ${c} g • Protein ${p} g • Lemak ${f} g`;
    }

    document.getElementById('food-search-input').addEventListener('input', function (e) {
        const q = e.target.value.trim();
        clearTimeout(searchTimer);
        const box = document.getElementById('food-search-results');
        if (q.length < 1) {
            box.innerHTML = '<div class="p-3 text-xs text-slate-400">Ketik minimal 1 huruf untuk mencari...</div>';
            return;
        }
        searchTimer = setTimeout(async () => {
            const res = await fetch(`{{ route('api.foods.search') }}?q=${encodeURIComponent(q)}`);
            const items = await res.json();
            if (!items.length) {
                box.innerHTML = '<div class="p-3 text-xs text-slate-400">Makanan tidak ditemukan.</div>';
                return;
            }
            box.innerHTML = '';
            items.forEach(item => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'w-full text-left px-3 py-2.5 hover:bg-emerald-50 flex justify-between items-center cursor-pointer';
                btn.innerHTML = `<div><div class="font-medium text-slate-800">${item.name}</div><div class="text-xs text-slate-400">${item.category ?? ''}</div></div><span class="text-xs text-emerald-700 font-semibold">${Math.round(item.calories)} kkal</span>`;
                btn.onclick = () => selectFood(item);
                box.appendChild(btn);
            });
        }, 250);
    });
</script>
@endpush
