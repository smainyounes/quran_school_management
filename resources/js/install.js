// Installing the platform on a phone. The sheet exists only in the signed-in layout, so never on the public page.
import { drawer, show } from './drawer';

const KEY = 'install-later', DAYS = 14;
const sheet = document.getElementById('tpl-install');
const phone = matchMedia('(pointer: coarse) and (max-width: 1023px)');
const installed = matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
const apple = /iPhone|iPad|iPod/.test(navigator.userAgent) || (/Macintosh/.test(navigator.userAgent) && navigator.maxTouchPoints > 1);

if (document.querySelector('link[rel=manifest]')) navigator.serviceWorker?.register('/sw.js').catch(() => {});

const available = () => !!sheet && phone.matches && !installed;
const snoozed = () => { try { return Date.now() < +localStorage.getItem(KEY); } catch { return false; } };
const snooze = (days = DAYS) => { try { localStorage.setItem(KEY, Date.now() + days * 864e5); } catch { /* storage is blocked */ } };

function openSheet() {
    show(sheet.innerHTML);
    // The button needs the browser's own offer. Without it (iPhone, Firefox, or a page
    // that is not on HTTPS) the sheet explains how to do it from the browser's menu.
    const way = window.installPrompt ? 'button' : apple ? 'apple' : 'menu';
    drawer.querySelectorAll('[data-way]').forEach((el) => el.dataset.way !== way && el.remove());
    drawer.addEventListener('close', () => snooze(), { once: true });
}

// Never over another panel or while someone is typing
function offer() {
    if (available() && !snoozed() && !drawer.open && !document.activeElement?.matches('input, select, textarea')) openSheet();
}

if (sheet && !installed) {
    window.addEventListener('install-ready', () => setTimeout(offer, 1200));
    setTimeout(offer, window.installPrompt || apple ? 1200 : 2500);
    window.addEventListener('appinstalled', () => snooze(3650));
}

document.addEventListener('click', async (e) => {
    // The account and "more" panels keep a way back to the sheet after "not now"
    if (e.target.closest('[data-template]')) drawer.querySelectorAll('[data-install-open]').forEach((b) => { b.hidden = !available(); });
    if (e.target.closest('[data-install-open]')) return openSheet();
    if (!e.target.closest('[data-install]')) return;
    const prompt = window.installPrompt;
    window.installPrompt = null; // the browser accepts each one only once
    drawer.close();
    await prompt?.prompt();
});
