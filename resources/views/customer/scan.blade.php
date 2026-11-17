@extends('layouts.customer')

@section('title', 'Scan QR')

@section('content')
    <div class="flex flex-col gap-5">

        {{-- Back --}}
        <a href="{{ route('customer.home') }}"
           class="inline-flex min-h-11 items-center gap-1.5 self-start rounded-full bg-surface px-4 text-sm font-extrabold text-muted shadow-[0_2px_10px_rgba(74,51,38,0.08)] transition hover:text-ink">
            <x-icon name="arrow-left" size="18" />
            Back
        </a>

        @if ($result)

            {{-- ── RESULT ── --}}
            @if ($result['success'])
                <div class="flex flex-col items-center gap-3 rounded-[28px] bg-matcha-bg px-6 py-10 text-center">
                    <span class="grid size-20 place-items-center rounded-full bg-surface text-matcha shadow-sm">
                        <x-icon name="check-circle" size="44" />
                    </span>
                    <span class="font-display text-[40px] font-bold leading-tight">+{{ $result['points'] }} points!</span>
                    <span class="font-bold text-matcha">New balance: {{ $result['balance'] }} points</span>
                </div>
            @else
                <div class="flex flex-col items-center gap-3 rounded-[28px] bg-rose-bg px-6 py-10 text-center">
                    <span class="grid size-20 place-items-center rounded-full bg-surface text-rose shadow-sm">
                        <x-icon name="qr-code" size="40" />
                    </span>
                    <span class="font-display text-2xl font-semibold">Couldn't collect points</span>
                    <span class="font-bold text-rose">This QR was already used or expired.</span>
                </div>
            @endif

            <a href="{{ route('customer.home') }}" class="btn-primary w-full">Back to my points</a>
            <a href="{{ route('customer.scan') }}" class="btn-secondary w-full">
                <x-icon name="scan-line" size="18" />
                Scan another QR
            </a>

        @else

            {{-- ── SCANNER ── --}}
            <div>
                <h1 class="font-display text-[28px] font-semibold leading-tight">Scan to collect points</h1>
                <p class="mt-1 font-semibold text-muted">Point your camera at the QR on the cashier's screen.</p>
            </div>

            {{-- Camera box with a demo QR inside --}}
            <div class="grid aspect-square place-items-center rounded-[28px] bg-[#3A281D] p-8">
                <div class="grid size-full place-items-center rounded-[24px] border-[3px] border-dashed border-caramel/70">
                    <div class="flex flex-col items-center gap-3">
                        <span class="rounded-full bg-honey-bg px-3 py-1 text-[11px] font-extrabold tracking-widest text-honey">DEMO · CASHIER QR</span>
                        <div class="rounded-[20px] bg-white p-3">
                            <div id="demo-qr" data-code="{{ $demoCode }}"
                                 class="grid size-[140px] place-items-center font-extrabold text-ink"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Simulate scanning the demo QR --}}
            <form method="POST" action="{{ route('customer.scan.submit') }}">
                @csrf
                <input type="hidden" name="code" value="{{ $demoCode }}">
                <button type="submit" class="btn-primary min-h-[58px] w-full text-base">
                    <x-icon name="scan-line" size="22" />
                    Scan demo QR
                </button>
            </form>

            <div class="flex items-center gap-3 text-xs font-extrabold tracking-widest text-muted">
                <span class="h-px flex-1 bg-line"></span>
                OR ENTER THE CODE
                <span class="h-px flex-1 bg-line"></span>
            </div>

            {{-- Manual code --}}
            <form method="POST" action="{{ route('customer.scan.submit') }}" class="card flex flex-col gap-3 p-5">
                @csrf
                <label for="code" class="text-sm font-extrabold text-espresso">QR code</label>
                <div class="flex gap-2">
                    <input id="code" name="code" type="text" value="{{ old('code') }}"
                           placeholder="e.g. {{ $demoCode }}" autocomplete="off"
                           class="min-h-13 min-w-0 flex-1 rounded-[18px] border-2 border-line bg-surface px-4 font-bold uppercase placeholder:normal-case placeholder:text-[#A8957F] focus:border-caramel focus:outline-none">
                    <button type="submit" class="btn-secondary shrink-0">Collect</button>
                </div>
                @error('code')
                    <p class="text-sm font-bold text-rose">{{ $message }}</p>
                @enderror
            </form>

        @endif
    </div>

    @unless ($result)
        {{-- Draws the demo QR (same library as the cashier QR page) --}}
        <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const box = document.getElementById('demo-qr');
                if (!box) return;

                if (typeof QRCode === 'undefined') {
                    box.textContent = box.dataset.code;   // fallback: show the code as text
                    return;
                }

                new QRCode(box, {
                    text: box.dataset.code,
                    width: 140,
                    height: 140,
                    colorDark: '#2B1D14',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.M,
                });
            });
        </script>
    @endunless
@endsection
