@extends('layouts.cashier')

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1.65fr)_minmax(320px,1fr)] items-start gap-6">

    <section class="min-w-0 space-y-5">

        <div>
            <h1 class="font-display text-3xl font-semibold text-ink">
                Rewards
            </h1>

            <p class="mt-2 text-muted">
                Add treats customers can get with their points.
            </p>
        </div>

        {{-- Add Reward Button --}}
        <a href="{{ route('rewards.create') }}"
           class="btn-primary">
            + Add reward
        </a>

        {{-- Rewards List --}}
        <div class="space-y-3">

            @forelse($rewards as $reward)

                <x-reward-row :reward="$reward" />

            @empty

                <p class="text-muted">
                    No rewards available.
                </p>

            @endforelse

        </div>

    </section>

    {{-- Scan Panel --}}
    <aside class="min-w-0">
        @include('cashier.partials.scan-panel')
    </aside>

</div>

@endsection