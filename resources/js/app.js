import './bootstrap';

/**
 * Penanganan Alpine.js Cerdas:
 * Kita hanya memuat Alpine lokal jika halaman tersebut TIDAK memiliki Livewire.
 * Ini mencegah error "Multiple instances" di halaman Livewire 3.
 */
document.addEventListener('DOMContentLoaded', () => {
    // Cek apakah ada script Livewire atau komponen Livewire di halaman
    const hasLivewire = !!document.querySelector('script[data-laravel-livewire-path]') || !!window.Livewire || !!document.querySelector('[wire\\:id]');

    if (!hasLivewire) {
        // Gunakan dynamic import agar Alpine hanya didownload jika diperlukan
        import('alpinejs').then(({ default: Alpine }) => {
            if (!window.Alpine) {
                window.Alpine = Alpine;
                Alpine.start();
                console.log('Alpine loaded locally (Static Page)');
            }
        });
    } else {
        console.log('Alpine handled by Livewire');
    }
});
