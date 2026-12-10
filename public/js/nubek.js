const $ = s => document.querySelector(s);
const $$ = s => [...document.querySelectorAll(s)];
const R = window.NUBEK_ROUTES || {
  home: '/',
  places: '/places',
  login: '/login',
  account: '/account',
  admin: '/admin',
  adminDashboard: '/admin/dashboard',
  adminSettings: '/admin/settings',
  adminReviews: '/admin/reviews',
  adminGallery: '/admin/gallery',
};

const STORE_KEY = 'nubek_demo_state_v1';
const UNIFIED_KEY = 'nubek_coffee_state_v3';
const UNIFIED_SESSION_KEY = 'nubek_coffee_session_v1';
const THEME_KEY = 'nubek_theme_v1';
const PENDING_KEY = 'nubek_pending_v1';
const AUTH_REDIRECT_KEY = 'nubek_auth_redirect_v1';
const FLASH_KEY = 'nubek_flash_v1';

const pad = n => String(n).padStart(2, '0');
const iso = d => d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
const today = iso(new Date());
const esc = s => String(s).replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));

const spots = [
  { n: 'Cozy Corner', d: 'Cushions and warm lights, great for chatting.', cap: 8, img: '/admin-ui/images/hero_cozy_cafe.jpg' },
  { n: 'Quiet Area', d: 'Long table with power outlets, good for working.', cap: 12, img: '/admin-ui/images/about_pour_over.jpg' },
  { n: 'Shared Table', d: 'Big table for small groups.', cap: 10, img: '/admin-ui/images/gallery_courtyard_seating.jpg' },
  { n: 'AC Room', ac: 1, d: 'Enclosed air-conditioned room, cool and quiet. Great for work or small meetings.', cap: 10, img: '/admin-ui/images/hero_cozy_cafe.jpg' },
];

const raw = {
  'Espresso Based': [['Espresso', 20], ['Americano', 23, 'b'], ['Piccolo', 27], ['Cappucino', 27], ['Latte', 27], ['Mocha', 30]],
  'Non Coffee': [['Chocolate', 28], ['Matcha', 28], ['Tea', 15], ['Lemon Tea', 18]],
  'Signature': [['Black Magic Woman', 30, 'b'], ['Black Orange', 30], ['Tonic Espresso', 30], ['Americano Lemonade', 30], ['Es Kopi Susu', 25, 'b'], ['Berry Candy', 25]],
  'Rice Bowl': [['Beef Nubek Sauce', 48, 'b'], ['Chicken Nubek Sauce', 45], ['Spiced Honey Chicken', 45], ['Soy Garlic Chicken', 45], ['Crispy Chicken', 43], ['Saos Padang', 0]],
  'Wok': [['Fried Rice', 35, 'b'], ['Fried Noodle', 35]],
  'Snack': [['Pisang Goreng Wijen', 25], ['Tempe Mendoan', 27, 'b'], ['French Fries', 25], ['Sistagor', 35]],
  'Dessert': [['Brownie', 35], ['Honey Butter Toast', 38]],
};

