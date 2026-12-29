@extends('layouts.customer')

@section('title', $reward['name'])

@section('content')
    <div class="flex flex-col items-center gap-5 text-center">

        {{-- Back --}}
        <a href="{{ route('customer.home') }}"
           class="inline-flex min-h-11 items-center gap-1.5 self-start rounded-full bg-surface px-4 text-sm font-extrabold text-muted shadow-[0_2px_10px_rgba(74,51,38,0.08)] transition hover:text-ink">
            <x-icon name="arrow-left" size="18" />
            Back
        </a>

        {{-- Status --}}
        <span class="inline-flex items-center gap-1.5 rounded-full bg-matcha-bg px-3.5 py-2 text-[13px] font-extrabold tracking-wider text-matcha">
            <x-icon name="check-circle" size="16" />
            READY TO SCAN
        </span>

        {{-- Reward name --}}
        <h1 class="font-display text-[30px] font-semibold leading-tight">{{ $reward['name'] }}</h1>

        {{-- QR --}}
        <x-qr-box :code="$code" size="231" />

        {{-- Cost --}}
        <span class="rounded-full bg-honey-bg px-5 py-1.5 font-display text-[26px] font-bold">
            −{{ $reward['cost'] }} points
        </span>

        <p class="max-w-[300px] font-semibold leading-relaxed text-muted">
            Show this code to the cashier. Your points come off when it's scanned.
        </p>

        <span class="text-[13px] font-extrabold tracking-[0.08em] text-muted">CODE · {{ $code }}</span>
    </div>
@endsection
