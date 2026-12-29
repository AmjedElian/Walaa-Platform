@extends('layouts.base')

@section('title', 'Page Not Found')

@section('body')
    <main class="grid min-h-screen place-items-center px-6 py-12">
        <section class="w-full max-w-xl rounded-[32px] border border-line bg-surface px-8 py-12 text-center shadow-sm">
            <div class="mx-auto grid size-20 rotate-6 place-items-center rounded-[24px] bg-honey-bg text-5xl shadow-lg">
                ☕
            </div>

            <p class="mt-6 font-display text-7xl font-bold text-espresso">404</p>
            <h1 class="mt-2 font-display text-3xl font-semibold text-ink">
                This cup is not on the menu
            </h1>
            <p class="mx-auto mt-3 max-w-md text-muted">
                The page you are looking for could not be found or may no longer exist.
            </p>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ url()->previous() }}"
                   class="rounded-full border border-line bg-surface px-6 py-3 font-bold text-ink">
                    Go Back
                </a>
                <a href="{{ route('rewards.index') }}"
                   class="rounded-full bg-espresso px-6 py-3 font-bold text-foam">
                    Rewards
                </a>
            </div>
        </section>
    </main>
@endsection
