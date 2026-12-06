import Swal from 'sweetalert2';
import { Chart } from 'chart.js';
import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import interactionPlugin from '@fullcalendar/interaction';
import './employee/attendance';
import './maps';
import './ui';

// Expose libraries globally for Blade page scripts
window.Swal = Swal;
window.Chart = Chart;
window.FullCalendar = { Calendar, dayGridPlugin, interactionPlugin };

// Lucide icons (optional enhancement; Material Symbols is the primary icon set)
try {
    const lucide = await import('lucide');
    if (typeof lucide.createIcons === 'function') {
        lucide.createIcons();
    }
} catch (e) {
    // Lucide not available — Material Symbols font is used instead.
}

// PWA service worker registration
if ('serviceWorker' in navigator && window.isSecureContext) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/service-worker.js').catch(() => {});
    });
}

// Offline status indicator
function renderOfflineBanner() {
    let banner = document.getElementById('offline-banner');
    if (!navigator.onLine) {
        if (!banner) {
            banner = document.createElement('div');
            banner.id = 'offline-banner';
            banner.className = 'offline-banner';
            banner.setAttribute('role', 'status');
            banner.innerHTML = '<span aria-hidden="true">⚠️</span> Anda sedang offline. Absensi tidak dapat dikirim sampai koneksi kembali.';
            document.body.prepend(banner);
        }
    } else if (banner) {
        banner.remove();
    }
}
window.addEventListener('online', renderOfflineBanner);
window.addEventListener('offline', renderOfflineBanner);
renderOfflineBanner();

// PWA install prompt
let deferredPrompt = null;
window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    document.dispatchEvent(new CustomEvent('pwa-installable'));
});
window.addEventListener('appinstalled', () => {
    deferredPrompt = null;
    document.dispatchEvent(new CustomEvent('pwa-installed'));
});