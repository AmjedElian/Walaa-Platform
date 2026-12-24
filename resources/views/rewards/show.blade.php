@extends('layouts.cashier')

@section('content')

<div class="card mx-auto max-w-xl space-y-6 p-6">

    <h1 class="font-display text-3xl font-bold text-ink">
        {{ $reward->name }}
    </h1>

    <div class="space-y-4">

        <p>
            <strong>Cost:</strong>
            {{ $reward->cost }} pts
        </p>

        <p>
            <strong>Stock:</strong>
            {{ $reward->stock ?? 'Unlimited' }}
        </p>

        <p>
            <strong>Status:</strong>
            <span class="{{ $reward->active ? 'text-matcha' : 'text-rose' }}">
                {{ $reward->active ? 'Active' : 'Inactive' }}
            </span>
        </p>

    </div>

    <a href="{{ route('rewards.index') }}"
       class="btn-secondary">
        Back to Rewards
    </a>

</div>

@endsection