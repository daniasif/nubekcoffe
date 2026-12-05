@extends('layouts.auth')

@section('title', 'Masuk — Nubek Coffee')
@section('panel_label', 'Formulir Login')
@section('showcase_title', 'Selamat Datang Kembali di Nubek.')

@section('content')
    <div class="auth-header">
        <h1 class="auth-title">Masuk ke Akun</h1>
        <p class="auth-subtitle">
            Gunakan email dan password yang sudah terdaftar untuk melanjutkan menulis ulasan.
        </p>
    </div>

    <form id="login-form" class="auth-form" action="#" method="GET">
        <div class="form-group">
            <label for="login-email" class="form-label">Alamat Email</label>
            <div class="input-with-icon">
                <span class="material-symbols-outlined input-icon" aria-hidden="true">mail</span>
                <input
                    id="login-email"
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
            <label for="login-password" class="form-label">Password</label>
            <div class="input-with-icon">
                <span class="material-symbols-outlined input-icon" aria-hidden="true">lock</span>
                <input
                    id="login-password"
                    name="password"
                    type="password"
                    class="form-control form-control--icon form-control--toggle"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
                <button
                    type="button"
                    class="password-toggle"
                    data-toggle-target="login-password"
                    aria-label="Tampilkan password"
                >
                    <span class="material-symbols-outlined" aria-hidden="true">visibility</span>
                </button>
            </div>
        </div>

        <div class="auth-options">
            <label class="checkbox-label">
                <input type="checkbox" name="remember" class="checkbox-input">
                <span>Ingat saya</span>
            </label>

            <button type="button" id="forgot-password-btn" class="text-link-btn">
                Lupa password?
            </button>
        </div>

        <div id="auth-notice" class="form-notice" role="status"></div>

        <button type="submit" class="btn btn-primary btn-full">
            <span class="material-symbols-outlined" aria-hidden="true">login</span>
            <span>Masuk</span>
        </button>

        <div class="auth-divider">
            <span>atau</span>
        </div>

        <button type="button" id="google-auth-btn" class="btn btn-secondary btn-full">
            <svg class="google-svg" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4" d="M23.745 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-8.97Z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
            </svg>
            <span>Masuk dengan Google</span>
        </button>
    </form>

    <p class="auth-switch-text">
        Belum punya akun?
        <a href="{{ route('register') }}" class="auth-switch-link">Daftar sekarang</a>
    </p>
@endsection

@pushOnce('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('login-form');
        const notice = document.getElementById('auth-notice');
        const forgotBtn = document.getElementById('forgot-password-btn');
        const googleBtn = document.getElementById('google-auth-btn');

        const showNotice = (message) => {
            if (!notice) return;
            notice.textContent = message;
            notice.classList.remove('form-notice--error');
            notice.classList.add('is-visible');
        };

        if (form) {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                showNotice('Pratinjau tampilan Login berhasil divalidasi. Nantinya autentikasi & arahkan ke form ulasan akan aktif setelah terhubung ke database.');
            });
        }

        if (forgotBtn) {
            forgotBtn.addEventListener('click', () => {
                showNotice('Fitur reset password akan tersedia setelah modul autentikasi backend dihubungkan.');
            });
        }

        if (googleBtn) {
            googleBtn.addEventListener('click', () => {
                showNotice('Tombol Masuk dengan Google siap dihubungkan ke Google OAuth pada tahap integrasi backend.');
            });
        }
    });
</script>
@endPushOnce
