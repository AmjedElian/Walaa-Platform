// Cashier: Generate QR page. Loaded on every page through Vite (@vite in layouts/base).
document.addEventListener('DOMContentLoaded', function () {

    // Stop here on pages that don't have the QR order form
    if (!document.getElementById('generate-qr')) return;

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
