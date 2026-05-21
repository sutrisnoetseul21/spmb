import './bootstrap';
import './image-compressor';

const hasLivewire = !!document.querySelector('script[data-laravel-livewire-path]');

if (!hasLivewire) {
    import('alpinejs').then(({ default: Alpine }) => {
        if (!window.Alpine) {
            window.Alpine = Alpine;
            Alpine.start();
        }
    });
}
