(function (global) {
  'use strict';

  const STORAGE_KEY = 'nubek_coffee_state_v3';
  const SESSION_KEY = 'nubek_coffee_session_v1';

  const DEFAULT_STATE = {
    categories: [
      { id: 'espresso-based', name: 'Espresso Based' },
      { id: 'non-coffee', name: 'Non Coffee' },
      { id: 'signature', name: 'Signature' },
      { id: 'pastry', name: 'Pastry & Snack' },
      { id: 'main', name: 'Main Course' }
    ],
    menu: [
      // ESPRESSO BASED
      {
        id: 1,
        name: 'Espresso',
        category: 'Espresso Based',
        price: 20000,
        description: 'Single / double shot house-blend pilihan',
        image: '/admin-ui/images/about_pour_over.jpg',
        bestSeller: false,
        available: true
      },
      {
        id: 2,
        name: 'Americano',
        category: 'Espresso Based',
        price: 23000,
        description: 'Espresso segar dengan air mineral dingin / panas',
        image: '/admin-ui/images/about_pour_over.jpg',
        bestSeller: false,
        available: true
      },
      {
        id: 3,
        name: 'Piccolo',
        category: 'Espresso Based',
        price: 27000,
        description: 'Ristretto kuat berpadu susu micro-foam hangat',
        image: '/admin-ui/images/hero_cozy_cafe.jpg',
        bestSeller: false,
        available: true
      },
      {
        id: 4,
        name: 'Cappucino',
        category: 'Espresso Based',
        price: 27000,
        description: 'Espresso klasik dengan busa susu tebal nan lembut',
        image: '/admin-ui/images/hero_cozy_cafe.jpg',
        bestSeller: false,
        available: true
      },
      {
        id: 5,
        name: 'Latte',
        category: 'Espresso Based',
        price: 27000,
        description: 'Espresso seimbang dengan steamed fresh milk creamy',
        image: '/admin-ui/images/hero_cozy_cafe.jpg',
        bestSeller: true,
        available: true
      },
      {
        id: 6,
        name: 'Mocha',
        category: 'Espresso Based',
        price: 30000,
        description: 'Perpaduan espresso, cokelat pekat, dan susu segar',
        image: '/admin-ui/images/menu_kopi_susu.jpg',
        bestSeller: false,
        available: true
      },
      // NON COFFEE
      {
        id: 7,
        name: 'Chocolate',
        category: 'Non Coffee',
        price: 28000,
        description: 'Minuman cokelat kaya rasa, nikmat panas maupun dingin',
        image: '/admin-ui/images/menu_kopi_susu.jpg',
        bestSeller: false,
        available: true
      },
      {
        id: 8,
        name: 'Matcha',
        category: 'Non Coffee',
        price: 28000,
        description: 'Matcha seremonial lembut dengan susu segar',
        image: '/admin-ui/images/menu_matcha_latte.jpg',
        bestSeller: true,
        available: true
      },
      {
        id: 9,
        name: 'Tea',
        category: 'Non Coffee',
        price: 15000,
        description: 'Seduhan teh pilihan yang ringan dan menenangkan',
        image: '/admin-ui/images/about_pour_over.jpg',
        bestSeller: false,
        available: true
      },
      {
        id: 10,
        name: 'Lemon Tea',
        category: 'Non Coffee',
        price: 18000,
        description: 'Teh segar dengan perasan lemon asli yang menyegarkan',
        image: '/admin-ui/images/menu_matcha_latte.jpg',
        bestSeller: false,
        available: true
      },
      // SIGNATURE
      {
        id: 11,
        name: 'Black Magic Woman',
        category: 'Signature',
        price: 30000,
        description: 'Racikan signature espresso gelap beraroma khas Nubek',
        image: '/admin-ui/images/about_pour_over.jpg',
        bestSeller: true,
        available: true
      },
      {
        id: 12,
        name: 'Black Orange',
        category: 'Signature',
        price: 30000,
        description: 'Espresso dingin berpadu segarnya perasan jeruk manis',
        image: '/admin-ui/images/menu_kopi_susu.jpg',
        bestSeller: false,
        available: true
      },
      {
        id: 13,
        name: 'Tonic Espresso',
        category: 'Signature',
        price: 30000,
        description: 'Espresso double shot di atas tonic water dingin berkilau',
        image: '/admin-ui/images/about_pour_over.jpg',
        bestSeller: false,
        available: true
      },
      {
        id: 14,
        name: 'Americano Lemonade',
        category: 'Signature',
        price: 30000,
        description: 'Kopi hitam segar dengan sentuhan lemonade citrus',
        image: '/admin-ui/images/about_pour_over.jpg',
        bestSeller: false,
        available: true
      },
      {
        id: 15,
        name: 'Es Kopi Susu',
        category: 'Signature',
        price: 25000,
        description: 'Kopi susu andalan Nubek dengan gula aren seimbang',
        image: '/admin-ui/images/menu_kopi_susu.jpg',
        bestSeller: true,
        available: true
      },
      {
        id: 16,
        name: 'Berry Candy',
        category: 'Signature',
        price: 25000,
        description: 'Minuman signature berry manis-segar tanpa kopi',
        image: '/admin-ui/images/menu_matcha_latte.jpg',
        bestSeller: false,
        available: true
      },
      // PASTRY & SNACK + MAIN COURSE (Stitch items preserved)
      {
        id: 17,
        name: 'Butter Croissant',
        category: 'Pastry & Snack',
        price: 24000,
        description: 'Dipanggang hangat tiap pagi dengan butter Prancis',
        image: '/admin-ui/images/menu_butter_croissant.jpg',
        bestSeller: true,
        available: true
      },
      {
        id: 18,
        name: 'Almond Croissant',
        category: 'Pastry & Snack',
        price: 26000,
        description: 'Pastry cokelat & irisan almond panggang',
        image: '/admin-ui/images/menu_butter_croissant.jpg',
        bestSeller: false,
        available: false
      },
      {
        id: 19,
        name: 'Chicken Katsu Don',
        category: 'Main Course',
        price: 38000,
        description: 'Nasi hangat, ayam katsu renyah & saus wijen',
        image: '/admin-ui/images/menu_chicken_katsu_don.jpg',
        bestSeller: true,
        available: true
      }
    ],
    gallery: [
      {
        id: 1,
        title: 'Courtyard Semi-Outdoor',
        alt: 'Area duduk courtyard semi-outdoor di Nubek Coffee',
        image: '/admin-ui/images/gallery_courtyard_seating.jpg',
        status: 'Aktif'
      },
      {
        id: 2,
        title: 'Indoor WFC Corner',
        alt: 'Suasana indoor WFC-friendly dengan Wi-Fi dan colokan',
        image: '/admin-ui/images/hero_cozy_cafe.jpg',
        status: 'Aktif'
      },
      {
        id: 3,
        title: 'Manual Brew Bar',
        alt: 'Proses seduh manual pour-over di bar Nubek Coffee',
        image: '/admin-ui/images/about_pour_over.jpg',
        status: 'Aktif'
      },
      {
        id: 4,
        title: 'Es Kopi Susu',
        alt: 'Es Kopi Susu andalan Nubek Coffee',
        image: '/admin-ui/images/menu_kopi_susu.jpg',
        status: 'Aktif'
      },
      {
        id: 5,
        title: 'Matcha',
        alt: 'Matcha dingin di atas tatakan kayu Nubek Coffee',
        image: '/admin-ui/images/menu_matcha_latte.jpg',
        status: 'Aktif'
      },
      {
        id: 6,
        title: 'Butter Croissant Pagi',
        alt: 'Croissant hangat pendamping kopi pagi di Nubek Coffee',
        image: '/admin-ui/images/menu_butter_croissant.jpg',
        status: 'Arsip'
      }
    ],
    reviews: [
      {
        id: 1,
        name: 'Nadya Pratiwi',
        date: '18 Nov 2026',
        rating: '5.0',
        menu: 'Matcha',
        vibe: 'wfc friendly',
        quote: 'Tempatnya tenang banget di dalam gang, cocok buat WFC pagi-pagi sambil minum Matcha dan croissant hangat.',
        status: 'Tampil'
      },
      {
        id: 2,
        name: 'Raka Mahendra',
        date: '20 Nov 2026',
        rating: '5.0',
        menu: 'Es Kopi Susu',
        vibe: 'harga ramah',
        quote: 'Es Kopi Susu-nya balance, nggak kemanisan. Area courtyard sore hari adem banget buat ngobrol santai.',
        status: 'Tampil'
      },
      {
        id: 3,
        name: 'Sinta Dewi',
        date: '23 Nov 2026',
        rating: '5.0',
        menu: 'Chicken Katsu Don',
        vibe: 'tenang & cozy',
        quote: 'Hidden gem Sanur Kaja! Harga mahasiswa tapi rasanya niat banget. Colokan banyak dan Wi-Fi stabil buat meeting.',
        status: 'Tampil'
      },
      {
        id: 4,
        name: 'Bima Pratama',
        date: '25 Nov 2026',
        rating: '4.0',
        menu: 'Butter Croissant',
        vibe: 'wfc friendly',
        quote: 'Croissant-nya flaky dan masih hangat pas disajikan. Enak buat kerja siang karena musiknya pelan.',
        status: 'Menunggu'
      },
      {
        id: 5,
        name: 'Tara Kusuma',
        date: '26 Nov 2026',
        rating: '5.0',
        menu: 'Black Magic Woman',
        vibe: 'kopi & matcha juara',
        quote: 'Baristanya ramah banget, rekomenin Black Magic Woman pas siang terik. Bakal balik lagi minggu depan.',
        status: 'Menunggu'
      }
    ],
    reservations: [
      {
        id: 42,
        code: '#RSV-042',
        name: 'Nadya Pratiwi',
        phone: '0812-9000-1142',
        dateLabel: '27 Nov 2026',
        dateIso: '2026-11-27',
        time: '10:00 WITA',
        guests: 2,
        guestsLabel: '2 Orang',
        area: 'Indoor AC • WFC Ready',
        note: 'Meja dekat colokan jendela.',
        status: 'Dikonfirmasi',
        source: 'member'
      },
      {
        id: 41,
        code: '#RSV-041',
        name: 'Sinta Dewi',
        phone: '0812-3890-1122',
        dateLabel: 'Hari Ini',
        dateIso: '2026-11-27',
        time: '10:30 WITA',
        guests: 4,
        guestsLabel: '4 Orang',
        area: 'Courtyard',
        note: 'Meja teduh dekat taman',
        status: 'Dikonfirmasi',
        source: 'admin'
      },
      {
        id: 40,
        code: '#RSV-040',
        name: 'Bagus Putra',
        phone: '0857-9200-4410',
        dateLabel: 'Hari Ini',
        dateIso: '2026-11-27',
        time: '14:00 WITA',
        guests: 2,
        guestsLabel: '2 Orang',
        area: 'Indoor (WFC + Colokan)',
        note: 'Butuh colokan untuk WFC',
        status: 'Dikonfirmasi',
        source: 'admin'
      },
      {
        id: 39,
        code: '#RSV-039',
        name: 'Komunitas Buku Sanur',
        phone: '0819-3311-7788',
        dateLabel: 'Besok',
        dateIso: '2026-11-28',
        time: '16:00 WITA',
        guests: 6,
        guestsLabel: '6 Orang',
        area: 'Courtyard',
        note: 'Gabung 2 meja kayu',
        status: 'Menunggu',
        source: 'admin'
      },
      {
        id: 38,
        code: '#RSV-038',
        name: 'Nadya Pratiwi',
        phone: '0812-9000-1142',
        dateLabel: '22 Nov 2026',
        dateIso: '2026-11-22',
        time: '14:30 WITA',
        guests: 4,
        guestsLabel: '4 Orang',
        area: 'Semi-Outdoor Courtyard',
        note: '',
        status: 'Selesai',
        source: 'member'
      }
    ],
    settings: {
      waNumber: '6281234567890',
      igHandle: '@nubekcoffee',
      openHour: 8,
      closeHour: 22,
      weekdayHours: '08:00 – 22:00 WITA',
      weekendHours: '08:00 – 23:00 WITA',
      closedDates: ['2026-12-25'],
      holidayNote: 'Tutup setiap hari Senin. Selasa–Jumat buka 08:00–22:00 WITA, Sabtu–Minggu 08:00–23:00 WITA.',
      wfcStatus: 'Lega • Banyak Meja Kosong',
      story: 'Berawal dari rumah keluarga di sudut Gg. Sari Bunga No.7, Nubek Coffee hadir sebagai ruang singgah yang adem dan nggak bikin kantong jebol. Cocok buat kamu yang butuh fokus kerja remote atau sekadar rehat sore.'
    }
  };

  function clone(obj) {
    return JSON.parse(JSON.stringify(obj));
  }

  function getState() {
    try {
      const raw = global.localStorage.getItem(STORAGE_KEY);
      if (!raw) {
        const seed = clone(DEFAULT_STATE);
        saveState(seed);
        return seed;
      }
      const parsed = JSON.parse(raw);
      return {
        categories: Array.isArray(parsed.categories) ? parsed.categories : clone(DEFAULT_STATE.categories),
        menu: Array.isArray(parsed.menu) ? parsed.menu : clone(DEFAULT_STATE.menu),
        gallery: Array.isArray(parsed.gallery) ? parsed.gallery : clone(DEFAULT_STATE.gallery),
        reviews: Array.isArray(parsed.reviews) ? parsed.reviews : clone(DEFAULT_STATE.reviews),
        reservations: Array.isArray(parsed.reservations) ? parsed.reservations : clone(DEFAULT_STATE.reservations),
        settings: Object.assign(clone(DEFAULT_STATE.settings), parsed.settings || {})
      };
    } catch (e) {
      return clone(DEFAULT_STATE);
    }
  }

  function saveState(state) {
    try {
      global.localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
    } catch (e) {}
    return state;
  }

  function resetState() {
    const seed = clone(DEFAULT_STATE);
    saveState(seed);
    return seed;
  }

  function getSession() {
    try {
      const raw = global.localStorage.getItem(SESSION_KEY);
      if (!raw) return null;
      return JSON.parse(raw);
    } catch (e) {
      return null;
    }
  }

  function setSession(session) {
    try {
      global.localStorage.setItem(SESSION_KEY, JSON.stringify(session));
    } catch (e) {}
  }

  function clearSession() {
    try {
      global.localStorage.removeItem(SESSION_KEY);
    } catch (e) {}
  }

  function formatRupiah(num) {
    const n = Number(num) || 0;
    return 'Rp ' + n.toLocaleString('id-ID');
  }

  function formatShortK(num) {
    const n = Number(num) || 0;
    if (n >= 1000 && n % 1000 === 0) {
      return Math.round(n / 1000) + 'K';
    }
    return formatRupiah(n);
  }

  function escapeHtml(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function getInitials(name) {
    const parts = String(name || 'Member').trim().split(/\s+/).filter(Boolean);
    if (parts.length === 0) return 'MB';
    if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
    return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
  }

  function slugify(text) {
    return String(text || '')
      .toLowerCase()
      .trim()
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/^-|-$/g, '') || 'cat';
  }

  function normalizeWa(val) {
    const digits = String(val || '').replace(/\D/g, '');
    if (!digits) return '';
    return digits.startsWith('0') ? '62' + digits.slice(1) : digits;
  }

  function normalizeIg(val) {
    const clean = String(val || '').trim()
      .replace(/^https?:\/\/(www\.)?instagram\.com\//i, '')
      .replace(/^@+/, '')
      .split(/[/?#]/)[0];
    return '@' + (clean || 'nubekcoffee');
  }

  function showToast(msg) {
    const el = global.document.getElementById('admin-toast');
    if (!el) return;
    el.textContent = msg;
    el.classList.remove('hidden');
    clearTimeout(showToast._timer);
    showToast._timer = setTimeout(function () {
      el.classList.add('hidden');
    }, 3000);
  }

  function initAdminSidebar() {
    const sidebar = global.document.getElementById('admin-sidebar');
    const backdrop = global.document.getElementById('admin-backdrop');
    const openBtn = global.document.getElementById('open-sidebar-btn');
    const closeBtn = global.document.getElementById('close-sidebar-btn');

    function closeSidebar() {
      if (sidebar) {
        sidebar.classList.add('hidden');
        sidebar.classList.remove('fixed', 'inset-y-0', 'left-0', 'z-50', 'w-64', 'flex', 'flex-col');
      }
      if (backdrop) backdrop.classList.add('hidden');
    }

    if (openBtn && sidebar) {
      openBtn.addEventListener('click', function () {
        sidebar.classList.remove('hidden');
        sidebar.classList.add('fixed', 'inset-y-0', 'left-0', 'z-50', 'w-64', 'flex', 'flex-col');
        if (backdrop) backdrop.classList.remove('hidden');
      });
    }
    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
    if (backdrop) backdrop.addEventListener('click', closeSidebar);
    global.document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeSidebar();
    });
  }

  global.NubekStore = {
    getState: getState,
    saveState: saveState,
    resetState: resetState,
    getSession: getSession,
    setSession: setSession,
    clearSession: clearSession,
    formatRupiah: formatRupiah,
    formatShortK: formatShortK,
    escapeHtml: escapeHtml,
    getInitials: getInitials,
    slugify: slugify,
    normalizeWa: normalizeWa,
    normalizeIg: normalizeIg,
    showToast: showToast,
    initAdminSidebar: initAdminSidebar
  };
})(window);