const defaultImgItems = ['Americano', 'Black Magic Woman', 'Es Kopi Susu', 'Beef Nubek Sauce', 'Fried Rice', 'Tempe Mendoan', 'Brownie'];
const defaultRes = () => [
  { id: 1, u: 'seed', spot: 1, date: today, h: 12, g: 4, st: 'Confirmed', name: 'Guest' },
  { id: 2, u: 'seed', spot: 0, date: today, h: 19, g: 5, st: 'Pending', name: 'Guest' },
];
const defaultRevs = () => [
  { id: 1, name: 'Rani', item: 'Americano', text: 'Great coffee, a cool spot to work.', star: 5, status: 'published', date: today },
  { id: 2, name: 'Dimas', item: 'Beef Nubek Sauce', text: 'The Nubek sauce makes you want more rice.', star: 5, status: 'published', date: today },
  { id: 3, name: 'Sekar', item: 'Es Kopi Susu', text: 'Perfectly sweet, easy to stay long in the cozy corner.', star: 4, status: 'published', date: today },
];
const defaultGallery = () => [
  { id: 1, title: 'Cozy Cafe Corner', cat: 'Interior', src: '/admin-ui/images/hero_cozy_cafe.jpg', status: 'active' },
  { id: 2, title: 'Courtyard Seating', cat: 'Outdoor', src: '/admin-ui/images/gallery_courtyard_seating.jpg', status: 'active' },
  { id: 3, title: 'Manual Brew Bar', cat: 'Coffee & Drink', src: '/admin-ui/images/about_pour_over.jpg', status: 'active' },
  { id: 4, title: 'Es Kopi Susu Gula Aren', cat: 'Coffee & Drink', src: '/admin-ui/images/menu_kopi_susu.jpg', status: 'active' },
  { id: 5, title: 'Uji Matcha Latte', cat: 'Coffee & Drink', src: '/admin-ui/images/menu_matcha_latte.jpg', status: 'active' },
  { id: 6, title: 'Butter Croissant', cat: 'Food & Pastry', src: '/admin-ui/images/menu_butter_croissant.jpg', status: 'active' },
  { id: 7, title: 'Chicken Katsu Don', cat: 'Food & Pastry', src: '/admin-ui/images/menu_chicken_katsu_don.jpg', status: 'archived' },
];
const normalizeWa = v => {
  const digits = String(v || '').replace(/\D/g, '');
  if (!digits) return '';
  return digits.startsWith('0') ? '62' + digits.slice(1) : digits;
};
const normalizeIg = v => {
  const clean = String(v || '').trim()
    .replace(/^https?:\/\/(www\.)?instagram\.com\//i, '')
    .replace(/^@+/, '')
    .split(/[/?#]/)[0];
  return clean || 'nubekcoffee';
};
const normalizeRev = (r, i) => {
  if (Array.isArray(r)) {
    return {
      id: i + 1,
      name: String(r[0] || 'Guest'),
      item: String(r[1] || 'Americano'),
      text: String(r[2] || ''),
      star: Number(r[3]) || 5,
      status: 'published',
      date: today,
      reply: '',
    };
  }
  return {
    id: r.id || (i + 1),
    name: String(r.name || 'Guest'),
    item: String(r.item || 'Americano'),
    text: String(r.text || ''),
    star: Number(r.star) || 5,
    status: r.status === 'hidden' ? 'hidden' : 'published',
    date: r.date || today,
    reply: String(r.reply || ''),
  };
};

function readJSON(storage, key, fallback = null) {
  try {
    const v = storage.getItem(key);
    return v ? JSON.parse(v) : fallback;
  } catch (e) {
    return fallback;
  }
}
function writeJSON(storage, key, val) {
  try {
    if (val === null) storage.removeItem(key);
    else storage.setItem(key, JSON.stringify(val));
  } catch (e) {}
}

const saved = readJSON(localStorage, STORE_KEY, {});
const unified = readJSON(localStorage, UNIFIED_KEY, null);
const unifiedSession = readJSON(localStorage, UNIFIED_SESSION_KEY, null);
const unifiedCfg = (unified && unified.settings) ? unified.settings : {};

function mapUnifiedStatusToDemo(st) {
  if (st === 'Dikonfirmasi') return 'Confirmed';
  if (st === 'Selesai') return 'Completed';
  if (st === 'Dibatalkan') return 'Cancelled';
  return 'Pending';
}

const initialGallery = (unified && Array.isArray(unified.gallery) && unified.gallery.length)
  ? unified.gallery.map(g => ({
      id: g.id,
      title: g.title || 'Galeri',
      cat: 'Interior',
      src: (g.image || '').startsWith('assets/images/') ? '/admin-ui/images/' + g.image.slice('assets/images/'.length) : (g.image || '/admin-ui/images/hero_cozy_cafe.jpg'),
      status: g.status === 'Aktif' ? 'active' : 'archived',
    }))
  : (Array.isArray(saved.gallery) && saved.gallery.length ? saved.gallery : defaultGallery());

const initialRes = Array.isArray(saved.res) ? saved.res.map(r => ({ ...r, date: r.date || today })) : defaultRes();
if (unified && Array.isArray(unified.reservations)) {
  initialRes.forEach(r => {
    const match = unified.reservations.find(ur => String(ur.id) === String(r.id));
    if (match) r.st = mapUnifiedStatusToDemo(match.status);
  });
}

const S = {
  user: unifiedSession || saved.user || null,
  wa: normalizeWa(unifiedCfg.waNumber || saved.wa) || '6281234567890',
  ig: normalizeIg(unifiedCfg.igHandle || saved.ig),
  closed: Array.isArray(unifiedCfg.closedDates)
    ? unifiedCfg.closedDates
    : (Array.isArray(saved.closed) ? saved.closed : ['2026-12-25']),
  story: typeof unifiedCfg.story === 'string'
    ? unifiedCfg.story
    : (typeof saved.story === 'string' ? saved.story : ''),
  hours: (unifiedCfg.openHour && unifiedCfg.closeHour)
    ? { open: Number(unifiedCfg.openHour), close: Number(unifiedCfg.closeHour) }
    : ((saved.hours && typeof saved.hours.open === 'number' && typeof saved.hours.close === 'number')
      ? saved.hours
      : { open: 8, close: 22 }),
  wfc: unifiedCfg.wfcStatus || saved.wfc || 'Lega • Banyak Meja Kosong',
  spot: 0,
  slot: null,
  guests: 2,
  menu: [],
  res: initialRes,
  revs: Array.isArray(saved.revs) ? saved.revs.map(normalizeRev) : defaultRevs(),
  gallery: initialGallery,
};

function syncUnifiedSession(user) {
  writeJSON(localStorage, UNIFIED_SESSION_KEY, user || null);
}
function pushUnifiedReservation(item) {
  const st = readJSON(localStorage, UNIFIED_KEY, null);
  if (!st || !Array.isArray(st.reservations)) return;
  st.reservations.unshift({
    id: item.id,
    code: '#RSV-' + String(item.id).slice(-3),
    name: item.name || 'Guest',
    phone: 'Online Member',
    dateLabel: item.date,
    dateIso: item.date,
    time: pad(item.h) + ':00 WITA',
    guests: item.g,
    guestsLabel: item.g + ' Orang',
    area: spots[item.spot] ? spots[item.spot].n : 'Cozy Corner',
    note: item.note || '',
    status: 'Menunggu',
    source: 'member',
  });
  writeJSON(localStorage, UNIFIED_KEY, st);
}
function cancelUnifiedReservation(id) {
  const st = readJSON(localStorage, UNIFIED_KEY, null);
  if (!st || !Array.isArray(st.reservations)) return;
  const target = st.reservations.find(ur => String(ur.id) === String(id));
  if (target) {
    target.status = 'Dibatalkan';
    writeJSON(localStorage, UNIFIED_KEY, st);
  }
}

const savedMenuFlags = saved.menuFlags || {};
for (const c in raw) {
  raw[c].forEach(([n, p, b]) => {
    const f = savedMenuFlags[n] || {};
    S.menu.push({
      c,
      n,
      p,
      best: typeof f.best === 'boolean' ? f.best : b === 'b',
      sold: typeof f.sold === 'boolean' ? f.sold : false,
      img: typeof f.img === 'boolean' ? f.img : defaultImgItems.includes(n),
    });
  });
}

function saveState() {
  const menuFlags = {};
  S.menu.forEach(m => {
    menuFlags[m.n] = { best: m.best, sold: m.sold, img: m.img };
  });
  writeJSON(localStorage, STORE_KEY, {
    user: S.user,
    wa: S.wa,
    ig: S.ig,
    closed: S.closed,
    story: S.story,
    hours: S.hours,
    wfc: S.wfc,
    res: S.res,
    revs: S.revs,
    gallery: S.gallery,
    menuFlags,
    lang,
  });
}

let tab = 'Espresso Based';
let lang = 'en';
try {
  const sharedLang = localStorage.getItem('nubek_lang_v1');
  if (sharedLang === 'id' || sharedLang === 'en') lang = sharedLang;
  else if (saved.lang === 'id') lang = 'id';
} catch (e) {
  if (saved.lang === 'id') lang = 'id';
}

function ph(i, k) {
  const P = [
    ['#285a19', '#eeebdd', '#c9a66b'],
    ['#c9a66b', '#3b2a1a', '#eeebdd'],
    ['#d8d2b8', '#285a19', '#1a1a16'],
    ['#8fb7c9', '#1a1a16', '#eeebdd'],
    ['#e2b5a0', '#5a2a19', '#285a19'],
  ][i % 5];
  const s = k == 'cup'
    ? `<ellipse cx="200" cy="215" rx="130" ry="30" fill="${P[1]}" opacity=".25"/><rect x="130" y="110" width="130" height="100" rx="18" fill="${P[1]}"/><path d="M260 135h32a22 22 0 010 50h-32" stroke="${P[1]}" stroke-width="12" fill="none"/><path d="M165 90c-12-20 12-30 0-50M205 90c-12-20 12-30 0-50" stroke="${P[2]}" stroke-width="7" fill="none" stroke-linecap="round"/>`
    : `<rect x="40" y="40" width="${90 + i * 14}" height="130" fill="${P[1]}" opacity=".28"/><circle cx="${300 - i * 18}" cy="70" r="26" fill="${P[2]}"/><path d="M${300 - i * 18} 96v70" stroke="${P[1]}" stroke-width="4"/><rect x="60" y="190" width="280" height="14" rx="4" fill="${P[1]}"/><rect x="90" y="204" width="10" height="70" fill="${P[1]}"/><rect x="300" y="204" width="10" height="70" fill="${P[1]}"/><rect x="${120 + i * 10}" y="150" width="60" height="40" rx="10" fill="${P[2]}"/>`;
  return 'data:image/svg+xml,' + encodeURIComponent(`<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice"><rect width="400" height="300" fill="${P[0]}"/>${s}<text x="12" y="290" font-size="12" fill="${P[1]}" opacity=".6" font-family="sans-serif">foto contoh</text></svg>`);
}
const img = (i, k, alt) => `<img src="${ph(i, k)}" alt="${alt || ''}" loading="lazy">`;

function toast(t) {
  const e = $('#toast');
  if (!e) return;
  e.textContent = lang === 'id' ? trn(t) : t;
  e.classList.add('show');
  clearTimeout(toast.t);
  toast.t = setTimeout(() => e.classList.remove('show'), 2000);
}

/* menu */
function drawMenu() {
  const tabsEl = $('#tabs');
  const itemsEl = $('#items');
  const vitemEl = $('#vitem');
  if (tabsEl) {
    tabsEl.innerHTML = Object.keys(raw).map(c => `<button role="tab" aria-selected="${c == tab}" data-c="${c}">${c}</button>`).join('');
  }
  if (itemsEl) {
    itemsEl.innerHTML = S.menu.filter(m => m.c == tab).map(m =>
      `<li class="${m.sold ? 'sold' : ''}">${m.img ? `<span class="ph th">${img(S.menu.indexOf(m), 'cup', m.n)}</span>` : ''}<span class="n">${m.n}</span>${m.best ? '<span class="tag">Best seller</span>' : ''}${m.sold ? '<span class="tag so">Sold out</span>' : ''}<span class="lead"></span><span class="p">${m.p || '—'}</span></li>`
    ).join('');
  }
  if (vitemEl) {
    vitemEl.innerHTML = S.menu.map(m => `<option>${m.n}</option>`).join('');
  }
}
if ($('#tabs')) {
  $('#tabs').onclick = e => {
    const b = e.target.closest('button');
    if (b) {
      tab = b.dataset.c;
      drawMenu();
    }
  };
}

/* story */
function drawStory() {
  const box = $('#storyBox');
  if (box && S.story) {
    box.innerHTML = '<p>' + esc(S.story) + '</p>';
  }
}

/* hours */
const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
function drawHours() {
  if ($('#hours')) {
    $('#hours').innerHTML = [1, 2, 3, 4, 5, 6, 0].map(d =>
      `<tr><td>${days[d]}</td><td>${d == 1 ? 'Closed' : pad(S.hours.open) + '.00–' + S.hours.close + '.00'}</td></tr>`
    ).join('');
  }
  if ($('#special')) {
    $('#special').textContent = S.closed.length ? 'Special closure: ' + S.closed.join(', ') : '';
  }
  const n = new Date();
  const o = n.getDay() != 1 && !S.closed.includes(iso(n)) && n.getHours() >= S.hours.open && n.getHours() < S.hours.close;
  if ($('#dot')) $('#dot').className = 'dot' + (o ? '' : ' off');
  if ($('#openTxt')) $('#openTxt').textContent = o ? `Open now, until ${S.hours.close}.00` : 'Closed now · open Tuesday–Sunday';
  if ($('#wa')) $('#wa').href = 'https://wa.me/' + S.wa + '?text=' + encodeURIComponent('Halo Nubek, mau tanya akses masuk gang dan parkir.');
}

const WFC_EN = {
  'Lega • Banyak Meja Kosong': 'Plenty of seats • Many spots free',
  'Cukup Ramai • Masih Ada Spot': 'Moderately busy • Spots available',
  'Penuh • Hubungi WA': 'Full • Contact WhatsApp',
};
function formatWfcText(rawWfc) {
  if (!rawWfc) return '';
  return lang === 'en' && WFC_EN[rawWfc] ? WFC_EN[rawWfc] : rawWfc;
}

/* reservation */
function drawSpots() {
  const stageEl = $('#stage');
  const spotsEl = $('#spots');
  if ($('#placesWfc') && S.wfc) $('#placesWfc').textContent = formatWfcText(S.wfc);
  if (!stageEl || !spotsEl) return;
  const sp = spots[S.spot];
  const thumbs = spots.filter((_, idx) => idx !== S.spot).slice(0, 3);
  stageEl.innerHTML = `<div class="ph stage"><img src="${esc(sp.img)}" alt="${esc(sp.n)}"></div><div class="thumbs">${thumbs.map(t => `<div class="ph"><img src="${esc(t.img)}" alt="${esc(t.n)}"></div>`).join('')}</div>`;
  spotsEl.innerHTML = spots.map((s, i) =>
    `<button type="button" class="spot" aria-pressed="${i == S.spot}" data-i="${i}"><div class="ph art"><img src="${esc(s.img)}" alt="${esc(s.n)}"></div><div><b>${s.n}${s.ac ? ' ❄ AC' : ''}</b><span>${s.d}<br>Capacity ${s.cap} guests</span></div></button>`
  ).join('');
}
if ($('#spots')) {
  $('#spots').onclick = e => {
    const b = e.target.closest('.spot');
    if (b) {
      S.spot = +b.dataset.i;
      S.slot = null;
      drawSpots();
      drawSlots();
    }
  };
}
const left = (sp, date, h) => spots[sp].cap - S.res.filter(r => r.spot == sp && r.date == date && r.h == h && r.st != 'Cancelled').reduce((a, r) => a + r.g, 0);
function drawSlots() {
  const rdate = $('#rdate');
  const slotsEl = $('#slots');
  const m = $('#rmsg');
  if (!rdate || !slotsEl || !m) return;
  const d = rdate.value;
  m.className = 'msg';
  m.textContent = '';
  if (!d) {
    slotsEl.innerHTML = '<small>Pick a date first.</small>';
    return;
  }
  const dt = new Date(d + 'T00:00');
  if (dt.getDay() == 1 || S.closed.includes(d)) {
    slotsEl.innerHTML = '';
    m.textContent = dt.getDay() == 1 ? 'We are closed on Mondays. Pick Tuesday–Sunday.' : 'Closed on this date. Pick another date.';
    return;
  }
  let h = '';
  for (let t = S.hours.open; t < S.hours.close - 1; t++) {
    const l = left(S.spot, d, t);
    h += `<button type="button" data-h="${t}" aria-pressed="${S.slot == t}" ${l < S.guests ? 'disabled' : ''}>${pad(t)}.00<small>${l < S.guests ? 'Full' : 'left ' + l}</small></button>`;
  }
  slotsEl.innerHTML = h;
}
if ($('#slots')) {
  $('#slots').onclick = e => {
    const b = e.target.closest('button');
    if (b && !b.disabled) {
      S.slot = +b.dataset.h;
      drawSlots();
    }
  };
}
if ($('#rdate')) {
  $('#rdate').min = today;
  $('#rdate').onchange = () => {
    S.slot = null;
    drawSlots();
  };
}
if ($('#gm')) {
  $('#gm').onclick = () => {
    S.guests = Math.max(1, S.guests - 1);
    $('#gv').textContent = S.guests;
    drawSlots();
  };
}
if ($('#gp')) {
  $('#gp').onclick = () => {
    S.guests = Math.min(10, S.guests + 1);
    $('#gv').textContent = S.guests;
    drawSlots();
  };
}
function submitRes() {
  const m = $('#rmsg');
  const d = $('#rdate').value;
  if (!d || S.slot == null) {
    m.className = 'msg';
    m.textContent = 'Pick a date and time first.';
    return;
  }
  if (left(S.spot, d, S.slot) < S.guests) {
    m.className = 'msg';
    m.textContent = 'That slot just filled up. Pick another time.';
    S.slot = null;
    drawSlots();
    return;
  }
  const newRes = {
    id: Date.now(),
    u: S.user.mail,
    name: S.user.name,
    spot: S.spot,
    date: d,
    h: S.slot,
    g: S.guests,
    st: 'Pending',
    note: $('#rnote').value,
  };
  S.res.push(newRes);
  pushUnifiedReservation(newRes);
  saveState();
  S.slot = null;
  drawSlots();
  m.className = 'msg ok';
  m.textContent = 'Reservation sent. Status: Pending, awaiting confirmation from the shop.';
  toast('Reservation sent');
  drawAcc();
  drawAdmin();
}
if ($('#rform')) {
  $('#rform').onsubmit = e => {
    e.preventDefault();
    const d = $('#rdate').value;
    if (!d || S.slot == null) return submitRes();
    if (!S.user) {
      if (left(S.spot, d, S.slot) < S.guests) {
        $('#rmsg').className = 'msg';
        $('#rmsg').textContent = 'That slot just filled up. Pick another time.';
        S.slot = null;
        drawSlots();
        return;
      }
      writeJSON(sessionStorage, PENDING_KEY, {
        type: 'reservation',
        spot: S.spot,
        date: d,
        h: S.slot,
        g: S.guests,
        note: $('#rnote').value,
        ret: R.places + '#reservasi',
        noteMsg: 'Sign in to secure your reservation. Your date and time are kept.',
      });
      location.href = R.login;
    } else {
      submitRes();
    }
  };
}

/* login & account sync */
function sync() {
  const u = S.user;
  const ad = u && u.role == 'admin';
  const a = $('#navAcc');
  if (a) {
    a.classList.toggle('in', !!u);
    const accI = $('#accI');
    if (accI) accI.textContent = u ? u.name[0].toUpperCase() : '';
    a.href = u ? (ad ? (R.adminDashboard || R.admin) : R.account) : R.login;
    a.setAttribute('aria-label', u ? 'Account: ' + u.name : 'Sign in');
    a.title = a.getAttribute('aria-label');
  }
  if ($('#pubMobileBtn') && $('#pubMobileDrawer')) {
    $('#pubMobileBtn').onclick = () => {
      const hidden = $('#pubMobileDrawer').hasAttribute('hidden');
      if (hidden) $('#pubMobileDrawer').removeAttribute('hidden');
      else $('#pubMobileDrawer').setAttribute('hidden', '');
      $('#pubMobileBtn').setAttribute('aria-expanded', String(hidden));
    };
  }
  if ($('#pubNavAccMob')) {
    $('#pubNavAccMob').href = u ? (ad ? (R.adminDashboard || R.admin) : R.account) : R.login;
    $('#pubNavAccMob').textContent = u ? (ad ? 'Admin Dashboard' : 'Akun Saya (' + u.name + ')') : 'Login / Akun';
  }
  if ($('#authnote')) {
    $('#authnote').textContent = u ? '' : 'Please sign in to complete your reservation.';
  }
  drawAcc();
}
let accFilter = 'all';
let accCancelConfirm = null;
function drawAcc() {
  const hello = $('#accHello');
  const myres = $('#myres');
  if (!hello && !myres) return;
  if (hello) hello.textContent = S.user ? `Signed in as ${S.user.name} (${S.user.mail})` : '';
  if ($('#accAvatar')) $('#accAvatar').textContent = S.user ? S.user.name[0].toUpperCase() : 'U';
  if ($('#accNameInput') && S.user && document.activeElement !== $('#accNameInput')) {
    $('#accNameInput').value = S.user.name;
  }
  if ($('#accEmailInput') && S.user) $('#accEmailInput').value = S.user.mail;
  if ($('#accWa')) {
    $('#accWa').href = 'https://wa.me/' + S.wa + '?text=' + encodeURIComponent('Halo Nubek, saya ingin konfirmasi reservasi.');
  }
  const mine = S.res.filter(r => S.user && r.u == S.user.mail);
  if ($('#accStats')) {
    const activeCount = mine.filter(r => r.st === 'Pending' || r.st === 'Confirmed').length;
    const doneCount = mine.filter(r => r.st === 'Completed').length;
    $('#accStats').innerHTML = `
      <div class="stat"><b>${activeCount}</b>Active bookings</div>
      <div class="stat"><b>${doneCount}</b>Completed visits</div>
      <div class="stat"><b>${mine.length}</b>Total bookings</div>
    `;
  }
  const list = mine.filter(r => {
    if (accFilter === 'active') return r.st === 'Pending' || r.st === 'Confirmed';
    if (accFilter === 'Completed' || accFilter === 'Cancelled') return r.st === accFilter;
    return true;
  });
  if (myres) {
    if (!mine.length) {
      myres.innerHTML = `<div class="card"><span>No reservations yet.</span> <a class="btn g sm" href="${R.places}">Book a spot</a></div>`;
      return;
    }
    myres.innerHTML = list.length
      ? list.map(r => {
        const confirming = String(accCancelConfirm) === String(r.id);
        return `<div class="card">
          <div>
            <b>${spots[r.spot].n}</b>
            <br><small>${r.date} · ${pad(r.h)}.00 · ${r.g} guests</small>
            ${r.note ? `<br><small class="hint">Note: ${esc(r.note)}</small>` : ''}
          </div>
          <span class="badge ${r.st}">${r.st}</span>
          <div class="tog">
            ${r.st == 'Pending' || r.st == 'Confirmed' ? `<button type="button" data-x="${r.id}">${confirming ? 'Confirm cancel' : 'Cancel'}</button>` : ''}
            ${r.st == 'Completed' ? `<a class="btn g sm" href="#accRevForm">Write a review</a>` : ''}
            ${r.st == 'Cancelled' ? `<a class="btn alt sm" href="${R.places}">Book again</a>` : ''}
          </div>
        </div>`;
      }).join('')
      : '<div class="card"><span class="hint">No reservations match this filter.</span></div>';
  }
}
if ($('#accFilter')) {
  $('#accFilter').onclick = e => {
    const b = e.target.closest('button[data-af]');
    if (!b) return;
    accFilter = b.dataset.af;
    accCancelConfirm = null;
    $$('#accFilter button').forEach(x => x.classList.toggle('on', x === b));
    drawAcc();
  };
}
if ($('#accProfileForm')) {
  $('#accProfileForm').onsubmit = e => {
    e.preventDefault();
    if (!S.user) return;
    const name = $('#accNameInput').value.trim();
    const msg = $('#accMsg');
    if (!name) {
      msg.className = 'msg';
      msg.textContent = 'Please enter your name.';
      return;
    }
    S.user.name = name;
    syncUnifiedSession(S.user);
    saveState();
    sync();
    msg.className = 'msg ok';
    msg.textContent = 'Name updated';
    toast('Name updated');
  };
}
if ($('#accRevMenu')) {
  const unifiedMenu = (readJSON(localStorage, UNIFIED_KEY, null) || {}).menu;
  const names = Array.isArray(unifiedMenu) && unifiedMenu.length ? unifiedMenu.map(m => m.name) : S.menu.map(m => m.n);
  $('#accRevMenu').innerHTML = names.map(n => `<option value="${esc(n)}">${esc(n)}</option>`).join('');
}
if ($('#accRevForm')) {
  $('#accRevForm').onsubmit = e => {
    e.preventDefault();
    if (!S.user) return;
    const quote = $('#accRevText').value.replace(/[<>]/g, '').trim();
    const msg = $('#accRevMsg');
    if (!quote) {
      msg.className = 'msg';
      msg.textContent = 'Please write your review.';
      return;
    }
    const menuName = $('#accRevMenu').value || 'Es Kopi Susu';
    const rating = $('#accRevStar').value || '5.0';
    const st = readJSON(localStorage, UNIFIED_KEY, null);
    if (st && Array.isArray(st.reviews)) {
      st.reviews.unshift({
        id: Date.now(),
        name: S.user.name,
        date: today,
        rating,
        menu: menuName,
        vibe: 'ulasan member',
        quote,
        status: 'Menunggu',
        reply: '',
      });
      writeJSON(localStorage, UNIFIED_KEY, st);
    }
    S.revs.unshift({
      id: Date.now(),
      name: S.user.name,
      item: menuName,
      text: quote,
      star: Math.round(Number(rating)) || 5,
      status: 'published',
      date: today,
      reply: '',
    });
    saveState();
    $('#accRevText').value = '';
    msg.className = 'msg ok';
    msg.textContent = 'Review submitted for moderation';
    toast('Review sent, thank you!');
  };
}
if ($('#myres')) {
  $('#myres').onclick = e => {
    const b = e.target.closest('[data-x]');
    if (b) {
      const id = b.dataset.x;
      if (String(accCancelConfirm) !== String(id)) {
        accCancelConfirm = id;
        drawAcc();
        return;
      }
      accCancelConfirm = null;
      const target = S.res.find(r => r.id == id);
      if (target) {
        target.st = 'Cancelled';
        cancelUnifiedReservation(id);
        saveState();
        drawAcc();
        drawAdmin();
        drawSlots();
        toast('Reservation cancelled');
      }
    }
  };
}
if ($('#logout')) {
  $('#logout').onclick = () => {
    S.user = null;
    syncUnifiedSession(null);
    saveState();
    sync();
    location.href = R.home;
  };
}

/* reviews */
function drawRevs() {
  if ($('#revs')) {
    const pub = S.revs.filter(r => r.status !== 'hidden');
    $('#revs').innerHTML = pub.map(r =>
      `<div class="rev"><span class="star">${'★'.repeat(r.star)}${'☆'.repeat(5 - r.star)}</span><q>${esc(r.text)}</q>${r.reply ? `<p class="rev-reply"><b>Nubek:</b> ${esc(r.reply)}</p>` : ''}<small>${esc(r.name)} · ${esc(r.item)}</small></div>`
    ).join('');
  }
}
if ($('#vform')) {
  $('#vform').onsubmit = e => {
    e.preventDefault();
    if (!S.user) {
      writeJSON(sessionStorage, PENDING_KEY, {
        type: 'review',
        item: $('#vitem').value,
        text: $('#vtext').value.replace(/[<>]/g, ''),
        star: +$('#vstar').value,
        ret: R.home + '#review',
        noteMsg: 'Sign in to write a review.',
      });
      location.href = R.login;
    } else {
      S.revs.unshift({
        id: Date.now(),
        name: S.user.name,
        item: $('#vitem').value,
        text: $('#vtext').value.replace(/[<>]/g, ''),
        star: +$('#vstar').value,
        status: 'published',
        date: today,
      });
      saveState();
      $('#vtext').value = '';
      drawRevs();
      toast('Review sent, thank you!');
    }
  };
}

/* admin */
function drawAdmin() {
  if ($('#amenu')) {
    $('#amenu').innerHTML = S.menu.map((m, i) =>
      `<div class="card" style="margin:8px 0;padding:10px 14px"><span>${m.n} <small>${m.p}K</small></span><span class="tog"><button class="${m.best ? 'on' : ''}" data-b="${i}">Best seller</button><button class="${m.sold ? 'on' : ''}" data-s="${i}">Sold out</button><button class="${m.img ? 'on' : ''}" data-p="${i}">Photo</button></span></div>`
    ).join('');
  }
  if ($('#ares')) {
    $('#ares').innerHTML = S.res.map(r =>
      `<div class="card" style="margin:8px 0"><div><b>${esc(r.name)}</b> · ${spots[r.spot].n}<br><small>${r.date} ${pad(r.h)}.00 · ${r.g} guests</small></div><span class="badge ${r.st}">${r.st}</span><span class="tog">${r.st == 'Pending' ? `<button data-a="${r.id}|Confirmed">Approve</button><button data-a="${r.id}|Cancelled">Reject</button>` : ''}${r.st == 'Confirmed' ? `<button data-a="${r.id}|Completed">Guest arrived</button>` : ''}</span></div>`
    ).join('');
  }
  if ($('#awa')) $('#awa').value = S.wa;
  if ($('#astory') && S.story) $('#astory').value = S.story;
  if ($('#stats')) {
    const c = s => S.res.filter(r => r.st == s).length;
    $('#stats').innerHTML = `<div class="stat"><b>${c('Pending')}</b>Awaiting confirmation</div><div class="stat"><b>${S.res.filter(r => r.date == today && r.st != 'Cancelled').length}</b>Reservations today</div><div class="stat"><b>${S.menu.filter(m => m.sold).length}</b>Sold-out items</div>`;
  }
}
if ($('.view.admin')) {
  $('.view.admin').onclick = e => {
    const b = e.target.closest('button');
    if (!b) return;
    const d = b.dataset;
    if (!d.t && d.p === undefined && d.b === undefined && d.s === undefined && !d.a) return;
    if (d.t) {
      $$('.atabs button[data-t]').forEach(x => x.classList.toggle('on', x == b));
      $$('.ap').forEach(x => x.classList.toggle('on', x.id == d.t));
    }
    if (d.p !== undefined) S.menu[d.p].img = !S.menu[d.p].img;
    if (d.b !== undefined) S.menu[d.b].best = !S.menu[d.b].best;
    if (d.s !== undefined) S.menu[d.s].sold = !S.menu[d.s].sold;
    if (d.a) {
      const [i, st] = d.a.split('|');
      const target = S.res.find(r => r.id == i);
      if (target) target.st = st;
    }
    saveState();
    drawAdmin();
    drawMenu();
    drawAcc();
    drawSlots();
  };
}
if ($('#aform')) {
  $('#aform').onsubmit = e => {
    e.preventDefault();
    S.wa = normalizeWa($('#awa').value) || S.wa;
    const st = $('#astory').value.trim();
    if (st) S.story = st;
    if ($('#aclose').value && !S.closed.includes($('#aclose').value)) {
      S.closed.push($('#aclose').value);
    }
    saveState();
    drawStory();
    drawHours();
    drawSlots();
    toast('Operating info saved');
  };
}
if ($('#logout2')) {
  $('#logout2').onclick = () => {
    S.user = null;
    saveState();
    sync();
    location.href = R.home;
  };
}

/* admin settings */
function wfcLabel(v) {
  if (v === 'ramai') return 'Moderately busy';
  if (v === 'penuh') return 'Full';
  return 'Plenty of seats';
}
function syncSettingPreviews() {
  if ($('#setWaPreview')) {
    const num = normalizeWa($('#setWa').value) || S.wa;
    $('#setWaPreview').textContent = 'wa.me/' + num;
  }
  if ($('#setIgPreview')) {
    const h = normalizeIg($('#setIg').value);
    $('#setIgPreview').textContent = '@' + h;
  }
}
function drawAdminSettings() {
  if (!$('#setForm')) return;
  $('#setWa').value = S.wa;
  $('#setIg').value = '@' + S.ig;
  $('#setOpen').value = String(S.hours.open);
  $('#setClose').value = String(S.hours.close);
  $('#setWfc').value = S.wfc;
  $('#setStory').value = S.story;
  if ($('#setCloseDate')) $('#setCloseDate').min = today;
  syncSettingPreviews();
  if ($('#setStats')) {
    $('#setStats').innerHTML = `
      <div class="stat"><b>${pad(S.hours.open)}.00–${pad(S.hours.close)}.00</b>Opening hours</div>
      <div class="stat"><b>${S.closed.length}</b>Closed dates</div>
      <div class="stat"><b>${wfcLabel(S.wfc)}</b>Live seat status</div>
    `;
  }
  if ($('#setLivePreview')) {
    const now = new Date();
    const isOpen = now.getDay() != 1 && !S.closed.includes(iso(now)) && now.getHours() >= S.hours.open && now.getHours() < S.hours.close;
    $('#setLivePreview').innerHTML = `
      <div class="live-row"><span>Status now</span><span class="badge ${isOpen ? 'Active' : 'Archived'}">${isOpen ? 'Open now' : 'Closed now'}</span></div>
      <div class="live-row"><span>Hours</span><b>Tue–Sun · ${pad(S.hours.open)}.00–${pad(S.hours.close)}.00</b></div>
      <div class="live-row"><span>WhatsApp</span><a href="https://wa.me/${esc(S.wa)}" target="_blank" rel="noopener">wa.me/${esc(S.wa)}</a></div>
      <div class="live-row"><span>Instagram</span><b>@${esc(S.ig)}</b></div>
      <div class="live-row"><span>Seat availability</span><span class="badge Active">${wfcLabel(S.wfc)}</span></div>
      <div class="live-row"><span>Story</span><small>${S.story ? esc(S.story.slice(0, 60) + (S.story.length > 60 ? '…' : '')) : 'Default story active'}</small></div>
    `;
  }
  if ($('#setClosedList')) {
    $('#setClosedList').innerHTML = S.closed.length
      ? S.closed.map(d => `<span class="chip">${esc(d)} <button type="button" data-rm-close="${esc(d)}" aria-label="Remove ${esc(d)}">×</button></span>`).join('')
      : '<span class="hint">No special closure dates set.</span>';
  }
}
if ($('#setForm')) {
  const checkHoursInline = () => {
    const msg = $('#setMsg');
    if (!msg) return;
    if (+$('#setOpen').value >= +$('#setClose').value) {
      msg.className = 'msg';
      msg.textContent = 'Closing hour must be later than opening hour.';
    } else if (msg.textContent === 'Closing hour must be later than opening hour.') {
      msg.textContent = '';
    }
  };
  $('#setWa').oninput = syncSettingPreviews;
  $('#setIg').oninput = syncSettingPreviews;
  $('#setOpen').onchange = checkHoursInline;
  $('#setClose').onchange = checkHoursInline;
  $('#setForm').onsubmit = e => {
    e.preventDefault();
    const wa = normalizeWa($('#setWa').value);
    const open = +$('#setOpen').value;
    const close = +$('#setClose').value;
    const msg = $('#setMsg');
    if (wa.length < 9) {
      msg.className = 'msg';
      msg.textContent = 'Enter a valid WhatsApp number.';
      return;
    }
    if (open >= close) {
      msg.className = 'msg';
      msg.textContent = 'Closing hour must be later than opening hour.';
      return;
    }
    S.wa = wa;
    S.ig = normalizeIg($('#setIg').value);
    S.hours = { open, close };
    S.wfc = $('#setWfc').value;
    S.story = $('#setStory').value.trim();
    saveState();
    drawAdminSettings();
    drawHours();
    drawStory();
    drawSlots();
    msg.className = 'msg ok';
    msg.textContent = 'Settings saved';
    toast('Settings saved');
  };
}
if ($('#setCloseAdd')) {
  $('#setCloseAdd').onclick = () => {
    const val = $('#setCloseDate').value;
    if (!val) return toast('Pick a closure date first');
    if (val < today) return toast('Pick today or a future date');
    if (S.closed.includes(val)) return toast('Date is already in closure list');
    S.closed.push(val);
    S.closed.sort();
    saveState();
    drawAdminSettings();
    drawHours();
    drawSlots();
    $('#setCloseDate').value = '';
    toast('Closure date added');
  };
}
if ($('#setClosedList')) {
  $('#setClosedList').onclick = e => {
    const btn = e.target.closest('[data-rm-close]');
    if (!btn) return;
    const d = btn.dataset.rmClose;
    S.closed = S.closed.filter(x => x !== d);
    saveState();
    drawAdminSettings();
    drawHours();
    drawSlots();
    toast('Closure date removed');
  };
}
let resetArmed = null;
if ($('#setReset')) {
  $('#setReset').onclick = () => {
    const btn = $('#setReset');
    const hint = $('#setResetHint');
    if (!resetArmed) {
      resetArmed = setTimeout(() => {
        resetArmed = null;
        btn.textContent = 'Reset demo data';
        if (hint) hint.textContent = '';
      }, 4000);
      btn.textContent = 'Confirm reset';
      if (hint) hint.textContent = 'Click again within 4s to confirm.';
      return;
    }
    clearTimeout(resetArmed);
    resetArmed = null;
    btn.textContent = 'Reset demo data';
    if (hint) hint.textContent = '';
    S.wa = '6281234567890';
    S.ig = 'nubekcoffee';
    S.closed = ['2026-12-25'];
    S.story = '';
    S.hours = { open: 10, close: 22 };
    S.wfc = 'lega';
    S.res = defaultRes();
    S.revs = defaultRevs();
    S.gallery = defaultGallery();
    S.menu.forEach(m => {
      m.sold = false;
      m.img = defaultImgItems.includes(m.n);
    });
    saveState();
    drawAdminSettings();
    drawHours();
    drawStory();
    drawSlots();
    toast('Demo data restored');
  };
}

/* admin reviews */
let revFilter = 'all';
let revStarFilter = 'all';
let revSort = 'newest';
let revQuery = '';
let revDelConfirm = null;
let revReplyOpenId = null;
function drawAdminReviews() {
  if (!$('#revAdminList')) return;
  const pubCount = S.revs.filter(r => r.status !== 'hidden').length;
  const hidCount = S.revs.filter(r => r.status === 'hidden').length;
  const avg = S.revs.length
    ? (S.revs.reduce((acc, r) => acc + r.star, 0) / S.revs.length).toFixed(1)
    : '0.0';
  if ($('#revStats')) {
    $('#revStats').innerHTML = `
      <div class="stat"><b>${pubCount}</b>Published</div>
      <div class="stat"><b>${hidCount}</b>Hidden</div>
      <div class="stat"><b>${avg} ★</b>Average rating</div>
    `;
  }
  const q = revQuery.trim().toLowerCase();
  let list = S.revs.filter(r => {
    if (revFilter === 'published' && r.status === 'hidden') return false;
    if (revFilter === 'hidden' && r.status !== 'hidden') return false;
    if (revStarFilter === '5' && r.star !== 5) return false;
    if (revStarFilter === '4' && r.star !== 4) return false;
    if (revStarFilter === 'low' && r.star > 3) return false;
    if (q && !(r.name + ' ' + r.item + ' ' + r.text + ' ' + (r.reply || '')).toLowerCase().includes(q)) return false;
    return true;
  });
  if (revSort === 'high') list = [...list].sort((a, b) => b.star - a.star);
  if (revSort === 'low') list = [...list].sort((a, b) => a.star - b.star);
  $('#revAdminList').innerHTML = list.length
    ? list.map(r => {
      const isHidden = r.status === 'hidden';
      const confirming = String(revDelConfirm) === String(r.id);
      const replying = String(revReplyOpenId) === String(r.id);
      return `<div class="card rev-admin-card">
        <div>
          <span class="star">${'★'.repeat(r.star)}${'☆'.repeat(5 - r.star)}</span>
          <b>${esc(r.name)}</b> · ${esc(r.item)} · <small>${esc(r.date || today)}</small>
          <p class="rev-quote">“${esc(r.text)}”</p>
          ${r.reply ? `<p class="rev-reply"><b>Reply:</b> ${esc(r.reply)}</p>` : ''}
          ${replying ? `<form class="rev-reply-form" data-rr-form="${r.id}"><input type="text" name="reply" value="${esc(r.reply || '')}" placeholder="Write a short shop reply..."><button class="btn sm" type="submit">Save reply</button></form>` : ''}
        </div>
        <span class="badge ${isHidden ? 'Hidden' : 'Published'}">${isHidden ? 'Hidden' : 'Published'}</span>
        <span class="tog">
          <button type="button" data-rr="${r.id}">${r.reply ? 'Edit reply' : 'Reply'}</button>
          <button type="button" class="${!isHidden ? 'on' : ''}" data-rt="${r.id}">${isHidden ? 'Publish' : 'Hide'}</button>
          <button type="button" data-rd="${r.id}">${confirming ? 'Confirm delete' : 'Delete'}</button>
        </span>
      </div>`;
    }).join('')
    : '<div class="card"><span class="hint">No reviews match your filter.</span></div>';
}
if ($('#revFilter')) {
  $('#revFilter').onclick = e => {
    const b = e.target.closest('button[data-rf]');
    if (!b) return;
    revFilter = b.dataset.rf;
    $$('#revFilter button').forEach(x => x.classList.toggle('on', x === b));
    drawAdminReviews();
  };
}
if ($('#revStarFilter')) {
  $('#revStarFilter').onchange = () => {
    revStarFilter = $('#revStarFilter').value;
    drawAdminReviews();
  };
}
if ($('#revSort')) {
  $('#revSort').onchange = () => {
    revSort = $('#revSort').value;
    drawAdminReviews();
  };
}
if ($('#revSearch')) {
  $('#revSearch').oninput = () => {
    revQuery = $('#revSearch').value;
    drawAdminReviews();
  };
}
if ($('#revAdminList')) {
  $('#revAdminList').onsubmit = e => {
    const form = e.target.closest('[data-rr-form]');
    if (!form) return;
    e.preventDefault();
    const target = S.revs.find(r => String(r.id) === String(form.dataset.rrForm));
    if (target) {
      target.reply = form.elements.reply.value.trim();
      revReplyOpenId = null;
      saveState();
      drawAdminReviews();
      drawRevs();
      toast(target.reply ? 'Reply saved' : 'Reply cleared');
    }
  };
  $('#revAdminList').onclick = e => {
    const rep = e.target.closest('[data-rr]');
    if (rep) {
      const id = rep.dataset.rr;
      revReplyOpenId = String(revReplyOpenId) === String(id) ? null : id;
      revDelConfirm = null;
      drawAdminReviews();
      const inp = $('#revAdminList input[name="reply"]');
      if (inp) inp.focus();
      return;
    }
    const tog = e.target.closest('[data-rt]');
    if (tog) {
      const target = S.revs.find(r => String(r.id) === String(tog.dataset.rt));
      if (target) {
        target.status = target.status === 'hidden' ? 'published' : 'hidden';
        revDelConfirm = null;
        saveState();
        drawAdminReviews();
        drawRevs();
        toast(target.status === 'hidden' ? 'Review hidden' : 'Review published');
      }
      return;
    }
    const del = e.target.closest('[data-rd]');
    if (del) {
      const id = del.dataset.rd;
      if (String(revDelConfirm) !== String(id)) {
        revDelConfirm = id;
        drawAdminReviews();
        return;
      }
      revDelConfirm = null;
      S.revs = S.revs.filter(r => String(r.id) !== String(id));
      saveState();
      drawAdminReviews();
      drawRevs();
      toast('Review deleted');
    }
  };
}

/* admin gallery */
let galFilter = 'all';
let galCustomData = '';
let galDelConfirm = null;
function resizeImageFile(file) {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.onerror = () => reject(new Error('Read failed'));
    reader.onload = () => {
      const im = new Image();
      im.onerror = () => reject(new Error('Invalid image'));
      im.onload = () => {
        const maxW = 900;
        const scale = Math.min(1, maxW / im.width);
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(im.width * scale);
        canvas.height = Math.round(im.height * scale);
        canvas.getContext('2d').drawImage(im, 0, 0, canvas.width, canvas.height);
        resolve(canvas.toDataURL('image/jpeg', 0.78));
      };
      im.src = reader.result;
    };
    reader.readAsDataURL(file);
  });
}
function resetGalForm() {
  if (!$('#galForm')) return;
  $('#galEditId').value = '';
  $('#galTitle').value = '';
  $('#galCat').value = 'Interior';
  $('#galStatus').value = 'active';
  $('#galPreset').value = '/assets/images/hero_cozy_cafe.jpg';
  $('#galFile').value = '';
  galCustomData = '';
  $('#galImgPreview').src = '/assets/images/hero_cozy_cafe.jpg';
  $('#galFormTitle').textContent = 'Add gallery photo';
  $('#galSubmit').textContent = 'Add photo';
  $('#galCancel').style.display = 'none';
}
function filteredGallery() {
  return S.gallery.filter(g => {
    if (galFilter === 'active') return g.status === 'active';
    if (galFilter === 'archived') return g.status !== 'active';
    return true;
  });
}
function drawAdminGallery() {
  if (!$('#galAdminList')) return;
  const activeCount = S.gallery.filter(g => g.status === 'active').length;
  const archCount = S.gallery.filter(g => g.status !== 'active').length;
  if ($('#galStats')) {
    $('#galStats').innerHTML = `
      <div class="stat"><b>${activeCount}</b>Active slides</div>
      <div class="stat"><b>${archCount}</b>Archived</div>
      <div class="stat"><b>${S.gallery.length}</b>Total photos</div>
    `;
  }
  const items = filteredGallery();
  const editingId = $('#galEditId') ? $('#galEditId').value : '';
  $('#galAdminList').innerHTML = items.length
    ? items.map((g, pos) => {
      const idx = S.gallery.findIndex(x => String(x.id) === String(g.id));
      const active = g.status === 'active';
      const confirming = String(galDelConfirm) === String(g.id);
      const isEditing = editingId && String(editingId) === String(g.id);
      return `<div class="card gal-item${isEditing ? ' is-editing' : ''}">
        <div class="gal-thumb"><img src="${esc(g.src)}" alt="${esc(g.title)}"></div>
        <div style="display:flex;justify-content:space-between;align-items:start;gap:8px">
          <div>
            <b>${esc(g.title)}</b>
            <br><small>${esc(g.cat)} · #${idx + 1}</small>
          </div>
          <span class="badge ${active ? 'Active' : 'Archived'}">${active ? 'Active' : 'Archived'}</span>
        </div>
        <div class="gal-actions">
          <button type="button" data-gm="up|${g.id}" ${pos === 0 ? 'disabled' : ''}>Up</button>
          <button type="button" data-gm="down|${g.id}" ${pos === items.length - 1 ? 'disabled' : ''}>Down</button>
          <button type="button" data-ge="${g.id}">Edit</button>
          <button type="button" class="${active ? 'on' : ''}" data-gt="${g.id}">${active ? 'Archive' : 'Show'}</button>
          <button type="button" class="danger" data-gd="${g.id}">${confirming ? 'Confirm' : 'Delete'}</button>
        </div>
      </div>`;
    }).join('')
    : '<div class="card"><span class="hint">No photos in this filter.</span></div>';
}
if ($('#galImgPreview')) {
  $('#galImgPreview').onerror = () => {
    $('#galImgPreview').src = '/assets/images/hero_cozy_cafe.jpg';
    if ($('#galMsg')) {
      $('#galMsg').className = 'msg';
      $('#galMsg').textContent = 'Could not load image file';
    }
  };
}
if ($('#galPreset')) {
  $('#galPreset').onchange = () => {
    if ($('#galPreset').value !== 'custom') {
      galCustomData = '';
      if ($('#galFile')) $('#galFile').value = '';
      $('#galImgPreview').src = $('#galPreset').value;
    } else if (galCustomData) {
      $('#galImgPreview').src = galCustomData;
    }
  };
}
if ($('#galFile')) {
  $('#galFile').onchange = async () => {
    const file = $('#galFile').files && $('#galFile').files[0];
    if (!file) return;
    try {
      galCustomData = await resizeImageFile(file);
      $('#galPreset').value = 'custom';
      $('#galImgPreview').src = galCustomData;
      if ($('#galMsg')) $('#galMsg').textContent = '';
    } catch (err) {
      $('#galFile').value = '';
      if ($('#galMsg')) {
        $('#galMsg').className = 'msg';
        $('#galMsg').textContent = 'Could not load image file';
      }
      toast('Could not load image file');
    }
  };
}
if ($('#galCancel')) {
  $('#galCancel').onclick = () => {
    resetGalForm();
    if ($('#galMsg')) $('#galMsg').textContent = '';
    drawAdminGallery();
  };
}
if ($('#galForm')) {
  $('#galForm').onsubmit = e => {
    e.preventDefault();
    const title = $('#galTitle').value.trim();
    const msg = $('#galMsg');
    if (!title) {
      msg.className = 'msg';
      msg.textContent = 'Enter a caption first.';
      return;
    }
    const src = $('#galPreset').value === 'custom'
      ? (galCustomData || $('#galImgPreview').getAttribute('src'))
      : $('#galPreset').value;
    if (!src) {
      msg.className = 'msg';
      msg.textContent = 'Pick a shop photo or upload an image.';
      return;
    }
    const editId = $('#galEditId').value;
    const cat = $('#galCat').value;
    const status = $('#galStatus').value;
    if (editId) {
      const target = S.gallery.find(g => String(g.id) === String(editId));
      if (target) {
        target.title = title;
        target.cat = cat;
        target.status = status;
        target.src = src;
      }
      msg.className = 'msg ok';
      msg.textContent = 'Photo updated';
      toast('Photo updated');
    } else {
      S.gallery.push({ id: Date.now(), title, cat, status, src });
      msg.className = 'msg ok';
      msg.textContent = 'Photo added';
      toast('Photo added');
    }
    saveState();
    resetGalForm();
    drawAdminGallery();
    drawMedia();
  };
}
if ($('#galFilter')) {
  $('#galFilter').onclick = e => {
    const b = e.target.closest('button[data-gf]');
    if (!b) return;
    galFilter = b.dataset.gf;
    $$('#galFilter button').forEach(x => x.classList.toggle('on', x === b));
    drawAdminGallery();
  };
}
if ($('#galAdminList')) {
  $('#galAdminList').onclick = e => {
    const mv = e.target.closest('[data-gm]');
    if (mv) {
      const [dir, id] = mv.dataset.gm.split('|');
      const visible = filteredGallery();
      const visPos = visible.findIndex(g => String(g.id) === String(id));
      const targetVisPos = dir === 'up' ? visPos - 1 : visPos + 1;
      if (visPos >= 0 && targetVisPos >= 0 && targetVisPos < visible.length) {
        const idx = S.gallery.findIndex(g => String(g.id) === String(visible[visPos].id));
        const swap = S.gallery.findIndex(g => String(g.id) === String(visible[targetVisPos].id));
        if (idx >= 0 && swap >= 0) {
          [S.gallery[idx], S.gallery[swap]] = [S.gallery[swap], S.gallery[idx]];
          galDelConfirm = null;
          saveState();
          drawAdminGallery();
          drawMedia();
        }
      }
      return;
    }
    const ed = e.target.closest('[data-ge]');
    if (ed) {
      const item = S.gallery.find(g => String(g.id) === String(ed.dataset.ge));
      if (!item) return;
      $('#galEditId').value = item.id;
      $('#galTitle').value = item.title;
      $('#galCat').value = item.cat;
      $('#galStatus').value = item.status;
      const presetOpt = [...$('#galPreset').options].some(o => o.value === item.src);
      if (presetOpt) {
        $('#galPreset').value = item.src;
        galCustomData = '';
      } else {
        $('#galPreset').value = 'custom';
        galCustomData = item.src;
      }
      $('#galImgPreview').src = item.src;
      $('#galFormTitle').textContent = 'Edit gallery photo';
      $('#galSubmit').textContent = 'Update photo';
      $('#galCancel').style.display = '';
      if ($('#galMsg')) $('#galMsg').textContent = '';
      drawAdminGallery();
      $('#galForm').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      $('#galTitle').focus();
      return;
    }
    const tg = e.target.closest('[data-gt]');
    if (tg) {
      const item = S.gallery.find(g => String(g.id) === String(tg.dataset.gt));
      if (item) {
        item.status = item.status === 'active' ? 'archived' : 'active';
        galDelConfirm = null;
        saveState();
        drawAdminGallery();
        drawMedia();
        toast(item.status === 'active' ? 'Photo activated' : 'Photo archived');
      }
      return;
    }
    const dl = e.target.closest('[data-gd]');
    if (dl) {
      const id = dl.dataset.gd;
      if (String(galDelConfirm) !== String(id)) {
        galDelConfirm = id;
        drawAdminGallery();
        return;
      }
      galDelConfirm = null;
      S.gallery = S.gallery.filter(g => String(g.id) !== String(id));
      saveState();
      drawAdminGallery();
      drawMedia();
      toast('Photo deleted');
    }
  };
}

/* nav burger */
if ($('#burger')) {
  $('#burger').onclick = () => {
    const o = $('#links').classList.toggle('open');
    $('#burger').setAttribute('aria-expanded', o);
  };
}
if ($('#links')) {
  $('#links').addEventListener('click', e => {
    if (e.target.closest('a')) {
      $('#links').classList.remove('open');
      if ($('#burger')) $('#burger').setAttribute('aria-expanded', 'false');
    }
  });
}

const CFG = {
  mapsUrl: 'https://maps.app.goo.gl/StFxPZ4Qxjk6vAEn6',
  placeId: 'GANTI_PLACE_ID',
  reviewsEndpoint: null,
};

/* i18n: English is the source language; the ID dictionary is built from it */
const ID = {
  "Write the meaning of “Nubek”, the origin of the shop and why you opened it. You can edit this from the admin panel.": "Tulis di sini arti kata “Nubek”, asal-usul kedai, dan alasan kamu membukanya. Bagian ini siap diisi dari panel admin.",
  "Cozy corners, a shared table, a quiet area and an air-conditioned room. Click a photo to choose a spot.": "Tersedia sudut santai, meja komunal, area tenang, dan ruang ber-AC. Klik foto untuk memilih tempat.",
  "Cozy corners, a shared table, a quiet area and an air-conditioned room. Photos are samples. Click a photo to choose a spot.": "Ada sudut santai, meja komunal, area tenang, dan ruang ber-AC. Foto masih contoh. Klik foto untuk memilih tempat.",
  "Prices in thousands of rupiah. Sold Out and Best Seller labels are managed by the shop.": "Harga dalam ribuan rupiah. Status Sold Out dan Best Seller diatur kedai secara langsung.",
  "Pick your favorite corner, date and time. Capacity is checked hourly, so your table is safe.": "Pilih sudut favoritmu, tanggal, dan jam. Kapasitas dicek per jam, jadi mejamu aman.",
  "Sign in to secure your reservation. Your date and time are kept.": "Masuk dulu untuk mengamankan reservasimu. Pilihan tanggal dan jam tetap tersimpan.",
  "Enclosed air-conditioned room, cool and quiet. Great for work or small meetings.": "Ruang tertutup ber-AC, adem dan tenang. Cocok untuk kerja atau meeting kecil.",
  "Gg. Sari Bunga No.7, a little way into the alley. Look for the bold black logo on the door.": "Gg. Sari Bunga No.7, masuk gang sedikit, ikuti logo hitam tebal di pintu.",
  "The Photo button marks items that have a photo (final version: image upload).": "Tombol Foto menandai item yang punya foto (versi final: upload gambar).",
  "Reservation sent. Status: Pending, awaiting confirmation from the shop.": "Reservasi terkirim. Status: Pending, menunggu konfirmasi kedai.",
  "Good coffee and food in a cozy corner of the alley.": "Kopi dan makan enak di sudut gang yang bikin betah.",
  "Demo UI. The final version connects to the database.": "Demo tampilan. Di versi final terhubung database.",
  "Closed on this date. Pick another date.": "Tanggal ini libur khusus. Pilih tanggal lain.",
  "Cushions and warm lights, great for chatting.": "Bantal dan lampu hangat, enak buat ngobrol.",
  "Long table with power outlets, good for working.": "Meja panjang dan colokan, cocok buat kerja.",
  "Perfectly sweet, easy to stay long in the cozy corner.": "Manis pas, duduk di sudut santai lama-lama.",
  "Ask about parking & alley access on WhatsApp": "Tanya parkir & akses gang via WhatsApp",
  "Great coffee, a cool spot to work.": "Kopinya mantap, tempatnya adem buat kerja.",
  "That slot just filled up. Pick another time.": "Slot itu baru saja penuh. Pilih jam lain.",
  "We are closed on Mondays. Pick Tuesday–Sunday.": "Senin kami tutup. Pilih Selasa–Minggu.",
  "Admin area. Sign in as admin.": "Area admin. Masuk dengan akun admin.",
  "E.g. birthday, need a power outlet": "Misal: ulang tahun, butuh colokan",
  "Closed now · open Tuesday–Sunday": "Sedang tutup · buka Selasa–Minggu",
  "Big table for small groups.": "Meja besar untuk rombongan kecil.",
  "The Nubek sauce makes you want more rice.": "Saus Nubek-nya bikin nambah nasi.",
  "Nubek story (shown on the home page)": "Cerita Nubek (tampil di beranda)",
  "Sign in to write a review.": "Masuk dulu untuk menulis review.",
  "Sign in to see your reservations.": "Masuk untuk melihat reservasimu.",
  "See spaces & book": "Lihat tempat & reservasi",
  "Write a review on Google Maps": "Tulis review di Google Maps",
  "Pick a date and time first.": "Pilih tanggal dan jam dulu.",
  "Operating info saved": "Info operasional disimpan",
  "Review sent, thank you!": "Review terkirim, makasih!",
  "Capacity ${s.cap} guests": "Kapasitas ${s.cap} orang",
  "Open now, until": "Buka sekarang, sampai",
  "honest black coffee": "kopi hitam yang jujur",
  "signature, a must-try": "signature, wajib coba",
  "A place for your story.": "Ruang untuk ceritamu.",
  "No reservations yet.": "Belum ada reservasi.",
  "Reservations & info": "Reservasi & info",
  "Special closure date": "Tanggal libur khusus",
  "Checking opening hours…": "Memeriksa jam buka…",
  "Pick a date first.": "Pilih tanggal dulu.",
  "Awaiting confirmation": "Menunggu konfirmasi",
  "Notes (optional)": "Catatan (opsional)",
  "Reserve now": "Reservasi sekarang",
  "Reservations today": "Reservasi hari ini",
  "Reservation sent": "Reservasi terkirim",
  "rice bowl favorite": "favorit rice bowl",
  "Corners of Nubek": "Sudut-sudut Nubek",
  "What is<br>Nubek?": "Apa itu<br>Nubek?",
  "Menu availability": "Ketersediaan menu",
  "Reserve a spot": "Reservasi tempat",
  "Location & hours": "Lokasi & jam",
  "Operating info": "Info operasional",
  "Incoming reservations": "Reservasi masuk",
  "Special closure:": "Libur khusus:",
  "My reservations": "Reservasi saya",
  "Signed in as": "Masuk sebagai",
  "WhatsApp number": "Nomor WhatsApp",
  "Tuesday–Sunday": "Selasa–Minggu",
  "Sold-out items": "Menu sold out",
  "See the space": "Lihat tempat",
  "Guests": "Jumlah orang",
  "Nubek reviews": "Review Nubek",
  "Favorite menu": "Menu favorit",
  "Send review": "Kirim review",
  "Write a review": "Tulis review",
  "Book a spot": "Pesan tempat",
  "Cozy Corner": "Sudut Santai",
  "Shared Table": "Meja Komunal",
  "Our space": "Tempat kami",
  "What people say": "Kata mereka",
  "Admin panel": "Panel admin",
  "Guest arrived": "Tamu datang",
  "Quiet Area": "Area Tenang",
  "See the menu": "Lihat menu",
  "Arrival time": "Jam datang",
  "Work desk": "Meja kerja",
  "Morning coffee": "Kopi pagi",
  "Your story": "Ceritamu",
  "Cancel": "Batalkan",
  "AC Room": "Ruang AC",
  "Stars": "Bintang",
  "Approve": "Setujui",
  "Sign out": "Keluar",
  "Save": "Simpan",
  "Reject": "Tolak",
  "Full": "Penuh",
  "Home": "Beranda",
  "About": "Tentang",
  "Places": "Tempat",
  "Story": "Cerita",
  "Reviews": "Ulasan",
  "Gallery": "Galeri",
  "Location": "Lokasi",
  "Book": "Reservasi",
  "Sign in": "Masuk",
  "Create account": "Buat akun",
  "Welcome back": "Selamat datang kembali",
  "Register": "Daftar",
  "Sign in to book a spot and write reviews.": "Masuk untuk memesan tempat dan menulis review.",
  "Name": "Nama",
  "Your name": "Nama kamu",
  "I am a": "Saya adalah",
  "User": "Pengguna",
  "Password": "Kata sandi",
  "Show": "Tampilkan",
  "Hide": "Sembunyikan",
  "or": "atau",
  "Continue with Google": "Lanjut dengan Google",
  "← Back to website": "← Kembali ke website",
  "Directions": "Rute",
  "Open in Maps": "Buka di Maps",
  "Please sign in to complete your reservation.": "Silakan masuk untuk menyelesaikan reservasi.",
  "Google sign-in will be added with Laravel Socialite.": "Login Google akan ditambahkan lewat Laravel Socialite.",
  "Your table is waiting.": "Mejamu sudah menunggu.",
  "Book a spot, keep your reservations and leave reviews.": "Pesan tempat, simpan reservasi, dan tulis review.",
  "What is": "Apa itu",
  "Date": "Tanggal",
  "Closed": "Tutup",
  "Photo": "Foto",
  "Guest": "Tamu",
  "(sample data until the Laravel API is connected)": "(data contoh sampai API Laravel terhubung)",
  "Hidden spot but worth it. Great coffee.": "Tempat tersembunyi tapi worth it. Kopi enak.",
  "The AC room is comfy, wifi is fast.": "Ruang AC-nya nyaman, wifi lancar.",
  "Parking is a bit tight, taste is great.": "Parkir agak sempit, rasanya mantap.",
  "2 weeks ago": "2 minggu lalu",
  "a month ago": "sebulan lalu",
  "2 months ago": "2 bulan lalu",
  "Sunday": "Minggu",
  "Monday": "Senin",
  "Tuesday": "Selasa",
  "Wednesday": "Rabu",
  "Thursday": "Kamis",
  "Friday": "Jumat",
  "Saturday": "Sabtu",
  "Decrease": "Kurangi",
  "Increase": "Tambah",
  "Open menu": "Buka menu",
  "you@email.com": "kamu@email.com",
  "Overview & menu": "Ringkasan & menu",
  "Settings": "Pengaturan",
  "Gallery": "Galeri",
  "Admin settings": "Pengaturan admin",
  "Admin reviews": "Ulasan admin",
  "Admin gallery": "Galeri admin",
  "Store & contact info": "Info kedai & kontak",
  "WhatsApp number": "Nomor WhatsApp",
  "Opening hour": "Jam buka",
  "Closing hour": "Jam tutup",
  "Live seat status": "Status kursi saat ini",
  "Plenty of seats": "Lega",
  "Moderately busy": "Cukup ramai",
  "Nubek story": "Cerita Nubek",
  "Save settings": "Simpan pengaturan",
  "Settings saved": "Pengaturan disimpan",
  "Special closure dates": "Tanggal libur khusus",
  "Add closed date": "Tambah tanggal libur",
  "Reset demo data": "Reset data demo",
  "Confirm reset": "Konfirmasi reset",
  "Demo data restored": "Data demo dikembalikan",
  "Published": "Ditampilkan",
  "Hidden": "Disembunyikan",
  "Publish": "Tampilkan",
  "Hide": "Sembunyikan",
  "Delete": "Hapus",
  "Confirm delete": "Konfirmasi hapus",
  "Average rating": "Rata-rata rating",
  "Search customer, menu, or review...": "Cari pelanggan, menu, atau ulasan...",
  "Add gallery photo": "Tambah foto galeri",
  "Edit gallery photo": "Edit foto galeri",
  "Caption": "Judul foto",
  "Category": "Kategori",
  "Status": "Status",
  "Active": "Aktif",
  "Archived": "Diarsipkan",
  "Choose shop photo": "Pilih foto kedai",
  "Or upload image": "Atau unggah gambar",
  "Add photo": "Tambah foto",
  "Update photo": "Perbarui foto",
  "Cancel edit": "Batal edit",
  "Active slides": "Slide aktif",
  "Total photos": "Total foto",
  "Minimum 6 characters": "Minimal 6 karakter",
  "Confirm password": "Konfirmasi kata sandi",
  "Forgot password?": "Lupa kata sandi?",
  "Quick demo fill": "Isi cepat akun demo",
  "Opening hours": "Jam operasional",
  "Closed dates": "Tanggal libur",
  "Live store preview": "Pratinjau info kedai",
  "Status now": "Status sekarang",
  "Open now": "Buka sekarang",
  "Closed now": "Sedang tutup",
  "Hours": "Jam buka",
  "Seat availability": "Ketersediaan kursi",
  "Custom story active": "Cerita kustom aktif",
  "Default story active": "Cerita default aktif",
  "Leave blank to use the default story, or write a custom story...": "Kosongkan untuk memakai cerita default, atau tulis cerita kustom...",
  "Blocked dates cannot be selected on the reservation calendar.": "Tanggal yang diblokir tidak bisa dipilih di kalender reservasi.",
  "No special closure dates set.": "Belum ada tanggal libur khusus.",
  "Click again within 4s to confirm.": "Klik lagi dalam 4 detik untuk konfirmasi.",
  "Restore default menu flags, reservations, reviews, gallery slides, and store info stored in this browser.": "Kembalikan status menu, reservasi, ulasan, galeri, dan info kedai ke bawaan awal di browser ini.",
  "Pick a closure date first": "Pilih tanggal libur dulu",
  "Pick today or a future date": "Pilih hari ini atau tanggal mendatang",
  "Date is already in closure list": "Tanggal sudah ada di daftar libur",
  "Closure date added": "Tanggal libur ditambahkan",
  "Closure date removed": "Tanggal libur dihapus",
  "Enter a valid WhatsApp number.": "Masukkan nomor WhatsApp yang valid.",
  "Closing hour must be later than opening hour.": "Jam tutup harus lebih malam dari jam buka.",
  "All stars": "Semua bintang",
  "5 stars": "5 bintang",
  "4 stars": "4 bintang",
  "3 stars or lower": "3 bintang atau kurang",
  "Newest": "Terbaru",
  "Highest rating": "Rating tertinggi",
  "Lowest rating": "Rating terendah",
  "Reply": "Balas",
  "Edit reply": "Edit balasan",
  "Save reply": "Simpan balasan",
  "Write a short shop reply...": "Tulis balasan singkat dari kedai...",
  "Reply saved": "Balasan disimpan",
  "Reply cleared": "Balasan dihapus",
  "Review hidden": "Ulasan disembunyikan",
  "Review published": "Ulasan ditampilkan",
  "Review deleted": "Ulasan dihapus",
  "No reviews match your filter.": "Tidak ada ulasan yang cocok dengan filter.",
  "Uploaded photos are resized locally so they fit browser storage.": "Foto yang diunggah diperkecil otomatis agar muat di penyimpanan browser.",
  "No photos in this filter.": "Belum ada foto di filter ini.",
  "Up": "Naik",
  "Down": "Turun",
  "Edit": "Edit",
  "Archive": "Arsipkan",
  "Confirm": "Konfirmasi",
  "Photo added": "Foto ditambahkan",
  "Photo updated": "Foto diperbarui",
  "Photo activated": "Foto diaktifkan",
  "Photo archived": "Foto diarsipkan",
  "Photo deleted": "Foto dihapus",
  "Could not load image file": "Gagal memuat file gambar",
  "Enter a caption first.": "Isi judul foto terlebih dahulu.",
  "Pick a shop photo or upload an image.": "Pilih foto kedai atau unggah gambar.",
  "Passwords match": "Kata sandi cocok",
  "Passwords do not match": "Kata sandi belum cocok",
  "Password ready": "Kata sandi memenuhi syarat",
  "Please enter your name.": "Silakan masukkan nama kamu.",
  "Please enter a valid email address.": "Silakan masukkan alamat email yang valid.",
  "Password must be at least 6 characters.": "Kata sandi minimal 6 karakter.",
  "Password confirmation does not match.": "Konfirmasi kata sandi tidak cocok.",
  "Enter your email above to receive a reset link.": "Masukkan email di atas untuk menerima tautan reset.",
  "Demo Admin filled. Click Sign in.": "Akun Demo Admin terisi. Klik Masuk.",
  "Demo User filled. Click Sign in.": "Akun Demo User terisi. Klik Masuk.",
  "Fast Wi-Fi": "Wi-Fi Kencang",
  "AC & Cozy Room": "Ruang AC & Nyaman",
  "Instant Booking": "Reservasi Cepat",
  "View public site": "Lihat beranda publik",
  "View on site": "Lihat di beranda",
  "Close menu": "Tutup menu",
  "Manage WhatsApp contact, Instagram, operating hours, live seat status, and store story.": "Atur kontak WhatsApp, Instagram, jam operasional, status kursi, dan cerita kedai.",
  "Updates sync directly with the public home page & booking hours.": "Perubahan langsung tersinkron ke beranda publik & jam reservasi.",
  "Moderate customer reviews, filter by rating, and publish short replies from Nubek.": "Moderasi ulasan pelanggan, filter per bintang, dan balas ulasan dari kedai.",
  "Curate photos, reorder active slides, and keep Corners of Nubek updated.": "Kelola foto, atur urutan slide aktif, dan perbarui galeri Corners of Nubek.",
  "Preview menu": "Pratinjau menu",
  "Preview location": "Pratinjau lokasi",
  "Preview reviews": "Pratinjau ulasan",
  "Preview gallery": "Pratinjau galeri",
  "Reservation history": "Riwayat reservasi",
  "All": "Semua",
  "Share your experience at Nubek Coffee...": "Bagikan pengalamanmu di Nubek Coffee...",
  "your cozy corner in sanur kaja": "sudut nyamanmu di sanur kaja",
  "Explore": "Jelajahi",
  "Follow Us": "Ikuti Kami",
  "Active bookings": "Reservasi aktif",
  "Completed visits": "Kunjungan selesai",
  "Total bookings": "Total reservasi",
  "Completed": "Selesai",
  "Cancelled": "Dibatalkan",
  "Account details": "Detail akun",
  "Display name": "Nama tampilan",
  "Update name": "Perbarui nama",
  "Name updated": "Nama diperbarui",
  "Quick links": "Tautan cepat",
  "Browse spaces": "Lihat ruangan",
  "Contact WhatsApp": "Hubungi WhatsApp",
  "Confirm cancel": "Konfirmasi batal",
  "Book again": "Pesan lagi",
  "No reservations match this filter.": "Tidak ada reservasi yang cocok dengan filter.",
  "Reservation cancelled": "Reservasi dibatalkan",
  "Menu item": "Menu pilihan",
  "Your review": "Ulasan kamu",
  "Write a review": "Tulis ulasan",
  "Send review": "Kirim ulasan",
  "Please write your review.": "Silakan tulis ulasan kamu.",
  "Review submitted for moderation": "Ulasan terkirim untuk ditinjau admin",
  "Toggle theme": "Ganti tema",
};

const RX = [
  ["^left (\\d+)$", "sisa $1"],
  ["^Capacity (\\d+) guests$", "Kapasitas $1 orang"],
  ["^Signed in as (.*)$", "Masuk sebagai $1"],
  ["^Hi, (.*)$", "Halo, $1"],
  ["^Open now, until (.*)$", "Buka sekarang, sampai $1"],
  ["^Special closure: (.*)$", "Libur khusus: $1"],
  ["^(.*) · (\\d+) guests$", "$1 · $2 orang"],
  ["^from (\\d+) Google reviews$", "dari $1 ulasan Google"],
  ["^Account: (.*)$", "Akun: $1"],
].map(([r, x]) => [new RegExp(r), x]);

function trn(s) {
  const t = s.trim();
  if (!t) return s;
  let o = ID[t];
  if (o === undefined) {
    for (const [r, x] of RX) {
      if (r.test(t)) {
        o = t.replace(r, x);
        break;
      }
    }
  }
  return o === undefined ? s : s.replace(t, () => o);
}

const MO = { childList: true, subtree: true, characterData: true };
const mo = new MutationObserver(() => applyLang());
function applyLang() {
  mo.disconnect();
  const id = lang == 'id';
  const w = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
  let n;
  while ((n = w.nextNode())) {
    if (/^(SCRIPT|STYLE)$/.test(n.parentNode.nodeName)) continue;
    if (n.__o !== undefined && n.nodeValue === n.__t) n.nodeValue = n.__o;
    if (id) {
      const o = n.nodeValue;
      const x = trn(o);
      if (x !== o) {
        n.__o = o;
        n.__t = x;
        n.nodeValue = x;
      }
    }
  }
  $$('[placeholder],[aria-label]').forEach(e => ['placeholder', 'aria-label'].forEach(a => {
    if (!e.hasAttribute(a)) return;
    const k = 'o_' + a;
    if (e[k] !== undefined && e.getAttribute(a) === e[k + 't']) e.setAttribute(a, e[k]);
    if (id) {
      const o = e.getAttribute(a);
      const x = trn(o);
      if (x !== o) {
        e[k] = o;
        e[k + 't'] = x;
        e.setAttribute(a, x);
      }
    }
  }));
  if (id) mo.observe(document.body, MO);
}
if ($('#lang')) {
  $('#lang').textContent = lang.toUpperCase();
  document.documentElement.lang = lang;
  $('#lang').onclick = () => {
    lang = lang == 'en' ? 'id' : 'en';
    $('#lang').textContent = lang.toUpperCase();
    document.documentElement.lang = lang;
    try { localStorage.setItem('nubek_lang_v1', lang); } catch (e) {}
    saveState();
    drawSpots();
    applyLang();
  };
}

/* Google reviews */
async function loadG() {
  if (!$('#grat') || !$('#gcnt') || !$('#grevs')) return;
  let d = null;
  if (CFG.reviewsEndpoint) {
    try {
      d = await (await fetch(CFG.reviewsEndpoint)).json();
    } catch (e) {}
  }
  d = d || {
    rating: 4.8,
    count: 120,
    reviews: [
      { author: 'Andi P.', when: '2 weeks ago', text: 'Hidden spot but worth it. Great coffee.', stars: 5 },
      { author: 'Lia', when: 'a month ago', text: 'The AC room is comfy, wifi is fast.', stars: 5 },
      { author: 'Budi', when: '2 months ago', text: 'Parking is a bit tight, taste is great.', stars: 4 },
    ],
  };
  $('#grat').textContent = d.rating + ' ★';
  $('#gcnt').textContent = 'from ' + d.count + ' Google reviews';
  $('#grevs').innerHTML = d.reviews.map(r =>
    `<div class="rev"><span class="star">${'★'.repeat(r.stars)}${'☆'.repeat(5 - r.stars)}</span><q>${esc(r.text)}</q><small>${esc(r.author)} · <span>${esc(r.when)}</span> · Google</small></div>`
  ).join('');
}

function spyInit() {
  if (document.body.dataset.view === 'home') {
    const spy = new IntersectionObserver(es => es.forEach(x => {
      if (x.isIntersecting) {
        $$('.links a').forEach(a => {
          const href = a.getAttribute('href') || '';
          const hash = href.includes('#') ? '#' + href.split('#')[1] : '';
          a.classList.toggle('act', hash === '#' + x.target.id);
        });
      }
    }), { rootMargin: '-45% 0px -50% 0px' });
    ['beranda', 'menu', 'cerita', 'review', 'lokasi'].forEach(i => {
      const el = document.getElementById(i);
      if (el) spy.observe(el);
    });
  }
  if ($('#collage')) {
    const slides = S.gallery.filter(g => g.status === 'active').slice(0, 3);
    $('#collage').innerHTML = slides.length === 3
      ? slides.map(g => `<div class="ph"><img src="${esc(g.src)}" alt="${esc(g.title)}"></div>`).join('')
      : [1, 4, 2].map(i => `<div class="ph">${img(i, i == 4 ? 'cup' : 'room')}</div>`).join('');
  }
}

/* auth */
let reg = false;
function authUI() {
  if (!$('#auForm')) return;
  const pending = readJSON(sessionStorage, PENDING_KEY, null);
  const redir = readJSON(sessionStorage, AUTH_REDIRECT_KEY, null);
  const note = (pending && pending.noteMsg) || (redir && redir.noteMsg) || '';
  const needsAdmin = Boolean(redir && redir.ret && redir.ret.includes('/admin'));
  $('#auForm').classList.toggle('is-reg', reg);
  $('#auTitle').textContent = reg ? 'Create account' : 'Welcome back';
  $('#auBtn').textContent = reg ? 'Create account' : 'Sign in';
  $('#auNameL').style.display = reg ? 'grid' : 'none';
  if ($('#auPass2L')) $('#auPass2L').style.display = reg ? 'grid' : 'none';
  $('#auRoleL').style.display = reg ? 'none' : 'grid';
  if ($('#auForgot')) $('#auForgot').style.display = reg ? 'none' : 'inline-block';
  if ($('#auDemoAdmin')) $('#auDemoAdmin').classList.toggle('demo-highlight', !reg && needsAdmin);
  if ($('#auPass')) {
    $('#auPass').setAttribute('autocomplete', reg ? 'new-password' : 'current-password');
    $('#auPass').type = 'password';
  }
  if ($('#auPass2')) $('#auPass2').type = 'password';
  if ($('#auEye')) {
    $('#auEye').textContent = 'Show';
    $('#auEye').setAttribute('aria-pressed', 'false');
  }
  if ($('#auEye2')) {
    $('#auEye2').textContent = 'Show';
    $('#auEye2').setAttribute('aria-pressed', 'false');
  }
  if ($('#auPassHint')) $('#auPassHint').textContent = 'Minimum 6 characters';
  if ($('#auPass2Hint')) $('#auPass2Hint').textContent = '';
  if (reg && $('#auMail') && ($('#auMail').value === 'user@nubek.id' || $('#auMail').value === 'admin@nubek.id')) {
    $('#auMail').value = '';
    if ($('#auPass')) $('#auPass').value = '';
    if ($('#auPass2')) $('#auPass2').value = '';
  }
  $('#auTabIn').classList.toggle('on', !reg);
  $('#auTabUp').classList.toggle('on', reg);
  $('#auNote').textContent = note || 'Sign in to book a spot and write reviews.';
  $('#auMsg').className = 'msg';
  $('#auMsg').textContent = '';
}
if ($('#auTabIn')) $('#auTabIn').onclick = () => { reg = false; authUI(); };
if ($('#auTabUp')) $('#auTabUp').onclick = () => { reg = true; authUI(); };
function updateAuthLiveHints() {
  const pass = $('#auPass') ? $('#auPass').value : '';
  const hint = $('#auPassHint');
  if (hint) {
    hint.textContent = !pass ? 'Minimum 6 characters' : (pass.length >= 6 ? 'Password ready' : 'Password must be at least 6 characters.');
  }
  const pass2 = $('#auPass2') ? $('#auPass2').value : '';
  const hint2 = $('#auPass2Hint');
  if (hint2) {
    hint2.textContent = !reg || !pass2 ? '' : (pass2 === pass ? 'Passwords match' : 'Passwords do not match');
  }
}
if ($('#auPass')) $('#auPass').oninput = updateAuthLiveHints;
if ($('#auPass2')) $('#auPass2').oninput = updateAuthLiveHints;
function toggleEye(inputEl, btnEl) {
  if (!inputEl || !btnEl) return;
  const show = inputEl.type === 'password';
  inputEl.type = show ? 'text' : 'password';
  btnEl.textContent = show ? 'Hide' : 'Show';
  btnEl.setAttribute('aria-pressed', String(show));
}
if ($('#auEye')) $('#auEye').onclick = () => toggleEye($('#auPass'), $('#auEye'));
if ($('#auEye2')) $('#auEye2').onclick = () => toggleEye($('#auPass2'), $('#auEye2'));
if ($('#auForgot')) {
  $('#auForgot').onclick = () => {
    const mail = $('#auMail').value.trim();
    const m = $('#auMsg');
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(mail)) {
      m.className = 'msg';
      m.textContent = 'Enter your email above to receive a reset link.';
      $('#auMail').focus();
      return;
    }
    m.className = 'msg ok';
    m.textContent = 'Demo mode: password reset instructions prepared for ' + mail + '.';
  };
}
function fillDemoAuth(role) {
  reg = false;
  authUI();
  $('#auRole').value = role;
  $('#auMail').value = role === 'admin' ? 'admin@nubek.id' : 'user@nubek.id';
  $('#auPass').value = 'nubek123';
  const m = $('#auMsg');
  m.className = 'msg ok';
  m.textContent = role === 'admin' ? 'Demo Admin filled. Click Sign in.' : 'Demo User filled. Click Sign in.';
}
if ($('#auDemoUser')) $('#auDemoUser').onclick = () => fillDemoAuth('user');
if ($('#auDemoAdmin')) $('#auDemoAdmin').onclick = () => fillDemoAuth('admin');
if ($('#stitchAside')) {
  const closeDrawer = () => {
    $('#stitchAside').classList.remove('open');
    if ($('#stitchBackdrop')) $('#stitchBackdrop').classList.remove('open');
  };
  if ($('#stitchOpenNav')) {
    $('#stitchOpenNav').onclick = () => {
      $('#stitchAside').classList.add('open');
      if ($('#stitchBackdrop')) $('#stitchBackdrop').classList.add('open');
    };
  }
  if ($('#stitchCloseNav')) $('#stitchCloseNav').onclick = closeDrawer;
  if ($('#stitchBackdrop')) $('#stitchBackdrop').onclick = closeDrawer;
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeDrawer();
  });
}
if ($('#auG')) {
  $('#auG').onclick = () => toast('Google sign-in will be added with Laravel Socialite.');
}
if ($('#auForm')) {
  $('#auForm').onsubmit = e => {
    e.preventDefault();
    const mail = $('#auMail').value.trim().toLowerCase();
    const pass = $('#auPass').value;
    const msg = $('#auMsg');
    if (reg && !$('#auName').value.trim()) {
      msg.className = 'msg';
      msg.textContent = 'Please enter your name.';
      return;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(mail)) {
      msg.className = 'msg';
      msg.textContent = 'Please enter a valid email address.';
      return;
    }
    if (pass.length < 6) {
      msg.className = 'msg';
      msg.textContent = 'Password must be at least 6 characters.';
      return;
    }
    if (reg && $('#auPass2') && $('#auPass2').value !== pass) {
      msg.className = 'msg';
      msg.textContent = 'Password confirmation does not match.';
      return;
    }
    const ad = !reg && $('#auRole').value == 'admin';
    S.user = {
      name: ad ? 'Admin' : (reg && $('#auName').value.trim()) || mail.split('@')[0],
      mail,
      role: ad ? 'admin' : 'user',
    };
    syncUnifiedSession(S.user);
    saveState();
    sync();
    const pending = readJSON(sessionStorage, PENDING_KEY, null);
    const redir = readJSON(sessionStorage, AUTH_REDIRECT_KEY, null);
    if (ad) {
      writeJSON(sessionStorage, PENDING_KEY, null);
      writeJSON(sessionStorage, AUTH_REDIRECT_KEY, null);
      location.href = (redir && redir.ret && redir.ret.includes('/admin')) ? redir.ret : (R.adminDashboard || R.admin);
      return;
    }
    if (pending) {
      writeJSON(sessionStorage, PENDING_KEY, null);
      writeJSON(sessionStorage, AUTH_REDIRECT_KEY, null);
      if (pending.type === 'reservation') {
        if (left(pending.spot, pending.date, pending.h) >= pending.g) {
          const newPendingRes = {
            id: Date.now(),
            u: S.user.mail,
            name: S.user.name,
            spot: pending.spot,
            date: pending.date,
            h: pending.h,
            g: pending.g,
            st: 'Pending',
            note: pending.note || '',
          };
          S.res.push(newPendingRes);
          pushUnifiedReservation(newPendingRes);
          saveState();
          writeJSON(sessionStorage, FLASH_KEY, {
            toast: 'Reservation sent',
            rmsg: 'Reservation sent. Status: Pending, awaiting confirmation from the shop.',
            spot: pending.spot,
            date: pending.date,
            g: pending.g,
          });
        } else {
          writeJSON(sessionStorage, FLASH_KEY, {
            rmsgErr: 'That slot just filled up. Pick another time.',
            spot: pending.spot,
            date: pending.date,
            g: pending.g,
          });
        }
        location.href = pending.ret;
        return;
      }
      if (pending.type === 'review') {
        S.revs.unshift({
          id: Date.now(),
          name: S.user.name,
          item: pending.item,
          text: pending.text,
          star: pending.star,
          status: 'published',
          date: today,
        });
        saveState();
        writeJSON(sessionStorage, FLASH_KEY, { toast: 'Review sent, thank you!' });
        location.href = pending.ret;
        return;
      }
    }
    if (redir) {
      writeJSON(sessionStorage, AUTH_REDIRECT_KEY, null);
      writeJSON(sessionStorage, FLASH_KEY, { toast: 'Hi, ' + S.user.name });
      location.href = redir.ret;
      return;
    }
    writeJSON(sessionStorage, FLASH_KEY, { toast: 'Hi, ' + S.user.name });
    location.href = R.account;
  };
}

