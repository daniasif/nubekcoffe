<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nubek Coffee — Daftar Akun</title>
  @include('partials.head-assets')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased selection:bg-light-secondary-container selection:text-light-on-secondary-container">
  <main class="min-h-screen flex flex-col items-center justify-center px-gutter-md py-gutter-xl">
    <div class="w-full max-w-md rounded-xl bg-light-surface-container-lowest border-2 border-light-on-surface shadow-[6px_6px_0_#1A1A16] p-gutter-xl flex flex-col gap-gutter-lg">

      <!-- Brand Header -->
      <header class="flex flex-col items-center text-center gap-gutter-sm">
        <a href="{{ route('home') }}" class="px-4 py-1.5 rounded-lg bg-light-primary-container text-light-on-primary font-display font-extrabold tracking-tight text-title-lg leading-none transition-transform duration-state-change hover:-rotate-2" data-design-text-token="title-lg">
          NUBEK<sup class="text-label-sm ml-0.5">©</sup>
        </a>
        <h1 class="font-headline text-headline-md text-light-on-surface mt-1" data-design-text-token="headline-md">
          Daftar Akun Nubek Coffee
        </h1>
      </header>

      <!-- Active Session Banner (Visible when already signed in) -->
      <div id="active-session-banner" class="hidden rounded-lg border border-light-primary bg-light-secondary-container p-gutter-md flex flex-col gap-gutter-sm">
        <p id="active-session-text" class="font-body text-body-sm text-light-on-secondary-container font-medium"></p>
        <div class="flex items-center gap-gutter-xs">
          <a id="active-session-link" href="{{ route('member') }}" class="px-3.5 py-1.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm hover:bg-light-primary-container">Buka Portal</a>
          <button id="active-session-logout" type="button" class="px-3.5 py-1.5 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm hover:bg-light-error-container hover:text-light-on-error-container">Keluar Sesi</button>
        </div>
      </div>

      <!-- Mode Switcher: Masuk / Daftar Baru -->
      <nav aria-label="Pilih Masuk atau Daftar" class="grid grid-cols-2 gap-gutter-xs p-1 rounded-full bg-light-surface-container-low border border-light-outline-variant">
        <a href="{{ route('login') }}" class="py-2 px-gutter-md rounded-full bg-transparent text-light-on-surface-variant font-label text-label-lg text-center transition-colors duration-state-change hover:text-light-on-surface">
          Masuk
        </a>
        <span aria-current="page" class="py-2 px-gutter-md rounded-full bg-light-primary text-light-on-primary font-label text-label-lg text-center">
          Daftar Baru
        </span>
      </nav>

      <!-- Register Form -->
      <form id="user-register-form" class="flex flex-col gap-gutter-md" novalidate>
        <div class="flex flex-col gap-gutter-xs">
          <label for="reg-username" class="font-label text-label-lg text-light-on-surface">
            Nama / Username
          </label>
          <input id="reg-username" type="text" placeholder="Misal: Bima Pratama" autocomplete="name" required class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <label for="reg-contact" class="font-label text-label-lg text-light-on-surface">
            Email
          </label>
          <input id="reg-contact" type="email" placeholder="nama@email.com" autocomplete="email" required class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <label for="reg-password" class="font-label text-label-lg text-light-on-surface">
            Password
          </label>
          <div class="relative">
            <input id="reg-password" type="password" placeholder="Minimal 6 karakter" autocomplete="new-password" required class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 pr-11 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
            <button id="toggle-reg-password" type="button" aria-pressed="false" aria-label="Tampilkan atau sembunyikan password" class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full text-light-on-surface-variant hover:bg-light-surface-container flex items-center justify-center">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
            </button>
          </div>
          <span id="reg-pwd-hint" class="font-body text-body-sm text-light-on-surface-variant">Minimal 6 karakter untuk keamanan akun.</span>
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <label for="reg-confirm-password" class="font-label text-label-lg text-light-on-surface">
            Konfirmasi Password
          </label>
          <div class="relative">
            <input id="reg-confirm-password" type="password" placeholder="Ulangi password" autocomplete="new-password" required class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 pr-11 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
            <button id="toggle-reg-confirm" type="button" aria-pressed="false" aria-label="Tampilkan atau sembunyikan konfirmasi password" class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full text-light-on-surface-variant hover:bg-light-surface-container flex items-center justify-center">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
            </button>
          </div>
        </div>

        <button id="submit-register-btn" type="submit" class="mt-gutter-xs w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary active:scale-[0.98]">
          <span>Daftar Akun</span>
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_add</span>
        </button>

        <p id="register-feedback" class="hidden text-center font-body text-body-sm text-light-on-secondary-container bg-light-secondary-container px-gutter-md py-2.5 rounded-lg" role="status"></p>
      </form>

      <!-- Footer Links -->
      <footer class="pt-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary hover:underline">
          <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
          <span>Kembali ke Beranda</span>
        </a>
        <span class="font-body text-body-sm text-light-on-surface-variant">Sanur Kaja</span>
      </footer>
    </div>
  </main>

  <script src="{{ asset('assets/js/store.js') }}"></script>
  <script>
    (function () {
      const store = window.NubekStore;
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      const session = store.getSession();
      const sessionBanner = document.getElementById('active-session-banner');
      if (session && sessionBanner) {
        const isAdmin = session.role === 'admin';
        document.getElementById('active-session-text').textContent = `Kamu sudah masuk sebagai ${session.name} (${isAdmin ? 'Admin' : 'Member'}).`;
        document.getElementById('active-session-link').href = isAdmin ? "{{ route('admin.dashboard') }}" : "{{ route('member') }}";
        document.getElementById('active-session-link').textContent = isAdmin ? 'Ke Dashboard Admin' : 'Ke Member Corner';
        sessionBanner.classList.remove('hidden');
        document.getElementById('active-session-logout').addEventListener('click', () => {
          store.clearSession();
          sessionBanner.classList.add('hidden');
        });
      }

      function wireToggle(btnId, inputId) {
        const btn = document.getElementById(btnId);
        const input = document.getElementById(inputId);
        if (!btn || !input) return;
        btn.addEventListener('click', () => {
          const isPwd = input.type === 'password';
          input.type = isPwd ? 'text' : 'password';
          btn.setAttribute('aria-pressed', String(isPwd));
          const icon = btn.querySelector('.material-symbols-outlined');
          if (icon) icon.textContent = isPwd ? 'visibility_off' : 'visibility';
        });
      }

      wireToggle('toggle-reg-password', 'reg-password');
      wireToggle('toggle-reg-confirm', 'reg-confirm-password');

      const regForm = document.getElementById('user-register-form');
      const regFeedback = document.getElementById('register-feedback');
      const regName = document.getElementById('reg-username');
      const regEmail = document.getElementById('reg-contact');
      const regPwd = document.getElementById('reg-password');
      const regConfirm = document.getElementById('reg-confirm-password');
      const pwdHint = document.getElementById('reg-pwd-hint');

      regPwd.addEventListener('input', () => {
        const len = regPwd.value.length;
        if (len === 0) {
          pwdHint.textContent = 'Minimal 6 karakter untuk keamanan akun.';
          pwdHint.className = 'font-body text-body-sm text-light-on-surface-variant';
        } else if (len < 6) {
          pwdHint.textContent = `Kurang ${6 - len} karakter lagi.`;
          pwdHint.className = 'font-body text-body-sm text-light-error';
        } else {
          pwdHint.textContent = 'Panjang password sudah memenuhi syarat.';
          pwdHint.className = 'font-body text-body-sm text-light-primary';
        }
      });

      function showError(msg) {
        regFeedback.textContent = msg;
        regFeedback.classList.remove('hidden', 'bg-light-secondary-container', 'text-light-on-secondary-container');
        regFeedback.classList.add('bg-light-error-container', 'text-light-on-error-container');
      }

      regForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const nameText = regName.value.trim();
        const emailText = regEmail.value.trim().toLowerCase();

        if (!nameText) {
          showError('Nama atau username wajib diisi.');
          regName.focus();
          return;
        }
        if (!emailRegex.test(emailText)) {
          showError('Masukkan alamat email yang valid.');
          regEmail.focus();
          return;
        }
        if (regPwd.value.length < 6) {
          showError('Password minimal 6 karakter.');
          regPwd.focus();
          return;
        }
        if (regPwd.value !== regConfirm.value) {
          showError('Konfirmasi password belum cocok. Silakan periksa kembali.');
          regConfirm.focus();
          return;
        }

        store.setSession({
          name: nameText,
          email: emailText,
          role: 'member'
        });

        regFeedback.textContent = `Selamat datang, ${nameText}! Akun berhasil dibuat, mengarahkan ke Member Corner...`;
        regFeedback.classList.remove('hidden', 'bg-light-error-container', 'text-light-on-error-container');
        regFeedback.classList.add('bg-light-secondary-container', 'text-light-on-secondary-container');

        setTimeout(() => {
          window.location.href = "{{ route('member') }}";
        }, 600);
      });
    })();
  </script>
</body>
</html>
