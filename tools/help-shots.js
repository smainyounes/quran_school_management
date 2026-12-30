// Takes the guide's screenshots from the running demo and records where each numbered step sits.
// Needs Chrome and a fresh demo database; see "User guide" in README.md.
import { chromium } from 'playwright-core';
import fs from 'node:fs';
import { createHash } from 'node:crypto';
import path from 'node:path';

const BASE = process.env.BASE || 'http://127.0.0.1:8000';
const out = 'public/img/help', marksFile = 'resources/help/marks.json';
const D = 'dialog ';
// url, before(page), clip (selector), h: [desktop, phone] height, marks: { step: selector }
const FIRST = '[data-line]:nth-child(1) ', SECOND = '[data-line]:nth-child(2) ';
const SHOTS = {
  login: { roles: ['admin', 'teacher', 'student'], guest: true, url: role => '/login' + (role === 'student' ? '?as=student' : ''), h: [820, 840], marks: { tab: 'main [aria-current]', id: '[name=login]', pw: '[name=password]', go: 'form .act' } },
  nav: { roles: ['admin', 'teacher', 'student'], url: role => role === 'student' ? '/me' : '/dashboard', h: [560, 700], marks: { nav: ['header nav [aria-current]', 'nav.fixed'], help: '[aria-label="شرح هذه الصفحة"]', bell: '[aria-label^="الإشعارات"]', account: '[aria-label="حسابي"]' }, skip: { student: ['bell'] } },
  today: { roles: ['admin', 'teacher'], url: '/dashboard', h: [980, 1080], marks: { count: 'main h1', todo: 'main .act', ring: '.arrive a', care: 'main .row' } },
  att: { roles: ['admin', 'teacher'], url: '/attendance', h: [860, 1220], before: async p => { await p.click('[data-all-present]'); await p.click(SECOND + '.absent'); }, marks: { circle: '.pick [aria-current]', day: '[aria-current=date]', all: '[data-all-present]', change: SECOND + '.absent', save: '#att-left' }, skip: { teacher: ['circle'] } },
  att2: { roles: ['admin', 'teacher'], url: '/attendance', h: [1100, 1500], clip: FIRST, before: async p => { await p.click('[data-all-present]'); await p.click(FIRST + '[data-open]'); await p.fill(FIRST + '[list=surahs]', 'البقرة 1-20'); await p.click(FIRST + '[data-note]'); }, marks: { open: FIRST + '[data-open]', hizb: FIRST + '[data-step="1"]', surah: FIRST + '[list=surahs]', quick: FIRST + '[data-note]' } },
  students: { roles: ['admin', 'teacher'], url: '/students', h: [760, 860], marks: { search: '[name=q]', filter: '[name=circle]', row: '#results .row', new: 'main .act' }, skip: { teacher: ['new'] } },
  profile: { roles: ['admin', 'teacher'], url: '/students', h: [860, 900], clip: 'dialog', before: p => p.click('#results .row'), wait: 'dialog .stars', marks: { map: D + '.stars', info: D + 'dl', edit: D + '.act', pw: D + '[action$=password] button', del: D + '.quiet.bad' }, skip: { teacher: ['edit', 'pw', 'del'] } },
  form: { roles: ['admin'], url: '/students', h: [640, 760], clip: 'dialog', before: p => p.click('main .act'), wait: 'dialog form', marks: { mat: D + '[name=registration_number]', circle: D + '[name=circle_id]', submit: D + 'form .act' } },
  circles: { roles: ['admin'], url: '/circles', h: [780, 860], marks: { new: 'main .act', ring: 'main .seat', att: 'article a[href*=attendance]', edit: 'article a[href$=edit]' } },
  teachers: { roles: ['admin'], url: '/teachers', h: [660, 700], marks: { new: 'main .act', edit: 'article a[href$=edit]', pw: 'article [action$=password] button' } },
  reports: { roles: ['admin', 'teacher'], url: '/reports', h: [1180, 1340], marks: { cell: '#matrix [aria-current]', print: 'aside .act' } },
  settings: { roles: ['admin'], url: '/settings', h: [1220, 1560], marks: { name: '[name=name]', public: '[name=phone]', save: 'main form .act', level: 'a[href$="levels/create"]' } },
  users: { roles: ['admin'], url: '/users', h: [660, 720], marks: { new: 'main .act', edit: 'main .row:nth-child(2) a', pw: 'main .row:nth-child(2) [action$=password] button' } },
  me: { roles: ['student'], url: '/me', h: [820, 960], marks: { map: '.stars', next: '.stars .next', past: '.sheetbox h2' } }
};
const LOGIN = { admin: 'admin@nadi.example', teacher: 'kamel@nadi.example', student: process.env.STUDENT };