/* google reviews toggle */
if ($('#rsrc')) {
  $('#rsrc').onclick = e => {
    const b = e.target.closest('button');
    if (!b) return;
    $$('#rsrc button').forEach(x => x.classList.toggle('on', x == b));
    const g = b.dataset.r == 'g';
    $('#ownbox').style.display = g ? 'none' : '';
    $('#gbox').style.display = g ? '' : 'none';
  };
}

/* media + scroll fx */
function drawMedia() {
  const cap = ['Cozy Corner', 'AC Room', 'Shared Table', 'Quiet Area', 'Morning coffee', 'Work desk'];
  if ($('#track')) {
    const activeSlides = S.gallery.filter(g => g.status === 'active');
    $('#track').innerHTML = activeSlides.length
      ? activeSlides.map(g => `<div class="ph"><img src="${esc(g.src)}" alt="${esc(g.title)}"><span>${esc(g.title)}</span></div>`).join('')
      : cap.map((c, i) => `<div class="ph"><img src="${ph(i + 1, i == 4 ? 'cup' : 'room')}" alt="${c}"><span>${c}</span></div>`).join('');
  }
  if ($('#mosaic')) {
    $('#mosaic').innerHTML = spots.map((s, i) => `<button type="button" class="ph" data-m="${i}"><img src="${esc(s.img)}" alt="${esc(s.n)}"><span class="cap">${esc(s.n)}${s.ac ? ' ❄ AC' : ''}</span></button>`).join('');
  }
}
if ($('#mosaic')) {
  $('#mosaic').onclick = e => {
    const b = e.target.closest('[data-m]');
    if (b) {
      S.spot = +b.dataset.m;
      S.slot = null;
      drawSpots();
      drawSlots();
      const target = document.getElementById('reservasi');
      if (target) target.scrollIntoView();
    }
  };
}

