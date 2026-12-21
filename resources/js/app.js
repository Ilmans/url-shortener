import QRCode from 'qrcode';

const qrDialog = document.querySelector('#qr-dialog');
const qrCanvas = document.querySelector('#qr-canvas');
const qrDownload = document.querySelector('#qr-download');
const qrMessage = document.querySelector('#qr-message');

document.addEventListener('click', async (event) => {
    const copyButton = event.target.closest('[data-copy]');

    if (copyButton) {
        const originalLabel = copyButton.dataset.label || 'Copy';

        try {
            await navigator.clipboard.writeText(copyButton.dataset.copy);
            copyButton.textContent = 'Copied';
            copyButton.setAttribute('aria-label', 'Copied to clipboard');
        } catch {
            copyButton.textContent = 'Copy failed';
            copyButton.setAttribute('aria-label', 'Copy failed. Select and copy the link manually.');
        }

        window.setTimeout(() => {
            copyButton.textContent = originalLabel;
            copyButton.setAttribute('aria-label', originalLabel);
        }, 1600);
    }

    const qrButton = event.target.closest('[data-qr-url]');

    if (qrButton && qrDialog instanceof HTMLDialogElement) {
        const shortUrl = qrButton.dataset.qrUrl;
        const alias = qrButton.dataset.qrAlias;
        qrMessage.textContent = `QR code for ${alias}`;
        qrDialog.showModal();

        try {
            await QRCode.toCanvas(qrCanvas, shortUrl, {
                width: 256,
                margin: 2,
                color: { dark: '#11150a', light: '#ffffff' },
                errorCorrectionLevel: 'M',
            });
            qrDownload.href = qrCanvas.toDataURL('image/png');
            qrDownload.download = `${alias}-qr.png`;
            qrDownload.hidden = false;
        } catch {
            qrMessage.textContent = 'Could not generate this QR code. Close this window and try again.';
            qrDownload.hidden = true;
        }
    }

    if (event.target.closest('[data-close-qr]') && qrDialog instanceof HTMLDialogElement) {
        qrDialog.close();
    }
});

qrDialog?.addEventListener('click', (event) => {
    if (event.target === qrDialog) {
        qrDialog.close();
    }
});
