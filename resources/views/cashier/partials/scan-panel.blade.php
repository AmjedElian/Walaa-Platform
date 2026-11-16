
<div class="rounded-[28px] border border-line bg-surface p-6 shadow-sm">

    {{-- Header --}}
    <div class="mb-4 flex items-center gap-3">

        <div class="flex h-11 w-11 items-center justify-center rounded-[14px] bg-latte-bg text-latte">
            <x-icon name="scan-line" />
        </div>

        <h2 class="font-display text-2xl font-bold text-ink">
            Hand out a reward
        </h2>

    </div>

    <p class="mb-6 text-muted">
        Scan the reward QR on the customer's phone.
        Points come off automatically.
    </p>

    {{-- Camera Placeholder --}}
    <div class="flex aspect-square items-center justify-center rounded-[24px] bg-[#3A281D] p-10">

        <div class="flex h-full w-full items-center justify-center rounded-[24px] border-4 border-dashed border-[#C6A78F]">

            <div class="text-center text-foam">
                <div class="mb-3 text-5xl">
                    ◎
                </div>

                <p class="font-bold">
                    Scan reward QR
                </p>

                <p class="mt-2 text-sm opacity-70">
                    Camera preview
                </p>
            </div>

        </div>

    </div>

    {{-- Sample Scan Result --}}
    @if($lastScan)

        <div class="mt-5 rounded-[20px] border border-[#C5D8B5] bg-matcha-bg p-4">

            <div class="flex items-start gap-3">

                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#3F5F24] font-bold text-white">
                    ✓
                </div>

                <div>
                    <p class="font-bold text-ink">
                        {{ $lastScan['reward'] }}
                        for
                        {{ $lastScan['customer'] }}
                    </p>

                    <p class="mt-1 text-sm font-bold text-matcha">
                        −{{ $lastScan['points'] }} points
                        ·
                        {{ $lastScan['left'] }} left
                    </p>
                </div>

            </div>

        </div>

    @endif

    {{-- Scan Next Button --}}
    <button type="button"
        class="mt-5 w-full rounded-full border-2 border-line bg-surface px-6 py-3 font-bold text-ink">

        Scan next

    </button>

</div>