function fx() {
  if (document.body.dataset.view === 'home') {
    $$('h2,.items li,.story>*,.hero .wrap>*').forEach(e => e.classList.add('rv'));
    const io = new IntersectionObserver(es => es.forEach(x => {
      if (x.isIntersecting) {
        x.target.classList.add('in');
        io.unobserve(x.target);
      }
    }), { threshold: .12 });
    $$('.rv,.clip').forEach(e => io.observe(e));
  }
  const rm = matchMedia('(prefers-reduced-motion:reduce)').matches;
  let last = scrollY;
  let v = 0;
  function tick() {
    const y = scrollY;
    const H = document.documentElement.scrollHeight - innerHeight;
    if ($('#prog')) $('#prog').style.transform = `scaleX(${H > 0 ? y / H : 0})`;
    if (rm) return;
    const hs = $('.hs');
    const tr = $('#track');
    if (hs && tr && hs.offsetParent) {
      const r = hs.getBoundingClientRect();
      const p = Math.min(1, Math.max(0, -r.top / (r.height - innerHeight)));
      tr.style.transform = `translateX(${-p * Math.max(0, tr.scrollWidth - innerWidth + 40)}px)`;
    }
    $$('.stack div').forEach((d, i) => d.style.translate = `0 ${y * (.05 + i * .04)}px`);
    v += (Math.abs(y - last) - v) * .1;
    last = y;
    const mq = $('.marquee span');
    if (mq) mq.style.animationDuration = Math.max(8, 28 - v * .8) + 's';
    const hb = $('.hero .big');
    if (hb) hb.style.transform = `scale(${1 + Math.min(y, 500) / 1800})`;
  }
  addEventListener('scroll', () => requestAnimationFrame(tick), { passive: true });
  tick();
}

