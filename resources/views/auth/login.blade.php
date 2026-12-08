<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nubek Coffee — Masuk &amp; Daftar</title>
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
          Portal Akun Nubek Coffee
        </h1>
      </header>

      <!-- Mode Switcher: Masuk / Daftar Baru -->
      <div role="tablist" aria-label="Pilih Masuk atau Daftar" class="grid grid-cols-2 gap-gutter-xs p-1 rounded-full bg-light-surface-container-low border border-light-outline-variant">
        <button id="tab-masuk" type="button" role="tab" aria-selected="true" class="py-2 px-gutter-md rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change">
          <span data-design-text-token="label-lg">Masuk</span>
        </button>
        <a id="tab-daftar" href="{{ route('register') }}" role="tab" aria-selected="false" class="py-2 px-gutter-md rounded-full bg-transparent text-light-on-surface-variant font-label text-label-lg text-center transition-colors duration-state-change hover:text-light-on-surface">
          <span data-design-text-token="label-lg">Daftar Baru</span>
        </a>
      </div>

      <!-- Auth Form -->
      <form id="user-auth-form" class="flex flex-col gap-gutter-md" novalidate>
        <div class="flex flex-col gap-gutter-xs">
          <label for="user-email" class="font-label text-label-lg text-light-on-surface" data-design-text-token="label-lg">Email</label>
          <input id="user-email" type="email" placeholder="nama@email.com" autocomplete="email" required class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <div class="flex items-center justify-between gap-gutter-sm">
            <label for="user-password" class="font-label text-label-lg text-light-on-surface" data-design-text-token="label-lg">
              Password
            </label>
            <button id="forgot-pwd-btn" type="button" class="font-label text-label-sm text-light-primary hover:underline" data-design-text-token="label-sm">
              Lupa password?
            </button>
          </div>
          <div class="relative">
            <input id="user-password" type="password" placeholder="Masukkan password" autocomplete="current-password" required class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-3 pr-11 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary">
            <button id="toggle-password" type="button" aria-label="Tampilkan atau sembunyikan password" class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full text-light-on-surface-variant hover:bg-light-surface-container flex items-center justify-center">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
            </button>
          </div>
        </div>

        <button id="submit-auth-btn" type="submit" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="mt-gutter-xs w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary active:scale-[0.98]">
          <span id="submit-auth-label" data-design-text-token="label-lg">Masuk</span>
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
        </button>

        <p id="auth-feedback" class="hidden text-center font-body text-body-sm text-light-on-secondary-container bg-light-secondary-container px-gutter-md py-2.5 rounded-lg" role="status"></p>
      </form>

      <!-- Demo Helper Box -->
      <div class="rounded-lg border border-dashed border-light-outline bg-light-surface-container-low p-gutter-md flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-on-surface-variant">Akses Demo Cepat:</span>
        <div class="grid grid-cols-2 gap-gutter-xs">
          <button id="demo-member-btn" type="button" class="px-3 py-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-lowest font-label text-label-sm text-light-on-surface hover:bg-light-secondary-container transition-colors">
            Demo Member
          </button>
          <button id="demo-admin-btn" type="button" class="px-3 py-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-lowest font-label text-label-sm text-light-on-surface hover:bg-light-secondary-container transition-colors">
            Demo Admin
          </button>
        </div>
      </div>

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
      const emailInput = document.getElementById('user-email');
      const passwordInput = document.getElementById('user-password');
      const togglePassword = document.getElementById('toggle-password');
      const authForm = document.getElementById('user-auth-form');
      const authFeedback = document.getElementById('auth-feedback');
      const forgotPwdBtn = document.getElementById('forgot-pwd-btn');
      const demoMemberBtn = document.getElementById('demo-member-btn');
      const demoAdminBtn = document.getElementById('demo-admin-btn');

      function showMessage(text, isError) {
        authFeedback.textContent = text;
        authFeedback.classList.remove('hidden', 'bg-light-secondary-container', 'text-light-on-secondary-container', 'bg-light-error-container', 'text-light-on-error-container');
        if (isError) {
          authFeedback.classList.add('bg-light-error-container', 'text-light-on-error-container');
        } else {
          authFeedback.classList.add('bg-light-secondary-container', 'text-light-on-secondary-container');
        }
      }

      if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', () => {
          const isPassword = passwordInput.type === 'password';
          passwordInput.type = isPassword ? 'text' : 'password';
          const icon = togglePassword.querySelector('.material-symbols-outlined');
          if (icon) icon.textContent = isPassword ? 'visibility_off' : 'visibility';
        });
      }

      if (forgotPwdBtn) {
        forgotPwdBtn.addEventListener('click', () => {
          const emailVal = emailInput.value.trim();
          if (!emailVal) {
            showMessage('Masukkan email terlebih dahulu untuk mengirim tautan reset password.', true);
            emailInput.focus();
            return;
          }
          showMessage(`Tautan reset password telah dikirim ke ${emailVal} (simulasi).`, false);
        });
      }

      if (demoMemberBtn) {
        demoMemberBtn.addEventListener('click', () => {
          emailInput.value = 'nadya.pratiwi@gmail.com';
          passwordInput.value = 'nubekcozy123';
        });
      }
      if (demoAdminBtn) {
        demoAdminBtn.addEventListener('click', () => {
          emailInput.value = 'owner@nubekcoffee.com';
          passwordInput.value = 'nubekadmin123';
        });
      }

      if (authForm) {
        authForm.addEventListener('submit', (e) => {
          e.preventDefault();
          const emailVal = emailInput.value.trim().toLowerCase();
          const pwdVal = passwordInput.value;
          if (!emailVal || !emailVal.includes('@')) {
            showMessage('Masukkan alamat email yang valid.', true);
            return;
          }
          if (!pwdVal || pwdVal.length < 4) {
            showMessage('Password minimal 4 karakter.', true);
            return;
          }

          const isAdminRoute = emailVal.includes('owner@nubekcoffee') || emailVal.includes('admin');
          const inferredName = isAdminRoute
            ? 'Owner Nubek'
            : (emailVal.startsWith('nadya') ? 'Nadya Pratiwi' : emailVal.split('@')[0].replace(/[._-]+/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase()));

          store.setSession({
            name: inferredName,
            email: emailVal,
            role: isAdminRoute ? 'admin' : 'member'
          });

          showMessage(
            isAdminRoute
              ? 'Autentikasi admin berhasil. Mengarahkan ke Dashboard Admin...'
              : `Berhasil masuk sebagai ${inferredName}. Mengarahkan ke Member Corner...`,
            false
          );

          setTimeout(() => {
            window.location.href = isAdminRoute ? "{{ route('admin.dashboard') }}" : "{{ route('member') }}";
          }, 550);
        });
      }
    })();
  </script>
</body>
</html>
