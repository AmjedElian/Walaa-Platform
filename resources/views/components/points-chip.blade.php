@props(['points', 'sign' => '+', 'unit' => 'pt'])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-full bg-honey-bg px-2.5 py-1 text-xs font-extrabold text-honey']) }}>
    <x-icon name="star" size="13" stroke-width="0" fill="currentColor" />
    {{ $sign }}{{ $points }} {{ $unit }}
</span>