/* page guard & boot */
function guardRoute() {
  const v = document.body.dataset.view;
  if (v === 'admin' && !(S.user && S.user.role === 'admin')) {
    writeJSON(sessionStorage, AUTH_REDIRECT_KEY, {
      ret: location.pathname + location.search,
      noteMsg: 'Admin area. Sign in as admin.',
    });
    location.replace(R.login);
    return false;
  }
  if (v === 'akun' && !S.user) {
    writeJSON(sessionStorage, AUTH_REDIRECT_KEY, { ret: R.account, noteMsg: 'Sign in to see your reservations.' });
    location.replace(R.login);
    return false;
  }
  if (v === 'masuk' && S.user) {
    location.replace(S.user.role === 'admin' ? (R.adminDashboard || R.admin) : R.account);
    return false;
  }
  return true;
}

function handleFlash() {
  const flash = readJSON(sessionStorage, FLASH_KEY, null);
  if (!flash) return;
  writeJSON(sessionStorage, FLASH_KEY, null);
  if (typeof flash.spot === 'number') S.spot = flash.spot;
  if (typeof flash.g === 'number') {
    S.guests = flash.g;
    if ($('#gv')) $('#gv').textContent = S.guests;
  }
  if (flash.date && $('#rdate')) $('#rdate').value = flash.date;
  drawSpots();
  drawSlots();
  if (flash.rmsg && $('#rmsg')) {
    $('#rmsg').className = 'msg ok';
    $('#rmsg').textContent = flash.rmsg;
  }
  if (flash.rmsgErr && $('#rmsg')) {
    $('#rmsg').className = 'msg';
    $('#rmsg').textContent = flash.rmsgErr;
  }
  if (flash.toast) toast(flash.toast);
}

/* Uniform Light Theme */
(function initTheme() {
  document.documentElement.dataset.theme = 'light';
  try { localStorage.setItem(THEME_KEY, 'light'); } catch (e) {}
})();

if (guardRoute()) {
  drawMenu();
  drawStory();
  drawHours();
  drawSpots();
  drawSlots();
  drawRevs();
  drawAdmin();
  drawAdminSettings();
  drawAdminReviews();
  drawAdminGallery();
  drawMedia();
  loadG();
  spyInit();
  sync();
  authUI();
  handleFlash();
  if (lang === 'id') applyLang();
  fx();
  if (location.hash) {
    const target = document.getElementById(location.hash.slice(1));
    if (target) setTimeout(() => target.scrollIntoView(), 0);
  }
}
