
@extends('layouts.cashier')

@section('content')

<main class="mx-auto max-w-[1200px] px-6 py-9">

    <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1.65fr)_minmax(320px,1fr)] items-start gap-6">

        {{-- LEFT SIDE: Rewards --}}
        <section class="min-w-0 space-y-5">

            <div>
                <h1 class="font-display text-3xl font-semibold text-ink">
                    Rewards
                </h1>

                <p class="mt-2 text-muted">
                    Add treats customers can get with their points.
                </p>
            </div>

            {{-- Add Reward Form --}}
            <form class="flex flex-wrap items-end gap-3 rounded-[28px] border border-line bg-surface p-5 shadow-sm">

                <div class="min-w-[180px] flex-[2]">
                    <label class="mb-2 block font-bold">
                        Reward name
                    </label>

                    <input type="text"
                           placeholder="e.g. Free Latte"
                           class="w-full rounded-[18px] border-2 border-line p-3">
                </div>

                <div class="min-w-[100px] flex-1">
                    <label class="mb-2 block font-bold">
                        Points
                    </label>

                    <input type="number"
                           placeholder="10"
                           class="w-full rounded-[18px] border-2 border-line p-3">
                </div>

                <div class="min-w-[100px] flex-1">
                    <label class="mb-2 block font-bold">
                        Stock
                    </label>

                    <input type="number"
                           placeholder="50"
                           class="w-full rounded-[18px] border-2 border-line p-3">
                </div>

                <button type="button"
                        class="rounded-full bg-espresso px-6 py-3 font-bold text-foam">
                    + Add
                </button>

            </form>

            {{-- Rewards List --}}
            <div class="space-y-3">

                @foreach($rewards as $reward)

                    <x-reward-row :reward="$reward" />

                @endforeach

            </div>

        </section>

        {{-- RIGHT SIDE: Scan Panel --}}
        <aside class="min-w-0">

            @include('cashier.partials.scan-panel')

        </aside>

    </div>

</main>

@endsection
