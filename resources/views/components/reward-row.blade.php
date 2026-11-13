
@props(['reward'])

@php
    $icon = match($reward['name']) {
        'Free Latte' => 'coffee',
        'Free Croissant' => 'cookie',
        'Cheesecake Slice' => 'cake',
        'Walaa Mug' => 'gift',
        'Blueberry Muffin' => 'cookie',
        default => 'gift',
    };

    $tileColor = match($reward['name']) {
        'Free Latte' => 'bg-latte-bg text-latte',
        'Free Croissant' => 'bg-latte-bg text-latte',
        'Cheesecake Slice' => 'bg-rose-bg text-rose',
        'Walaa Mug' => 'bg-matcha-bg text-matcha',
        default => 'bg-[#ECE7DD] text-muted',
    };
@endphp

<div class="flex flex-wrap items-center gap-4 rounded-[24px] border border-line bg-surface p-4 shadow-sm
    @if(! $reward['active']) opacity-50 @endif">

    {{-- Reward Icon --}}
    <div class="flex h-[52px] w-[52px] shrink-0 items-center justify-center rounded-[18px] {{ $tileColor }}">
        <x-icon :name="$icon" />
    </div>

    {{-- Reward Name and Stock --}}
    <div class="min-w-[120px] flex-1">

        <h3 class="font-bold text-ink">
            {{ $reward['name'] }}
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
    <x-points-chip :points="$reward['cost']" />

    {{-- Active Switch --}}
    <button type="button"
        role="switch"
        aria-label="Show to customers"
        aria-checked="{{ $reward['active'] ? 'true' : 'false' }}"
        class="flex h-8 w-[52px] shrink-0 items-center rounded-full p-1
        {{ $reward['active'] ? 'bg-[#6E8B4E]' : 'bg-[#D9CCBA]' }}">

        <span class="h-6 w-6 rounded-full bg-white shadow-sm
            {{ $reward['active'] ? 'ml-auto' : 'mr-auto' }}">
        </span>
    </button>

    {{-- Edit and Delete --}}
    <div class="flex gap-2">

        <button type="button"
            aria-label="Edit reward"
            class="flex h-11 w-11 items-center justify-center rounded-full bg-[#F3ECE1] text-muted">
            <x-icon name="pencil" />
        </button>

        <button type="button"
            aria-label="Delete reward"
            class="flex h-11 w-11 items-center justify-center rounded-full bg-[#F3ECE1] text-muted">
            <x-icon name="trash" />
        </button>

    </div>

</div>
