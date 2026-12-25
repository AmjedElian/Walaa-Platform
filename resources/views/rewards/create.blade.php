
@extends('layouts.cashier')

@section('title', 'Add Reward')

@section('content')

<div class="mx-auto max-w-2xl">

    <h1 class="font-display text-3xl font-semibold text-ink">
        Add Reward
    </h1>

    <p class="mt-2 mb-6 text-muted">
        Create a new reward for your customers.
    </p>

    <form method="POST"
          action="{{ route('rewards.store') }}"
          novalidate
          class="space-y-5 rounded-[28px] border border-line bg-surface p-6 shadow-sm">

        @csrf

        {{-- Reward Name --}}
        <div>
            <label for="name" class="mb-2 block font-bold">
                Reward name
            </label>

            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name') }}"
                   placeholder="e.g. Free Latte"
                   class="w-full rounded-[18px] border-2 border-line p-3">

            @error('name')
                <p class="mt-1 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Points --}}
        <div>
            <label for="cost" class="mb-2 block font-bold">
                Points
            </label>

            <input type="number"
                   id="cost"
                   name="cost"
                   value="{{ old('cost') }}"
                   placeholder="10"
                   class="w-full rounded-[18px] border-2 border-line p-3">

            @error('cost')
                <p class="mt-1 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Stock --}}
        <div>
            <label for="stock" class="mb-2 block font-bold">
                Stock
            </label>

            <input type="number"
                   id="stock"
                   name="stock"
                   value="{{ old('stock') }}"
                   placeholder="Leave empty for unlimited"
                   class="w-full rounded-[18px] border-2 border-line p-3">

            @error('stock')
                <p class="mt-1 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Status --}}
        <div>
            <label for="active" class="mb-2 block font-bold">
                Status
            </label>

            <select id="active"
                    name="active"
                    class="w-full rounded-[18px] border-2 border-line p-3">

                <option value="1" @selected(old('active', '1') == '1')>
                    Active
                </option>

                <option value="0" @selected(old('active', '1') == '0')>
                    Inactive
                </option>

            </select>

            @error('active')
                <p class="mt-1 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Icon --}}
        <div>
            <label for="icon" class="mb-2 block font-bold">
                Icon
            </label>

            <select id="icon"
                    name="icon"
                    class="w-full rounded-[18px] border-2 border-line p-3">

                @foreach(['coffee', 'cup-soda', 'cookie', 'cake', 'gift'] as $icon)
                    <option value="{{ $icon }}"
                            @selected(old('icon', 'gift') === $icon)>
                        {{ ucfirst($icon) }}
                    </option>
                @endforeach

            </select>

            @error('icon')
                <p class="mt-1 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Color --}}
        <div>
            <label for="color" class="mb-2 block font-bold">
                Color
            </label>

            <select id="color"
                    name="color"
                    class="w-full rounded-[18px] border-2 border-line p-3">

                @foreach(['latte', 'honey', 'rose', 'matcha'] as $color)
                    <option value="{{ $color }}"
                            @selected(old('color', 'latte') === $color)>
                        {{ ucfirst($color) }}
                    </option>
                @endforeach

            </select>

            @error('color')
                <p class="mt-1 text-sm text-red-600">
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Buttons --}}
        <div class="flex items-center gap-3 pt-3">

            <button type="submit"
                    class="rounded-full bg-espresso px-6 py-3 font-bold text-foam">
                + Add Reward
            </button>

            <a href="{{ route('rewards.index') }}"
               class="rounded-full border border-line px-6 py-3 font-bold text-muted">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection
