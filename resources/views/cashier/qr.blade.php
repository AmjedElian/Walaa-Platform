@extends('layouts.cashier')

@section('content')

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

    {{-- PRODUCTS SECTION --}}
    <section class="space-y-5 lg:col-span-2">

        <div>
            <h1 class="font-display text-3xl font-semibold text-ink">
                What did they order?
            </h1>

            <p class="mt-2 text-muted">
                Tap items to add them. Each item is worth 1 or 2 points.
            </p>
        </div>

        <div class="grid grid-cols-2 gap-4 md:grid-cols-3">

            @foreach ($items as $item)

                <button
                    type="button"
                    data-item-id="{{ $item['id'] }}"
                    data-item-name="{{ $item['name'] }}"
                    data-item-points="{{ $item['points'] }}"
                    class="product-btn relative rounded-2xl border-2 border-line bg-surface p-5 text-left transition hover:border-espresso hover:shadow-md"
                >

                    <div class="mb-4 text-espresso">
                        <x-icon :name="$item['icon']" size="28" />
                    </div>

                    <h2 class="font-bold text-ink">
                        {{ $item['name'] }}
                    </h2>

                    <p class="mt-2 text-sm font-bold text-honey">
                        ★ +{{ $item['points'] }} pt
                    </p>

                    <span
                        class="quantity-badge absolute right-3 top-3 hidden rounded-full bg-espresso px-2 py-1 text-xs font-bold text-foam"
                    ></span>

                </button>

            @endforeach

        </div>

    </section>


    {{-- ORDER SUMMARY --}}
    <aside class="rounded-3xl border border-line bg-surface p-6 shadow-sm">

        <div id="order-panel">

            <h2 class="mb-5 font-display text-2xl font-bold text-ink">
                Order
            </h2>

            <div
                id="order-items"
                class="min-h-32 space-y-3"
            >
                <p class="text-muted">
                    Nothing yet. Tap an item.
                </p>
            </div>

            <div class="mt-6 border-t border-line pt-5">

                <div class="flex justify-between">
                    <span class="text-muted">Total Points</span>

                    <span id="raw-points" class="font-bold">
                        0 pts
                    </span>
                </div>

                <div class="mt-4 rounded-2xl bg-[#F3ECE1] p-4">

                    <p class="text-sm font-semibold text-muted">
                        Points to Award (Max 3)
                    </p>

                    <p
                        id="total-points"
                        class="mt-2 font-display text-3xl font-bold text-espresso"
                    >
                        0 pts
                    </p>

                </div>

                <button
                    id="generate-qr"
                    type="button"
                    disabled
                    class="mt-5 w-full rounded-full bg-espresso px-6 py-4 font-bold text-foam transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    Generate QR
                </button>

                <button
                    id="clear-order"
                    type="button"
                    class="mt-3 w-full rounded-full border border-line px-6 py-3 font-bold text-ink"
                >
                    Clear Order
                </button>

            </div>

        </div>


        {{-- GENERATED QR --}}
        <div id="qr-panel" class="hidden text-center">

            <h2 class="font-display text-2xl font-bold text-ink">
                One-time QR Ready
            </h2>

            <p class="mt-3 text-muted">
                Demo QR Code
            </p>

            <div
                id="qr-code"
                class="mt-6 flex justify-center"
            ></div>

            <p
                id="qr-points"
                class="mt-5 text-3xl font-bold text-espresso"
            ></p>

            <p class="mt-4 text-muted">
                Expires in
            </p>

            <p
                id="qr-timer"
                class="mt-2 text-2xl font-bold text-ink"
            >
                05:00
            </p>

            <p
                id="qr-status"
                class="mt-2 text-sm text-muted"
            >
                Demonstration only
            </p>

            <button
                id="new-order"
                type="button"
                class="mt-6 w-full rounded-full bg-espresso px-6 py-4 font-bold text-foam"
            >
                New Order
            </button>

        </div>

    </aside>

</div>


