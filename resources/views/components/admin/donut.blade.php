@props(['segments' => [], 'center' => null, 'subtitle' => null])

<div class="relative">
    <svg viewBox="0 0 42 42" class="h-36 w-36 -rotate-90">
        <circle cx="21" cy="21" r="15.9155" fill="none" stroke="#eef1f5" stroke-width="5"/>
        @php $offset = 25; @endphp
        @foreach ($segments as $segment)
            <circle cx="21" cy="21" r="15.9155" fill="none" stroke="{{ $segment['color'] }}" stroke-width="5"
                stroke-dasharray="{{ $segment['percent'] }} {{ 100 - $segment['percent'] }}" stroke-dashoffset="{{ $offset }}"/>
            @php $offset -= $segment['percent']; @endphp
        @endforeach
    </svg>
    <div class="absolute inset-0 flex flex-col items-center justify-center">
        <span class="text-lg font-bold tabular-nums text-ecpg-navy">{{ $center }}</span>
        @if ($subtitle)
            <span class="text-[8px] font-semibold uppercase tracking-wider text-gray-400">{{ $subtitle }}</span>
        @endif
    </div>
</div>
