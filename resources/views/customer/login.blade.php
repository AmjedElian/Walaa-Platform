@extends('layouts.customer')

@section('title', 'Log in')

@section('content')
    <div class="flex flex-col gap-7 pt-8">

        {{-- Logo --}}
        <span class="grid size-16 -rotate-6 place-items-center rounded-[22px] bg-espresso text-foam shadow-xl shadow-espresso/35">
            <x-icon name="coffee" size="32" />
        </span>

        {{-- Title --}}
        <div class="flex flex-col gap-2.5">
            <h1 class="font-display text-4xl font-semibold leading-tight">
                Sip, collect, <span class="text-[#A0652F]">get treats</span>
            </h1>
            <p class="font-semibold leading-relaxed text-muted">
                Log in with your phone number to see your points and grab free goodies.
            </p>
        </div>

        {{-- Phone (Phase 1: no real login yet, Continue just opens the customer home) --}}
        <div class="card flex flex-col gap-3.5 p-5">
            <label for="phone" class="text-sm font-extrabold text-espresso">Phone number</label>

            <div class="flex gap-2">
                <span class="inline-flex min-h-14 shrink-0 items-center gap-1.5 rounded-[20px] bg-[#F3ECE1] px-3.5 font-extrabold text-espresso">
                    <x-icon name="phone" size="18" />
                    +962
                </span>
                <input id="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="7X XXX XXXX"
                       class="min-h-14 min-w-0 flex-1 rounded-[20px] border-2 border-[#E8DCCB] bg-surface px-4 text-[17px] font-bold placeholder:text-[#A8957F] focus:border-caramel focus:outline-none focus:ring-4 focus:ring-caramel/20">
            </div>

            <a href="{{ route('customer.home') }}" class="btn-primary min-h-[58px] w-full text-base">
                Continue
                <x-icon name="arrow-right" size="20" />
            </a>
        </div>
    </div>
@endsection
