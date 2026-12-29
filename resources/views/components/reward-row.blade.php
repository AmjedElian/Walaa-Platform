@props(['reward'])

@php
    $icon = $reward['icon'] ?? 'gift';
    $color = $reward['color'] ?? 'latte';
    $tileColor = "bg-{$color}-bg text-{$color}";
@endphp

<div id="reward-{{ $reward['id'] }}" class="scroll-mt-6 flex flex-wrap items-center gap-4 rounded-[24px] border border-line bg-surface p-4 shadow-sm
    @if(! $reward['active']) opacity-50 @endif">

    {{-- Reward Icon --}}
    <div class="flex h-[52px] w-[52px] shrink-0 items-center justify-center rounded-[18px] {{ $tileColor }}">
        <x-icon :name="$icon" />
    </div>

    {{-- Reward Name and Stock --}}
    <div class="min-w-[120px] flex-1">

        <h3 class="font-bold text-ink">
            <a href="{{ route('rewards.show', $reward) }}"
               class="hover:underline">
                {{ $reward['name'] }}
            </a>
        </h3>

        <p class="mt-1 flex items-center gap-1 text-sm text-muted">
            <x-icon name="package" />

            @if(is_null($reward['stock']))
                Unlimited

            @elseif($reward['stock'] == 0)
                <span class="font-bold text-rose">
                    Out of stock
                </span>

            @else
                {{ $reward['stock'] }} left
            @endif
        </p>

    </div>

    {{-- Points --}}
    <x-points-chip :points="$reward['cost']" sign="" unit="pts" />

    {{-- Active Switch --}}
    <form method="POST" action="{{ route('rewards.toggle', $reward) }}" class="flex">
        @csrf
        @method('PATCH')
        <button type="submit"
            role="switch"
            aria-label="Show to customers"
            aria-checked="{{ $reward['active'] ? 'true' : 'false' }}"
            class="flex h-8 w-[52px] shrink-0 cursor-pointer items-center rounded-full p-1
            {{ $reward['active'] ? 'bg-[#6E8B4E]' : 'bg-[#D9CCBA]' }}">

            <span class="h-6 w-6 rounded-full bg-white shadow-sm
                {{ $reward['active'] ? 'ml-auto' : 'mr-auto' }}">
            </span>
        </button>
    </form>

    {{-- Edit and Delete --}}
    <div class="flex gap-2">

        <a href="{{ route('rewards.edit', $reward) }}"
            aria-label="Edit reward"
            class="flex h-11 w-11 items-center justify-center rounded-full bg-[#F3ECE1] text-muted">
            <x-icon name="pencil" />
        </a>

        <form method="POST" action="{{ route('rewards.destroy', $reward['id']) }}"
            onsubmit="return confirm('Delete this reward?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                aria-label="Delete reward"
                class="flex h-11 w-11 items-center justify-center rounded-full bg-[#F3ECE1] text-muted">
                <x-icon name="trash" />
            </button>
        </form>

    </div>

</div>