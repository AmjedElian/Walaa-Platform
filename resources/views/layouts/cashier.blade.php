@extends('layouts.base')

@section('body')
    @php
        $cashier = \App\Support\SampleData::cashier();
        $tabs = [
            ['route' => 'cashier.qr',      'label' => 'Generate QR', 'icon' => 'qr-code'],
            ['route' => 'rewards.index',   'label' => 'Rewards',     'icon' => 'gift'],
        ];
    @endphp

    <header class="border-b border-line bg-surface">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-6 py-3">

            <a href="{{ route('cashier.qr') }}" class="flex items-center gap-3 font-display text-2xl font-bold">
                <span class="grid size-11 -rotate-6 place-items-center rounded-2xl bg-espresso text-foam shadow-lg shadow-espresso/30">W</span>
                Walaa
                <span class="rounded-full bg-matcha-bg px-2.5 py-1 font-sans text-xs font-extrabold tracking-wider text-matcha">CASHIER</span>
            </a>

            <nav aria-label="Cashier" class="flex gap-1 rounded-full bg-[#F6EFE4] p-1">
                @foreach ($tabs as $tab)
                    <a href="{{ route($tab['route']) }}"
                       @class([
                           'flex min-h-11 items-center gap-2 rounded-full px-4 text-sm font-extrabold transition',
                           'bg-espresso text-foam'                    => request()->routeIs($tab['route']),
                           'text-muted hover:bg-line/60 hover:text-ink' => ! request()->routeIs($tab['route']),
                       ])>
                        <x-icon :name="$tab['icon']" size="18" />
                        {{ $tab['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2 font-bold">
                <span class="grid size-10 place-items-center rounded-2xl bg-honey-bg font-display text-honey">
                    {{ substr($cashier['name'], 0, 1) }}
                </span>
                {{ $cashier['name'] }}
                <a href="{{ route('login') }}" aria-label="Log out"
                   class="grid size-11 place-items-center rounded-full text-muted transition hover:bg-line/60 hover:text-ink">
                    <x-icon name="log-out" size="20" />
                </a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-6 py-9">
        @yield('content')
    </main>

    <footer class="border-t border-line">
        <div class="mx-auto flex max-w-6xl flex-wrap justify-between gap-2 px-6 py-5 text-sm font-semibold text-muted">
            <span>© 2026 Walaa · Café Loyalty</span>
            <span>PHP2 · Laravel Project</span>
        </div>
    </footer>
@endsection