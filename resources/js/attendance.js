import { problem } from './toast';

const form = document.getElementById('attendance');
if (form) start();

function start() {
    const lines = [...form.querySelectorAll('[data-line]')];
    const fields = ['hizb', 'surah', 'remark'];
    const input = (line, name) => line.querySelector(`[name$="[${name}]"]`);
    const status = (line) => line.querySelector('input[type=radio]:checked')?.value;
    const missing = () => lines.filter((l) => !status(l) && !('optional' in l.dataset));

    function refresh() {
        let here = 0;
        for (const line of lines) {
            const s = status(line);
            if (s && s !== 'absent') here++;
            form.querySelector(`[data-seat="${line.dataset.line}"]`).setAttribute('class', `seat ${s ?? ''}`);
            const filled = !!(input(line, 'surah').value || input(line, 'remark').value);
            line.querySelector('[data-filled]').hidden = !filled;
            line.querySelector('[data-blank]').hidden = filled;
        }
        const left = missing().length;
        document.getElementById('att-here').textContent = here;
        document.getElementById('att-left').textContent = left ? `بقي ${left} لإكمال التقرير` : form.dataset.done;
    }

    // What is typed survives a closed tab, a lost connection or an expired session
    const { draft: key, version } = form.dataset;
    const store = {
        read() { try { return JSON.parse(localStorage.getItem(key)); } catch { return null; } },
        write() {
            const data = Object.fromEntries(lines.map((l) => [l.dataset.line, { status: status(l), ...Object.fromEntries(fields.map((f) => [f, input(l, f).value])) }]));
            try { localStorage.setItem(key, JSON.stringify({ version, data })); } catch { /* storage is full or blocked */ }
        },
        clear() { try { localStorage.removeItem(key); } catch { /* storage is blocked */ } },
    };
    const saved = store.read();
    if (saved && saved.version !== version) store.clear(); // the report was saved since
    else if (saved && !('resubmit' in form.dataset)) {
        for (const line of lines) {
            const d = saved.data[line.dataset.line];
            if (!d) continue;
            if (d.status) line.querySelector(`input[value="${d.status}"]`).checked = true;
            fields.forEach((f) => { input(line, f).value = d[f] ?? ''; });
        }
        document.getElementById('att-restored').hidden = false;
    }
    refresh();

    const changed = () => { refresh(); store.write(); };
    form.addEventListener('input', changed);

    function jump(line) {
        line.scrollIntoView({ block: 'center', behavior: 'smooth' });
        (line.querySelector('input:checked') ?? line.querySelector('input')).focus({ preventScroll: true });
    }

    form.addEventListener('click', (e) => {
        const seat = e.target.closest('[data-seat]');
        if (seat) return jump(lines.find((l) => l.dataset.line === seat.dataset.seat));
        if (e.target.closest('[data-all-present]')) {
            lines.forEach((l) => { l.querySelector('[value=present]').checked = true; });
            return changed();
        }
        const line = e.target.closest('[data-line]'), button = e.target.closest('button');
        if (!line || !button) return;
        if ('open' in button.dataset) {
            const open = button.getAttribute('aria-expanded') !== 'true';
            button.setAttribute('aria-expanded', open);
            line.querySelector('[data-details]').hidden = !open;
            line.classList.toggle('bg-paper', open);
        } else if (button.dataset.step) {
            const hizb = input(line, 'hizb');
            hizb.value = Math.min(60, Math.max(0, (parseInt(hizb.value, 10) || 0) + +button.dataset.step));
            changed();
        } else if ('note' in button.dataset) {
            input(line, 'remark').value = button.textContent;
            input(line, 'remark').focus();
            changed();
        }
    });

    form.addEventListener('submit', (e) => {
        const [first] = missing();
        if (first) {
            e.preventDefault();
            jump(first);
            return problem('حدّد حالة كل الطلاب قبل الحفظ');
        }
        form.querySelector('.act:not([type=button])').disabled = true;
    });
    // Coming back with the browser's back button must not find the button switched off
    window.addEventListener('pageshow', () => { form.querySelector('.act:not([type=button])').disabled = false; });
}
