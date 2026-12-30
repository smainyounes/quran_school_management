// Search forms marked data-live refresh the results as you type; "more" links append the next page.
const results = () => document.getElementById('results');
const load = async (url) => new DOMParser().parseFromString(await (await fetch(url)).text(), 'text/html').getElementById('results');

document.querySelectorAll('form[data-live]').forEach((form) => {
    let timer, latest = 0;
    const refresh = async () => {
        const query = new URLSearchParams([...new FormData(form)].filter(([, v]) => v !== ''));
        const url = form.action + (query.size ? '?' + query : ''), mine = ++latest;
        const fresh = await load(url).catch(() => null);
        if (!fresh) return form.submit();
        if (mine !== latest) return;
        results().replaceWith(fresh);
        history.replaceState(null, '', url);
    };
    form.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(refresh, 250); });
    form.addEventListener('submit', (e) => { e.preventDefault(); clearTimeout(timer); refresh(); });
});

document.addEventListener('click', async (e) => {
    const more = e.target.closest('[data-more]');
    if (!more) return;
    e.preventDefault();
    const next = await load(more.href).catch(() => null);
    if (!next) return location.assign(more.href);
    results().querySelector('[data-rows]').append(...next.querySelector('[data-rows]').children);
    results().querySelector('[data-foot]').replaceWith(next.querySelector('[data-foot]'));
});
