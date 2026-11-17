@extends('layouts.customer')

@section('title', 'My points')

@section('content')
    <div class="flex flex-col gap-5">

        {{-- Greeting + logout --}}
        <header class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="grid size-12 place-items-center rounded-[18px] bg-rose-bg font-display text-xl font-bold text-rose">
                    {{ strtoupper(substr($customer['name'], 0, 1)) }}
                </span>
                <div class="flex flex-col">
                    <span class="text-sm font-bold text-muted">{{ $greeting }}</span>
                    <span class="font-display text-[22px] font-semibold leading-tight">{{ explode(' ', $customer['name'])[0] }}</span>
                </div>
            </div>

            <a href="{{ route('login') }}" aria-label="Log out"
               class="grid size-12 place-items-center rounded-full bg-surface text-muted shadow-[0_2px_10px_rgba(74,51,38,0.08)] transition hover:text-ink">
                <x-icon name="log-out" size="20" />
            </a>
        </header>

        {{-- Points --}}
        <x-points-card :points="$customer['points']" />

        {{-- Scan button --}}
        <a href="{{ route('customer.scan') }}" class="btn-primary min-h-[58px] w-full text-base">
            <x-icon name="scan-line" size="22" />
            Scan QR to collect points
        </a>

        {{-- Rewards --}}
        <section class="flex flex-col gap-3">
            <h2 class="font-display text-[22px] font-semibold">Treats for you</h2>

            @foreach ($rewards as $reward)
                <x-reward-card :reward="$reward" :points="$customer['points']" />
            @endforeach
        </section>
    </div>
@endsection
