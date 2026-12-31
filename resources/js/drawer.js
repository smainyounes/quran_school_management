// Links marked data-drawer open in the side panel. Without JavaScript they are ordinary pages.
export const drawer = document.getElementById('drawer');
const headers = { 'X-Drawer': '1', 'X-Requested-With': 'XMLHttpRequest' };

export function show(html) {
    drawer.innerHTML = html;
    if (!drawer.open) drawer.showModal();
    drawer.scrollTop = 0;
    if (matchMedia('(min-width: 640px)').matches) drawer.querySelector('form input:not([type=hidden]), form select')?.focus();
}
const template = (id) => document.getElementById(id).innerHTML;
const close = () => drawer.open && drawer.close();

async function open(url) {
    const res = await fetch(url, { headers });
    // Signed out, or no longer allowed: let the browser show the real page
    if (!res.ok || res.redirected) return location.assign(url);
    show(await res.text());
}

document.addEventListener('click', (e) => {
    if (e.target === drawer || e.target.closest('[data-close]')) return close();
    const tpl = e.target.closest('[data-template]');
    if (tpl) return show(template(tpl.dataset.template));
    const link = e.target.closest('[data-drawer]');
    if (link && !e.ctrlKey && !e.metaKey && !e.shiftKey) {
        e.preventDefault();
        const url = link.getAttribute('href') || link.dataset.drawer;
        open(url).catch(() => location.assign(url));
    }
});

function showErrors(form, errors) {
    form.querySelectorAll('[data-error]').forEach((p) => {
        const message = errors[p.dataset.error]?.[0] ?? '';
        p.textContent = message;
        p.hidden = !message;
        p.previousElementSibling?.classList.toggle('err', !!message);
    });
    form.querySelector('.err :is(input, select, textarea)')?.focus();
}

document.addEventListener('submit', async (e) => {
    const form = e.target;

    if (form.dataset.confirm && !form.dataset.sure) {
        e.preventDefault();
        show(template('tpl-confirm'));
        drawer.querySelector('[data-text]').textContent = form.dataset.confirm;
        drawer.querySelector('[data-yes]').onclick = () => {
            form.dataset.sure = '1';
            // The form may have been inside the drawer that the question replaced
            if (!form.isConnected) { form.hidden = true; document.body.append(form); }
            form.submit();
        };
        return;
    }

    if (!drawer.contains(form) || form.method.toLowerCase() !== 'post' || form.dataset.confirm) return;
    e.preventDefault();
    const button = form.querySelector('.act');
    if (button) button.disabled = true;
    try {
        const res = await fetch(form.action, {
            method: 'POST', body: new FormData(form), redirect: 'manual', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        if (res.type === 'opaqueredirect') return location.reload();
        if (res.status === 422) return showErrors(form, (await res.json()).errors);
        if (res.status === 419 || res.status === 401) return location.reload();
        throw new Error(res.status);
    } catch {
        const p = form.querySelector('[data-failed]');
        if (p) p.hidden = false;
    } finally {
        if (button) button.disabled = false;
    }
});

if (document.getElementById('tpl-credentials')) show(template('tpl-credentials'));
