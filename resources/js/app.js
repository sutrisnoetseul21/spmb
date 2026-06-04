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

// Prevent arrow keys and mouse wheel scrolling on number inputs globally
document.addEventListener('keydown', function (e) {
    if (e.target && e.target.type === 'number' && (e.key === 'ArrowUp' || e.key === 'ArrowDown')) {
        e.preventDefault();
    }
});

document.addEventListener('wheel', function (e) {
    if (document.activeElement && document.activeElement.type === 'number' && e.target === document.activeElement) {
        document.activeElement.blur();
    }
});