(async () => {
  const browser = await chromium.launch({ executablePath: process.env.CHROME || '/usr/bin/google-chrome', args: ['--lang=fr-FR'], env: { ...process.env, LANGUAGE: 'fr' } });
  const meta = {}, problems = [];
  fs.mkdirSync(out, { recursive: true });
  fs.readdirSync(out).filter(f => f.endsWith('.webp')).forEach(f => fs.unlinkSync(path.join(out, f)));
  const jobs = ['d', 'm'].flatMap(size => ['admin', 'teacher', 'student'].map(role => ({ size, role })));
  await Promise.all(jobs.map(async ({ size, role }) => {
    const k = size === 'd' ? 0 : 1, width = [1240, 390][k];
    const ctx = await browser.newContext({ viewport: { width, height: 800 }, deviceScaleFactor: [1.5, 2][k], reducedMotion: 'reduce', locale: 'fr-FR' });
    const page = await ctx.newPage(), cdp = await ctx.newCDPSession(page);
    page.setDefaultTimeout(8000);
    for (const guest of [true, false]) {
      if (!guest) {
        await page.goto(BASE + '/login' + (role === 'student' ? '?as=student' : ''));
        await page.fill('[name=login]', LOGIN[role]);
        await page.fill('[name=password]', 'demo');
        await page.click('form .act');
        await page.waitForURL(/dashboard|me$/);
      }
      for (const [name, s] of Object.entries(SHOTS)) {
        if (!s.roles.includes(role) || !!s.guest !== guest) continue;
        const key = `${name}-${role}-${size}`;
        await page.setViewportSize({ width, height: s.h[k] });
        const url = typeof s.url === 'function' ? s.url(role) : s.url;
        await page.goto(BASE + url);
        await page.evaluate(() => localStorage.clear());
        await page.reload();
        await s.before?.(page, role);
        if (s.wait) await page.waitForSelector(s.wait);
        await page.evaluate(async () => { document.activeElement?.blur(); await document.fonts.ready; if (!document.querySelector('dialog[open]')) scrollTo(0, 0); });
        await page.mouse.move(1, 1);
        await page.waitForTimeout(120);
        let clip = { x: 0, y: 0, width, height: s.h[k] };
        if (s.clip) { const b = await page.locator(s.clip).first().boundingBox(); clip = { x: Math.max(0, b.x), y: Math.max(0, b.y), width: b.width, height: Math.min(b.height, s.h[k] - Math.max(0, b.y)) }; }
        const marks = {};
        for (const [m, sel] of Object.entries(s.marks)) {
          if (s.skip?.[role]?.includes(m)) continue;
          // A field is marked at the corner of its whole well, so the number never hides its label
          const b = await page.locator(Array.isArray(sel) ? sel[k] : sel).first().evaluate(e => { const r = (e.closest('.well') || e).getBoundingClientRect(); return { x: r.x, y: r.y, width: r.width, height: r.height }; }).catch(() => null);
          const x = b && (b.x + b.width - clip.x) / clip.width * 100, y = b && (b.y - clip.y) / clip.height * 100;
          if (!b || x < 0 || x > 101 || y < -1 || y > 99) { problems.push(`${key}: "${m}" is outside the picture`); continue; }
          marks[m] = [+Math.min(size === 'm' ? 95 : 97, x).toFixed(1), +Math.max(1.5, y).toFixed(1)];
        }
        const { data } = await cdp.send('Page.captureScreenshot', { format: 'webp', quality: 72, clip: { ...clip, scale: 1 } });
        fs.writeFileSync(path.join(out, key + '.webp'), Buffer.from(data, 'base64'));
        meta[key] = { w: Math.round(clip.width), h: Math.round(clip.height), v: createHash('md5').update(data).digest('hex').slice(0, 8), marks };
      }
    }
    await ctx.close();
  }));
  await browser.close();
  fs.writeFileSync(marksFile, JSON.stringify(Object.fromEntries(Object.entries(meta).sort()), null, 1));
  console.log(Object.keys(meta).length + ' screenshots');
  if (problems.length) { console.error(problems.join('\n')); process.exit(1); }
})();
