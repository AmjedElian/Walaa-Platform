@props(['code', 'size' => 220])

{{-- White card with a QR drawn from $code (same library as the cashier QR page) --}}
<div {{ $attributes->merge(['class' => 'inline-block rounded-[32px] border-2 border-line bg-white p-4 shadow-[0_10px_30px_rgba(74,51,38,0.08)]']) }}
     role="img" aria-label="QR code {{ $code }}">
    <div data-qr="{{ $code }}" data-qr-size="{{ $size }}"
         class="grid place-items-center font-extrabold text-ink"
         style="width: {{ $size }}px; height: {{ $size }}px;"></div>
</div>

@once
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-qr]').forEach(function (box) {
                if (typeof QRCode === 'undefined') {
                    box.textContent = box.dataset.qr;   // fallback: show the code as text
                    return;
                }
                const size = parseInt(box.dataset.qrSize, 10);
                new QRCode(box, {
                    text: box.dataset.qr,
                    width: size,
                    height: size,
                    colorDark: '#2B1D14',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.M,
                });
            });
        });
    </script>
@endonce
