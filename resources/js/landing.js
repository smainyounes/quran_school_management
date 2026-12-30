// "Your way to the khatma": how long the remaining ahzab take at the chosen pace.
const $ = (s) => document.querySelector(s);
const stars = document.querySelectorAll('#map b');
const paces = document.querySelectorAll('[data-p]');
let pace = 1;

const count = (n, one, two, few, many) => (n === 1 ? one : n === 2 ? two : n <= 10 ? `${n} ${few}` : `${n} ${many}`);

function draw() {
    const n = +$('#hizb').value, months = Math.ceil((60 - n) * pace), parts = [];
    if (months >= 12) parts.push(count(Math.floor(months / 12), 'سنة', 'سنتين', 'سنوات', 'سنة'));
    if (months % 12) parts.push(count(months % 12, 'شهر', 'شهرين', 'أشهر', 'شهراً'));
    $('#have').textContent = n ? count(n, 'حزباً واحداً', 'حزبين', 'أحزاب', 'حزباً') : 'أبدأ من جديد';
    $('#hizb').setAttribute('aria-valuetext', $('#have').textContent);
    $('#hizb').style.setProperty('--v', `${(n / 59) * 100}%`);
    $('#left').textContent = parts.join(' و');
    stars.forEach((s, i) => { s.className = i < n ? 'on' : i === n ? 'aim' : ''; });
}

$('#hizb').addEventListener('input', draw);
paces.forEach((b) => b.addEventListener('click', () => {
    pace = +b.dataset.p;
    paces.forEach((x) => x.setAttribute('aria-pressed', x === b));
    draw();
}));
draw();
