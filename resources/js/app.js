import QRCode from 'qrcode';
import { Html5Qrcode } from 'html5-qrcode';

// Expose to window for Blade views (print view, scanner view, etc.)
window.QRCode = QRCode;
window.Html5Qrcode = Html5Qrcode;

/**
 * Render all elements with [data-qr-value] into crisp local QR code canvases/images.
 */
async function renderTicketQRCodes() {
    const containers = document.querySelectorAll('[data-qr-value]');

    for (const container of containers) {
        const value = container.getAttribute('data-qr-value');
        const size = parseInt(container.getAttribute('data-qr-size') || '180', 10);

        if (!value) continue;

        try {
            const dataUrl = await QRCode.toDataURL(value, {
                width: size,
                margin: 2,
                color: {
                    dark: '#0F1F17',
                    light: '#FFFFFF',
                },
                errorCorrectionLevel: 'M',
            });

            const img = document.createElement('img');
            img.src = dataUrl;
            img.alt = `QR Code ${value}`;
            img.className = container.getAttribute('data-qr-img-class') || 'w-36 h-36 rounded-lg bg-white p-2 border border-[#C7CBB8]';
            img.setAttribute('data-qr-data-url', dataUrl);

            container.innerHTML = '';
            container.appendChild(img);

            // Wire up any download button targeting this ticket code
            const downloadBtn = document.querySelector(`[data-qr-download="${value}"]`);
            if (downloadBtn) {
                downloadBtn.href = dataUrl;
                downloadBtn.download = `QR-${value}.png`;
                downloadBtn.classList.remove('hidden');
            }
        } catch (err) {
            console.error('Gagal membuat QR Code:', err);
        }
    }
}

document.addEventListener('DOMContentLoaded', renderTicketQRCodes);
