@props(['reward', 'points' => 0])

@php
    $canGet = $points >= $reward['cost'];
    $color  = $reward['color'] ?? 'latte';
@endphp

<div class="flex items-center gap-3 rounded-[24px] border border-line bg-surface p-3 shadow-[0_10px_26px_rgba(74,51,38,0.07)]">

    {{-- Icon tile (color + icon come from SampleData) --}}
    <span class="grid size-13 shrink-0 place-items-center rounded-[18px] bg-{{ $color }}-bg text-{{ $color }}">
        <x-icon :name="$reward['icon'] ?? 'gift'" size="24" />
    </span>

    {{-- Name + cost --}}
    <div class="flex min-w-0 flex-1 flex-col gap-0.5">
        <span class="text-[15px] font-extrabold">{{ $reward['name'] }}</span>
        <span class="text-[13px] font-bold text-muted">
            @if ($canGet)
                {{ $reward['cost'] }} pts
            @else
                {{ $reward['cost'] }} pts · {{ $reward['cost'] - $points }} more to go
            @endif
        </span>
    </div>

    {{-- Action --}}
    @if ($canGet)
        <a href="{{ route('customer.reward', $reward['id']) }}"
           class="inline-flex min-h-11 shrink-0 items-center rounded-full bg-caramel px-5 text-sm font-extrabold text-ink transition hover:bg-[#D89B62]">
            Get it
        </a>
    @else
        <span aria-disabled="true"
              class="inline-flex min-h-11 shrink-0 items-center rounded-full bg-[#F3ECE1] px-5 text-sm font-extrabold text-muted">
            Locked
        </span>
    @endif
</div>
