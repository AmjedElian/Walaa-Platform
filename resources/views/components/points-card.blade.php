@props(['points' => 0])

<div {{ $attributes->merge(['class' => 'relative flex flex-col gap-1.5 overflow-hidden rounded-[30px] bg-linear-to-br from-[#4A3326] to-[#7A5136] p-6 text-foam shadow-[0_14px_30px_rgba(74,51,38,0.3)]']) }}>

    {{-- Decorative cup (big, faded, top right) --}}
    <x-icon name="coffee" size="140" stroke-width="1.5"
            class="pointer-events-none absolute -right-6 -top-5 rotate-12 text-foam/15" />

    <span class="text-[15px] font-bold text-[#F1DCC2]">Your points</span>

    <span class="font-display text-[66px] font-bold leading-none">{{ $points }}</span>

    <span class="mt-2 inline-flex items-center gap-1.5 self-start rounded-full bg-honey-bg px-3 py-1.5 text-[13px] font-extrabold text-ink">
        <x-icon name="star" size="13" stroke-width="0" fill="currentColor" />
        Up to 3 points per visit
    </span>
</div>
