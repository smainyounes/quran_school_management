const box = document.querySelector('[role=status]');
const hide = (el) => setTimeout(() => el.remove(), 5000);
box.querySelectorAll('[data-toast]').forEach(hide);

export function problem(text) {
    box.innerHTML = document.getElementById('tpl-problem').innerHTML;
    box.querySelector('[data-text]').textContent = text;
    hide(box.firstElementChild);
}