{{-- QR CODE LIBRARY --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const selectedItems = {};
    const maxPoints = 3;

    let countdownInterval = null;

    const productButtons = document.querySelectorAll('.product-btn');

    const orderContainer = document.getElementById('order-items');

    const generateButton = document.getElementById('generate-qr');


    // ADD PRODUCTS

    productButtons.forEach(button => {

        button.addEventListener('click', function () {

            const id = button.dataset.itemId;

            const name = button.dataset.itemName;

            const points = Number(button.dataset.itemPoints);

            if (!selectedItems[id]) {

                selectedItems[id] = {
                    name: name,
                    points: points,
                    qty: 0
                };

            }

            selectedItems[id].qty++;

            updateOrder();

        });

    });


    // UPDATE ORDER

    function updateOrder() {

        orderContainer.replaceChildren();

        let total = 0;

        Object.entries(selectedItems).forEach(([id, item]) => {

            if (item.qty <= 0) {
                return;
            }

            total += item.points * item.qty;

            const row = document.createElement('div');

            row.className =
                'flex items-center justify-between gap-2 rounded-xl bg-[#F7F0E6] p-3';

            const name = document.createElement('span');

            name.className = 'flex-1 text-sm font-semibold';

            name.textContent = item.name;

            const minus = document.createElement('button');

            minus.type = 'button';

            minus.textContent = '−';

            minus.className =
                'rounded-full bg-white px-3 py-1 font-bold';

            minus.addEventListener('click', function () {

                selectedItems[id].qty--;

                if (selectedItems[id].qty <= 0) {
                    delete selectedItems[id];
                }

                updateOrder();

            });

            const quantity = document.createElement('span');

            quantity.textContent = item.qty;

            quantity.className = 'font-bold';

            const plus = document.createElement('button');

            plus.type = 'button';

            plus.textContent = '+';

            plus.className =
                'rounded-full bg-white px-3 py-1 font-bold';

            plus.addEventListener('click', function () {

                selectedItems[id].qty++;

                updateOrder();

            });

            row.append(name, minus, quantity, plus);

            orderContainer.appendChild(row);

        });


        if (Object.keys(selectedItems).length === 0) {

            const emptyMessage = document.createElement('p');

            emptyMessage.className = 'text-muted';

            emptyMessage.textContent = 'Nothing yet. Tap an item.';

            orderContainer.appendChild(emptyMessage);

        }


        document.getElementById('raw-points').textContent =
            total + ' pts';

        document.getElementById('total-points').textContent =
            Math.min(total, maxPoints) + ' pts';

        generateButton.disabled = total === 0;


        // UPDATE PRODUCT BADGES

        productButtons.forEach(button => {

            const id = button.dataset.itemId;

            const badge = button.querySelector('.quantity-badge');

            const qty = selectedItems[id]?.qty || 0;

            badge.textContent = '×' + qty;

            badge.classList.toggle('hidden', qty === 0);

        });

    }


    // CLEAR ORDER

    document.getElementById('clear-order')
        .addEventListener('click', function () {

            Object.keys(selectedItems).forEach(id => {
                delete selectedItems[id];
            });

            updateOrder();

        });


    // GENERATE DEMO QR

    generateButton.addEventListener('click', function () {

        let total = 0;

        Object.values(selectedItems).forEach(item => {
            total += item.points * item.qty;
        });

        if (total === 0) return;

        if (typeof QRCode === 'undefined') {

            alert('QR library could not load. Check your internet connection.');

            return;
        }

        const awardedPoints = Math.min(total, maxPoints);

        const expiresAt = Date.now() + 5 * 60 * 1000;

        const orderId =
            window.crypto && crypto.randomUUID
                ? crypto.randomUUID()
                : 'demo-' + Date.now() + '-' +
                  Math.random().toString(36).slice(2);

        const qrData = JSON.stringify({
            demo: true,
            orderId: orderId,
            points: awardedPoints,
            expiresAt: new Date(expiresAt).toISOString()
        });

        document.getElementById('order-panel')
            .classList.add('hidden');

        document.getElementById('qr-panel')
            .classList.remove('hidden');

        const qrContainer = document.getElementById('qr-code');

        qrContainer.replaceChildren();

        new QRCode(qrContainer, {
            text: qrData,
            width: 200,
            height: 200,
            correctLevel: QRCode.CorrectLevel.M
        });

        document.getElementById('qr-points').textContent =
            '+' + awardedPoints + ' Points';

        const timerDisplay = document.getElementById('qr-timer');

        const statusDisplay = document.getElementById('qr-status');

        statusDisplay.textContent = 'Demonstration only';

        if (countdownInterval) {
            clearInterval(countdownInterval);
        }

        function updateTimer() {

            const remaining = Math.max(
                0,
                Math.ceil((expiresAt - Date.now()) / 1000)
            );

            const minutes = Math.floor(remaining / 60);

            const seconds = remaining % 60;

            timerDisplay.textContent =
                String(minutes).padStart(2, '0') +
                ':' +
                String(seconds).padStart(2, '0');

            if (remaining === 0) {

                clearInterval(countdownInterval);

                countdownInterval = null;

                statusDisplay.textContent = 'Demo QR expired';

                qrContainer.replaceChildren();

            }

        }

        updateTimer();

        countdownInterval = setInterval(updateTimer, 1000);

    });


    // NEW ORDER

    document.getElementById('new-order')
        .addEventListener('click', function () {

            if (countdownInterval) {
                clearInterval(countdownInterval);
                countdownInterval = null;
            }

            Object.keys(selectedItems).forEach(id => {
                delete selectedItems[id];
            });

            document.getElementById('qr-code').replaceChildren();

            document.getElementById('qr-panel')
                .classList.add('hidden');

            document.getElementById('order-panel')
                .classList.remove('hidden');

            updateOrder();

        });


    updateOrder();

});

</script>

@endsection