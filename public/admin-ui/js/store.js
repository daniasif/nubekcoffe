(function (global) {
  'use strict';

  const STORAGE_KEY = 'nubek_coffee_state_v3';
  const SESSION_KEY = 'nubek_coffee_session_v1';
  const CATALOG_VERSION = 2;
  const LEGACY_DEFAULT_STORY = 'Berawal dari rumah keluarga di sudut Gg. Sari Bunga No.7, Nubek Coffee hadir sebagai ruang singgah yang adem dan nggak bikin kantong jebol. Cocok buat kamu yang butuh fokus kerja remote atau sekadar rehat sore.';

  const DEFAULT_STATE = {
    catalogVersion: CATALOG_VERSION,
    categories: [
      { id: 'espresso-based', name: 'Espresso Based' },
      { id: 'non-coffee', name: 'Non Coffee' },
      { id: 'signature', name: 'Signature' },
      { id: 'rice-bowl', name: 'Rice Bowl' },
      { id: 'wok', name: 'Wok' },
      { id: 'snack', name: 'Snack' },
      { id: 'dessert', name: 'Dessert' }
    ],
    menu: [
      // ESPRESSO BASED
      {
        id: 1,
        name: 'Espresso',
        category: 'Espresso Based',
        price: 20000,
        description: 'Single / double shot house-blend pilihan',
        image: '/img/Espresso Based/Espresso.jpg',
        bestSeller: false,
        available: true
      },
      {
        id: 2,
        name: 'Americano',
        category: 'Espresso Based',
        price: 23000,
        description: 'Espresso segar dengan air mineral dingin / panas',
        image: '/img/Espresso Based/Americano.jpg',
        bestSeller: true,
        available: true
      },
      {
        id: 3,
        name: 'Piccolo',
        category: 'Espresso Based',
        price: 27000,
        description: 'Ristretto kuat berpadu susu micro-foam hangat',
        image: '/img/Espresso Based/Piccolo.jpg',
        bestSeller: false,
        available: true
      },
      {
        id: 4,
        name: 'Cappucino',
        category: 'Espresso Based',
        price: 27000,
        description: 'Espresso klasik dengan busa susu tebal nan lembut',
        image: '/img/picolo.jpg',
        bestSeller: false,
        available: true
      },
      {
        id: 5,
        name: 'Latte',
        category: 'Espresso Based',
        price: 27000,
        description: 'Espresso seimbang dengan steamed fresh milk creamy',
        image: '',
        bestSeller: false,
        available: true
      },
      {
        id: 6,
        name: 'Mocha',
        category: 'Espresso Based',
        price: 30000,
        description: 'Perpaduan espresso, cokelat pekat, dan susu segar',
        image: '',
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
        image: '',
        bestSeller: false,
        available: true
      },
      {
        id: 8,
        name: 'Matcha',
        category: 'Non Coffee',
        price: 28000,
        description: 'Matcha lembut berpadu susu segar yang creamy',
        image: '/img/Non-Coffee/Matcha.jpeg',
        bestSeller: false,
        available: true
      },
      {
        id: 9,
        name: 'Tea',
        category: 'Non Coffee',
        price: 15000,
        description: 'Seduhan teh pilihan yang ringan dan menenangkan',
        image: '/img/Non-Coffee/Tea.jpg',
        bestSeller: false,
        available: true
      },
      {
        id: 10,
        name: 'Lemon Tea',
        category: 'Non Coffee',
        price: 18000,
        description: 'Teh segar dengan perasan lemon asli yang menyegarkan',
        image: '/img/Non-Coffee/Lemon Tea.jpg',
        bestSeller: false,
        available: true
      },
      // SIGNATURE
      {
        id: 11,
        name: 'Black Magic Woman',
        category: 'Signature',
        price: 30000,
        description: 'Racikan signature kopi gelap beraroma khas Nubek',
        image: '/img/Signature/Black Magic Woman.jpg',
        bestSeller: true,
        available: true
      },
      {
        id: 12,
        name: 'Black Orange',
        category: 'Signature',
        price: 30000,
        description: 'Espresso dingin berpadu segarnya perasan jeruk manis',
        image: '',
        bestSeller: false,
        available: true
      },
      {
        id: 13,
        name: 'Tonic Espresso',
        category: 'Signature',
        price: 30000,
        description: 'Espresso double shot di atas tonic water dingin berkilau',
        image: '/img/Signature/Tonic Espresso.jpg',
        bestSeller: false,
        available: true
      },
      {
        id: 14,
        name: 'Americano Lemonade',
        category: 'Signature',
        price: 30000,
        description: 'Kopi hitam segar dengan sentuhan lemonade citrus',
        image: '',
        bestSeller: false,
        available: true
      },
      {
        id: 15,
        name: 'Es Kopi Susu',
        category: 'Signature',
        price: 25000,
        description: 'Kopi susu andalan Nubek dengan gula aren seimbang',
        image: '/img/Signature/Es Kopi Susu.jpg',
        bestSeller: true,
        available: true
      },
      {
        id: 16,
        name: 'Berry Candy',
        category: 'Signature',
        price: 25000,
        description: 'Minuman signature berry manis-segar tanpa kopi',
        image: '',
        bestSeller: false,
        available: true
      },
      // RICE BOWL
      {
        id: 17,
        name: 'Beef Nubek Sauce',
        category: 'Rice Bowl',
        price: 48000,
        description: 'Rice bowl daging sapi dengan saus spesial khas Nubek',
        image: '/img/Rice Bowl/Beef Nubek Sauce.jpg',
        bestSeller: true,
        available: true
      },
      {
        id: 18,
        name: 'Chicken Nubek Sauce',
        category: 'Rice Bowl',
        price: 45000,
        description: 'Rice bowl ayam gurih dengan saus spesial khas Nubek',
        image: '',
        bestSeller: false,
        available: true
      },
      {
        id: 19,
        name: 'Spiced Honey Chicken',
        category: 'Rice Bowl',
        price: 45000,
        description: 'Ayam crispy dengan balutan madu berbumbu hangat',
        image: '',
        bestSeller: false,
        available: true
      },
      {
        id: 20,
        name: 'Soy Garlic Chicken',
        category: 'Rice Bowl',
        price: 45000,
        description: 'Ayam renyah dengan saus kecap bawang putih gurih',
        image: '',
        bestSeller: false,
        available: true
      },
      {
        id: 21,
        name: 'Crispy Chicken Saos Padang',
        category: 'Rice Bowl',
        price: 43000,
        description: 'Ayam goreng renyah disiram saos Padang pedas-gurih',
        image: '',
        bestSeller: false,
        available: true
      },
      // WOK
      {
        id: 22,
        name: 'Fried Rice',
        category: 'Wok',
        price: 35000,
        description: 'Nasi goreng rumahan wangi wok dengan topping lengkap',
        image: '',
        bestSeller: true,
        available: true
      },
      {
        id: 23,
        name: 'Fried Noodle',
        category: 'Wok',
        price: 35000,
        description: 'Mie goreng gurih dimasak fresh per pesanan',
        image: '/img/Wok/Fried Noodle.jpeg',
        bestSeller: false,
        available: true
      },
      // SNACK
      {
        id: 24,
        name: 'Pisang Goreng Wijen',
        category: 'Snack',
        price: 25000,
        description: 'Pisang goreng renyah bertabur wijen hangat',
        image: '',
        bestSeller: false,
        available: true
      },
      {
        id: 25,
        name: 'Tempe Mendoan',
        category: 'Snack',
        price: 27000,
        description: 'Tempe mendoan hangat renyah dengan sambal kecap',
        image: '/img/Snack/Tempe Mendoan.jpg',
        bestSeller: true,
        available: true
      },
      {
        id: 26,
        name: 'French Fries',
        category: 'Snack',
        price: 25000,
        description: 'Kentang goreng renyah cocok teman ngopi atau WFC',
        image: '/img/Snack/French Fries.jpg',
        bestSeller: false,
        available: true
      },
      {
        id: 27,
        name: 'Sistagor',
        category: 'Snack',
        price: 35000,
        description: 'Sosis, kentang goreng, dan camilan mix dalam satu porsi',
        image: '/img/Snack/Sistagor.jpeg',
        bestSeller: false,
        available: true
      },
      // DESSERT
      {
        id: 28,
        name: 'Brownie',
        category: 'Dessert',
        price: 35000,
        description: 'Fudgy chocolate brownie lembut teman minum kopi',
        image: '',
        bestSeller: false,
        available: true
      },
      {
        id: 29,
        name: 'Honey Butter Toast',
        category: 'Dessert',
        price: 38000,
        description: 'Roti panggang mentega madu hangat dan renyah',
        image: '',
        bestSeller: false,
        available: true
      }
    ],
    gallery: [
      {
        id: 1,
        title: 'Outdoor Garden',
        alt: 'Suasana halaman kebun outdoor di Nubek Coffee',
        image: '/img/outmoment.jpg',
        status: 'Aktif'
      },
      {
        id: 2,
        title: 'Indoor AC WFC Table',
        alt: 'Meja kayu panjang untuk WFC di ruang indoor ber-AC Nubek Coffee',
        image: '/img/TEMPAT/indoorac2.jpeg',
        status: 'Aktif'
      },
      {
        id: 3,
        title: 'Indoor AC Lounge',
        alt: 'Area duduk indoor ber-AC yang nyaman di Nubek Coffee',
        image: '/img/TEMPAT/indoorac1.jpeg',
        status: 'Aktif'
      },
      {
        id: 4,
        title: 'Semi-Outdoor Area',
        alt: 'Area duduk semi-outdoor di Nubek Coffee',
        image: '/img/TEMPAT/semioutdoor.jpeg',
        status: 'Aktif'
      },
      {
        id: 5,
        title: 'Outdoor Lantai 2',
        alt: 'Area duduk santai lantai 2 di Nubek Coffee',
        image: '/img/TEMPAT/outdoor lt2.jpeg',
        status: 'Aktif'
      },
      {
        id: 6,
        title: 'Outdoor Taman Malam',
        alt: 'Suasana taman outdoor Nubek Coffee di malam hari',
        image: '/img/TEMPAT/ourdoortaman.jpeg',
        status: 'Aktif'
      },
      {
        id: 7,
        title: 'Outdoor Courtyard',
        alt: 'Area courtyard taman teduh di Nubek Coffee',
        image: '/img/TEMPAT/outdoorkucink.jpeg',
        status: 'Aktif'
      },
      {
        id: 8,
        title: 'Indoor AC Sofa Corner',
        alt: 'Sudut sofa santai di ruang indoor ber-AC Nubek Coffee',
        image: '/img/TEMPAT/indoorac3.jpeg',
        status: 'Aktif'
      },
      {
        id: 9,
        title: 'Es Kopi Susu Signature',
        alt: 'Es Kopi Susu andalan Nubek Coffee',
        image: '/img/Signature/Es Kopi Susu.jpg',
        status: 'Aktif'
      },
      {
        id: 10,
        title: 'Beef Nubek Sauce',
        alt: 'Rice bowl Beef Nubek Sauce favorit di Nubek Coffee',
        image: '/img/Rice Bowl/Beef Nubek Sauce.jpg',
        status: 'Arsip'
      }
    ],
    reviews: [
      {
        id: 1,
        name: 'Nadya Pratiwi',
        date: '18 Nov 2026',
        rating: '5.0',
        menu: 'Americano',
        vibe: 'wfc friendly',
        quote: 'Tempatnya tenang banget di dalam gang, cocok buat WFC pagi-pagi sambil minum Americano dan ngemil Tempe Mendoan hangat.',
        status: 'Tampil'
      },
      {
        id: 2,
        name: 'Raka Mahendra',
        date: '20 Nov 2026',
        rating: '5.0',
        menu: 'Es Kopi Susu',
        vibe: 'harga ramah',
        quote: 'Es Kopi Susu-nya balance, nggak kemanisan. Area kebun sore hari adem banget buat ngobrol santai.',
        status: 'Tampil'
      },
      {
        id: 3,
        name: 'Sinta Dewi',
        date: '23 Nov 2026',
        rating: '5.0',
        menu: 'Beef Nubek Sauce',
        vibe: 'tenang & cozy',
        quote: 'Hidden gem Sanur Kaja! Beef Nubek Sauce-nya juara, colokan banyak dan Wi-Fi stabil buat kerja.',
        status: 'Tampil'
      },
      {
        id: 4,
        name: 'Bima Pratama',
        date: '25 Nov 2026',
        rating: '4.0',
        menu: 'Tempe Mendoan',
        vibe: 'wfc friendly',
        quote: 'Tempe Mendoan-nya renyah dan masih hangat pas disajikan. Enak buat kerja siang karena suasananya sejuk.',
        status: 'Menunggu'
      },
      {
        id: 5,
        name: 'Tara Kusuma',
        date: '26 Nov 2026',
        rating: '5.0',
        menu: 'Black Magic Woman',
        vibe: 'kopi signature juara',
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
      story: 'Didirikan pada 21 Desember 2019 di Jalan Hang Tuah No.63, nama "Nubek" diambil dari kata "kebun" yang dibalik. Mengusung konsep kedai kopi bernuansa kebun di tengah kota dengan rumah sederhana yang sejuk dan segar. Dipilih di tengah meningkatnya permintaan kopi, Nubek Coffee hadir membawa karakter unik di Denpasar.'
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
      const needsCatalogSync = !parsed.catalogVersion || parsed.catalogVersion < CATALOG_VERSION;
      const mergedSettings = Object.assign(clone(DEFAULT_STATE.settings), parsed.settings || {});
      if (!mergedSettings.story || mergedSettings.story === LEGACY_DEFAULT_STORY) {
        mergedSettings.story = DEFAULT_STATE.settings.story;
      }
      const nextState = {
        catalogVersion: CATALOG_VERSION,
        categories: needsCatalogSync || !Array.isArray(parsed.categories) ? clone(DEFAULT_STATE.categories) : parsed.categories,
        menu: needsCatalogSync || !Array.isArray(parsed.menu) ? clone(DEFAULT_STATE.menu) : parsed.menu,
        gallery: needsCatalogSync || !Array.isArray(parsed.gallery) ? clone(DEFAULT_STATE.gallery) : parsed.gallery,
        reviews: needsCatalogSync || !Array.isArray(parsed.reviews) ? clone(DEFAULT_STATE.reviews) : parsed.reviews,
        reservations: Array.isArray(parsed.reservations) ? parsed.reservations : clone(DEFAULT_STATE.reservations),
        settings: mergedSettings
      };
      if (needsCatalogSync) {
        saveState(nextState);
      }
      return nextState;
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
