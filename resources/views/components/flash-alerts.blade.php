@props(['class' => ''])

@if(session('success'))
    <div {{ $attributes->merge(['class' => $class]) }}>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    </div>
@endif

@if(session('warning'))
    <div {{ $attributes->merge(['class' => $class]) }}>
        <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            {{ session('warning') }}
        </div>
    </div>
@endif

@if($errors->any())
    <div {{ $attributes->merge(['class' => $class]) }}>
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
