@props(['card'])

@php
    $value = $card['value'];
    $delta = $card['delta'];
    $invert = $card['invert'];

    $display = match (true) {
        $value === null => 'No data',
        str_contains($card['key'], 'rate') => $value.'%',
        $card['key'] === 'response' => $value.' h',
        default => number_format((float) $value, fmod((float) $value, 1) !== 0.0 ? 1 : 0),
    };

    $deltaClass = match (true) {
        $delta === null => 'text-gray-300',
        $invert ? $delta < 0 : $delta > 0 => 'text-emerald-600',
        $invert ? $delta > 0 : $delta < 0 => 'text-red-500',
        default => 'text-gray-400',
    };
    $deltaArrow = $delta === null ? '—' : ($delta > 0 ? '↑' : ($delta < 0 ? '↓' : '→'));
@endphp

<div title="{{ $card['hint'] ?? 'Computed from real records' }}"
    class="rounded-xl border border-gray-200/80 bg-white p-4 transition hover:border-ecpg-orange/40 hover:shadow-sm">
    <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-gray-400">{{ $card['label'] }}</p>
    <div class="mt-1.5 flex items-end justify-between gap-2">
        <p class="text-xl font-bold tabular-nums {{ $value === null ? 'text-gray-300' : 'text-ecpg-navy' }}">{{ $display }}</p>
        <span class="{{ $deltaClass }} text-[10px] font-semibold">{{ $deltaArrow }}{{ $delta === null ? '' : ' '.abs($delta).'%' }}</span>
    </div>
    <p class="mt-0.5 text-[9px] text-gray-400">vs previous period</p>
</div>
