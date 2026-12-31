import './toast';
import './drawer';
import './lists';
import './attendance';
import './install';

// Bring the chosen item of a sideways-scrolling row into view
document.querySelectorAll('.pick [aria-current], [data-center]').forEach((el) => {
    const box = el.closest('.overflow-x-auto, .pick');
    if (!box) return;
    const r = el.getBoundingClientRect(), o = box.getBoundingClientRect();
    box.scrollLeft += r.left + r.width / 2 - o.left - o.width / 2;
});

document.addEventListener('click', (e) => {
    const eye = e.target.closest('[data-show-password]');
    if (eye) {
        const input = eye.parentElement.querySelector('input');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
    if (e.target.closest('[data-print]')) window.print();
});


// Selects that apply at once
document.addEventListener('change', (e) => {
    if (e.target.matches('[data-submit]')) e.target.form.requestSubmit();
});

if ('autoprint' in document.body.dataset) window.addEventListener('load', () => document.fonts.ready.then(() => window.print()));
