@extends('layouts.auth')

@section('title', 'Daftar Akun — Nubek Coffee')
@section('panel_label', 'Formulir Pendaftaran')
@section('showcase_title', 'Gabung Jadi Teman Ngopi Nubek.')

@section('content')
    <div class="auth-header">
        <h1 class="auth-title">Buat Akun Baru</h1>
        <p class="auth-subtitle">
            Lengkapi data singkat di bawah ini untuk mendaftar sebagai member Nubek Coffee.
        </p>
    </div>

    <form id="register-form" class="auth-form" action="#" method="GET">
        <div class="form-group">
            <label for="register-name" class="form-label">Nama Lengkap</label>
            <div class="input-with-icon">
                <span class="material-symbols-outlined input-icon" aria-hidden="true">person</span>
                <input
                    id="register-name"
                    name="name"
                    type="text"
                    class="form-control form-control--icon"
                    placeholder="Contoh: Nadya Pratiwi"
                    autocomplete="name"
                    required
                >
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="register-email" class="form-label">Alamat Email</label>
                <div class="input-with-icon">
                    <span class="material-symbols-outlined input-icon" aria-hidden="true">mail</span>
                    <input
                        id="register-email"
                        name="email"
                        type="email"
                        class="form-control form-control--icon"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="register-phone" class="form-label">No. WhatsApp <span class="label-optional">(Opsional)</span></label>
                <div class="input-with-icon">
                    <span class="material-symbols-outlined input-icon" aria-hidden="true">call</span>
                    <input
                        id="register-phone"
                        name="phone"
                        type="tel"
                        class="form-control form-control--icon"
                        placeholder="0812-xxxx-xxxx"
                        autocomplete="tel"
                    >
                </div>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="register-password" class="form-label">Password</label>
                <div class="input-with-icon">
                    <span class="material-symbols-outlined input-icon" aria-hidden="true">lock</span>
                    <input
                        id="register-password"
                        name="password"
                        type="password"
                        class="form-control form-control--icon form-control--toggle"
                        placeholder="Min. 8 karakter"
                        autocomplete="new-password"
                        minlength="8"
                        required
                    >
                    <button
                        type="button"
                        class="password-toggle"
                        data-toggle-target="register-password"
                        aria-label="Tampilkan password"
                    >
                        <span class="material-symbols-outlined" aria-hidden="true">visibility</span>
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label for="register-password-confirmation" class="form-label">Konfirmasi Password</label>
                <div class="input-with-icon">
                    <span class="material-symbols-outlined input-icon" aria-hidden="true">lock_reset</span>
                    <input
                        id="register-password-confirmation"
                        name="password_confirmation"
                        type="password"
                        class="form-control form-control--icon form-control--toggle"
                        placeholder="Ulangi password"
                        autocomplete="new-password"
                        minlength="8"
                        required
                    >
                    <button
                        type="button"
                        class="password-toggle"
                        data-toggle-target="register-password-confirmation"
                        aria-label="Tampilkan konfirmasi password"
                    >
                        <span class="material-symbols-outlined" aria-hidden="true">visibility</span>
                    </button>
                </div>
            </div>
        </div>

        <label class="checkbox-label">
            <input type="checkbox" name="terms" class="checkbox-input" required>
            <span>Saya setuju dengan ketentuan akun &amp; pedoman ulasan Nubek Coffee.</span>
        </label>

        <div id="register-notice" class="form-notice" role="status"></div>

        <button type="submit" class="btn btn-primary btn-full">
            <span class="material-symbols-outlined" aria-hidden="true">person_add</span>
            <span>Daftar Sekarang</span>
        </button>

        <div class="auth-divider">
            <span>atau</span>
        </div>

        <button type="button" id="google-register-btn" class="btn btn-secondary btn-full">
            <svg class="google-svg" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4" d="M23.745 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-8.97Z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
            </svg>
            <span>Daftar dengan Google</span>
        </button>
    </form>

    <p class="auth-switch-text">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="auth-switch-link">Masuk di sini</a>
    </p>
@endsection

@pushOnce('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('register-form');
        const notice = document.getElementById('register-notice');
        const googleBtn = document.getElementById('google-register-btn');
        const passInput = document.getElementById('register-password');
        const confirmInput = document.getElementById('register-password-confirmation');

        const showNotice = (message, isError = false) => {
            if (!notice) return;
            notice.textContent = message;
            notice.classList.toggle('form-notice--error', isError);
            notice.classList.add('is-visible');
        };

        if (form) {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                if (passInput && confirmInput && passInput.value !== confirmInput.value) {
                    showNotice('Password dan konfirmasi password belum cocok.', true);
                    return;
                }
                showNotice('Pratinjau pendaftaran akun siap digunakan. Penyimpanan akun ke database akan aktif pada tahap backend.');
            });
        }

        if (googleBtn) {
            googleBtn.addEventListener('click', () => {
                showNotice('Tombol Daftar dengan Google siap dihubungkan ke Google OAuth pada tahap integrasi backend.');
            });
        }
    });
</script>
@endPushOnce
