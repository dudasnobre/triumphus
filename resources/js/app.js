import Alpine from 'alpinejs';
import QRCode from 'qrcode';

window.Alpine = Alpine;
Alpine.start();

// QR Codes gerados no navegador: <div data-qr="https://..."></div>
document.querySelectorAll('[data-qr]').forEach((el) => {
    QRCode.toString(el.dataset.qr, { type: 'svg', margin: 1, color: { dark: '#000000', light: '#ffffff' } })
        .then((svg) => { el.innerHTML = svg; })
        .catch(() => { el.remove(); });
});
