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
        <span class="px-4 py-1.5 rounded-lg bg-light-primary-container text-light-on-primary font-display font-extrabold tracking-tight text-title-lg leading-none" data-design-text-token="title-lg">
          NUBEK<sup class="text-label-sm ml-0.5">©</sup>
        </span>
        <h1 class="font-headline text-headline-md text-light-on-surface mt-1" data-design-text-token="headline-md">
          Daftar Akun Nubek Coffee
        </h1>
      </header>

      <!-- Mode Switcher: Masuk / Daftar Baru -->
      <div role="tablist" aria-label="Pilih Masuk atau Daftar" class="grid grid-cols-2 gap-gutter-xs p-1 rounded-full bg-light-surface-container-low border border-light-outline-variant">
        <a href="{{ route('login') }}" role="tab" aria-selected="false" class="py-2 px-gutter-md rounded-full bg-transparent text-light-on-surface-variant font-label text-label-lg text-center transition-colors duration-state-change hover:text-light-on-surface">
          <span data-design-text-token="label-lg">Masuk</span>
        </a>
        <button id="tab-daftar" type="button" role="tab" aria-selected="true" class="py-2 px-gutter-md rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change">
          <span data-design-text-token="label-lg">Daftar Baru</span>
        </button>
      </div>

      <!-- Register Form -->
      <form id="user-register-form" class="flex flex-col gap-gutter-md" novalidate>
        <div class="flex flex-col gap-gutter-xs">
          <label for="reg-username" class="font-label text-label-lg text-light-on-surface" data-design-text-token="label-lg">
            Nama / Username
          </label>
          <input id="reg-username" type="text" placeholder="Misal: Nadya Pratiwi" required class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <label for="reg-contact" class="font-label text-label-lg text-light-on-surface" data-design-text-token="label-lg">
            Email
          </label>
          <input id="reg-contact" type="email" placeholder="nadya@gmail.com" required class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <label for="reg-password" class="font-label text-label-lg text-light-on-surface" data-design-text-token="label-lg">
            Password
          </label>
          <div class="relative">
            <input id="reg-password" type="password" placeholder="Minimal 6 karakter" required class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 pr-11 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
            <button id="toggle-reg-password" type="button" aria-label="Tampilkan atau sembunyikan password" class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full text-light-on-surface-variant hover:bg-light-surface-container flex items-center justify-center">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
            </button>
          </div>
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <label for="reg-confirm-password" class="font-label text-label-lg text-light-on-surface" data-design-text-token="label-lg">
            Konfirmasi Password
          </label>
          <div class="relative">
            <input id="reg-confirm-password" type="password" placeholder="Ulangi password" required class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 pr-11 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
            <button id="toggle-reg-confirm" type="button" aria-label="Tampilkan atau sembunyikan konfirmasi password" class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full text-light-on-surface-variant hover:bg-light-surface-container flex items-center justify-center">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
            </button>
          </div>
        </div>

        <button id="submit-register-btn" type="submit" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="mt-gutter-xs w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary active:scale-[0.98]">
          <span data-design-text-token="label-lg">Daftar Akun</span>
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_add</span>
        </button>

        <p id="register-feedback" class="hidden text-center font-body text-body-sm text-light-on-secondary-container bg-light-secondary-container px-gutter-md py-2.5 rounded-lg" role="status"></p>
      </form>

      <!-- Footer Links -->
      <footer class="pt-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary hover:underline">
          <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
          <span data-design-text-token="label-lg">Kembali ke Beranda</span>
        </a>
        <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Sanur Kaja</span>
      </footer>
    </div>
  </main>

  <script src="{{ asset('assets/js/store.js') }}"></script>
  <script>
    (function () {
      const store = window.NubekStore;

      function wireToggle(btnId, inputId) {
        const btn = document.getElementById(btnId);
        const input = document.getElementById(inputId);
        if (!btn || !input) return;
        btn.addEventListener('click', () => {
          const isPwd = input.type === 'password';
          input.type = isPwd ? 'text' : 'password';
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
          return;
        }
        if (!emailText || !emailText.includes('@')) {
          showError('Masukkan alamat email yang valid.');
          return;
        }
        if (regPwd.value.length < 6) {
          showError('Password minimal 6 karakter.');
          return;
        }
        if (regPwd.value !== regConfirm.value) {
          showError('Konfirmasi password belum cocok. Silakan periksa kembali.');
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
