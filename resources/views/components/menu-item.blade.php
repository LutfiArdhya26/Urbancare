@props(['item', 'varian' => 'sidebar'])

@php
    $ada = \Illuminate\Support\Facades\Route::has($item['route']);
    $pola = [$item['route'], str_replace('.index', '.*', $item['route'])];
    $aktif = $ada && request()->routeIs(...$pola);

    $dasar = $varian === 'sidebar'
        ? 'flex items-center justify-between rounded-lg px-3 py-2 text-sm'
        : 'inline-flex items-center gap-1 rounded-lg px-3 py-2 text-sm';
@endphp

@if ($ada)
    <a href="{{ route($item['route']) }}"
       @if ($aktif) aria-current="page" @endif
       class="{{ $dasar }} {{ $aktif ? 'bg-brand-600 font-semibold text-white' : 'text-gray-700 hover:bg-brand-50' }}">
        {{ $item['label'] }}
    </a>
@else
    <span class="{{ $dasar }} cursor-not-allowed text-gray-400" title="Fitur ini belum tersedia">
        {{ $item['label'] }}
        <span class="ml-1 rounded bg-gray-100 px-1.5 py-0.5 text-[10px] font-medium uppercase tracking-wide text-gray-500">Segera</span>
    </span>
@endif
