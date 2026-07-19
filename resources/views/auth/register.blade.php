<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — DaisyRisk</title>
    <meta name="description" content="Buat akun DaisyRisk untuk memantau risiko rantai pasok global.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="reg-body">

{{-- ════════════════════════════════════════════
     BACKGROUND
     ════════════════════════════════════════════ --}}
<div class="reg-bg" aria-hidden="true">
    <div class="reg-bg__glow reg-bg__glow--left"></div>
    <div class="reg-bg__glow reg-bg__glow--right"></div>

    {{-- Flower bottom-left --}}
    <div class="reg-bg__flower reg-bg__flower--left">
        <img src="{{ asset('assets/logo/bunga1.png') }}" alt="">
    </div>

    {{-- Flower bottom-right --}}
    <div class="reg-bg__flower reg-bg__flower--right">
        <img src="{{ asset('assets/logo/bunga2.png') }}" alt="">
    </div>
</div>

{{-- ════════════════════════════════════════════
     PAGE WRAPPER
     ════════════════════════════════════════════ --}}
<div class="reg-page">

    {{-- ── Header Logo ── --}}
    <header class="reg-header">
        <div class="reg-header__logo">
            <div class="reg-header__logo-icon">
                <img src="{{ asset('assets/logo/logorisk.png') }}" alt="DaisyRisk Logo">
            </div>
            <div class="reg-header__logo-text">
                <span class="reg-brand-name">Daisy<span>Risk</span></span>
                <small class="reg-brand-sub">Global Supply Chain Risk Intelligence Platform</small>
            </div>
        </div>
    </header>

    {{-- ── Register Card ── --}}
    <div class="reg-card">

        {{-- Illustration --}}
        <div class="reg-card__illustration" aria-hidden="true">
            <img src="{{ asset('assets/logo/bunga3.png') }}" alt="">
        </div>

        {{-- Title --}}
        <h1 class="reg-card__title">Buat Akun Baru</h1>
        <p class="reg-card__subtitle">Daftar untuk mulai memantau risiko rantai pasok global</p>

        {{-- ── Alert error validasi (ringkasan) ── --}}
        @if ($errors->any())
        <div class="reg-alert" role="alert">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <ul class="reg-alert__list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- ── Form ── --}}
        <form method="POST" action="{{ route('register') }}" class="reg-form" id="register-form">
            @csrf

            {{-- Row 1: Nama Lengkap + Nama Perusahaan --}}
            <div class="reg-form__row">

                {{-- Nama Lengkap --}}
                <div class="reg-field">
                    <label class="reg-field__label" for="name">Nama Lengkap</label>
                    <div class="reg-field__wrap">
                        <span class="reg-field__icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"/><path d="M3 21a9 9 0 0 1 18 0"/></svg>
                        </span>
                        <input id="name" type="text" name="name"
                            class="reg-field__input @error('name') reg-field__input--error @enderror"
                            placeholder="Masukkan nama lengkap Anda"
                            value="{{ old('name') }}"
                            autocomplete="name">
                    </div>
                    @error('name')
                        <span class="reg-field__error">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Nama Perusahaan --}}
                <div class="reg-field">
                    <label class="reg-field__label" for="company">Nama Perusahaan</label>
                    <div class="reg-field__wrap">
                        <span class="reg-field__icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/><line x1="12" y1="12" x2="12" y2="16"/><line x1="10" y1="14" x2="14" y2="14"/></svg>
                        </span>
                        <input id="company" type="text" name="company"
                            class="reg-field__input @error('company') reg-field__input--error @enderror"
                            placeholder="Masukkan nama perusahaan"
                            value="{{ old('company') }}"
                            autocomplete="organization">
                    </div>
                    @error('company')
                        <span class="reg-field__error">{{ $message }}</span>
                    @enderror
                </div>

            </div>
            {{-- / Row 1 --}}

            {{-- Email --}}
            <div class="reg-field">
                <label class="reg-field__label" for="email">Email</label>
                <div class="reg-field__wrap">
                    <span class="reg-field__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                    </span>
                    <input id="email" type="email" name="email"
                        class="reg-field__input @error('email') reg-field__input--error @enderror"
                        placeholder="Masukkan email Anda"
                        value="{{ old('email') }}"
                        autocomplete="email">
                </div>
                @error('email')
                    <span class="reg-field__error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Password --}}
            <div class="reg-field">
                <label class="reg-field__label" for="password">Password</label>
                <div class="reg-field__wrap">
                    <span class="reg-field__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </span>
                    <input id="password" type="password" name="password"
                        class="reg-field__input @error('password') reg-field__input--error @enderror"
                        placeholder="Buat password Anda"
                        autocomplete="new-password">
                    <button type="button" class="reg-field__toggle" id="toggle-password" aria-label="Tampilkan/sembunyikan password">
                        <svg id="eye-icon-pw" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                    </button>
                </div>
                @error('password')
                    <span class="reg-field__error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Konfirmasi Password --}}
            <div class="reg-field">
                <label class="reg-field__label" for="password_confirmation">Konfirmasi Password</label>
                <div class="reg-field__wrap">
                    <span class="reg-field__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </span>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                        class="reg-field__input @error('password_confirmation') reg-field__input--error @enderror"
                        placeholder="Konfirmasi password Anda"
                        autocomplete="new-password">
                    <button type="button" class="reg-field__toggle" id="toggle-confirm" aria-label="Tampilkan/sembunyikan konfirmasi password">
                        <svg id="eye-icon-confirm" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                    </button>
                </div>
            </div>

            {{-- Checkbox Terms --}}
            <div class="reg-terms">
                <input type="checkbox" id="agree-terms" name="terms" class="reg-terms__checkbox">
                <label class="reg-terms__text" for="agree-terms">
                    Saya setuju dengan <a href="#" class="reg-terms__link">Syarat &amp; Ketentuan</a> dan <a href="#" class="reg-terms__link">Kebijakan Privasi</a>
                </label>
            </div>

            {{-- Submit Button --}}
            <button type="submit" class="reg-btn" id="btn-register">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"/><path d="M3 21a9 9 0 0 1 18 0"/></svg>
                Daftar Sekarang
            </button>

        </form>
        {{-- / Form --}}

        <div class="reg-card__divider"></div>

        <p class="reg-login-link">
            Sudah punya akun? <a href="{{ route('login') }}" id="link-masuk">Masuk di sini</a>
        </p>

    </div>
    {{-- / reg-card --}}

</div>
{{-- / reg-page --}}

{{-- ════════════════════════════════════════════
     SCRIPTS — Password toggle only (UI only)
     ════════════════════════════════════════════ --}}
<script>
(function () {
    // ── Toggle password visibility ─────────────────────────────────
    function initToggle(btnId, inputId, iconId) {
        var btn   = document.getElementById(btnId);
        var input = document.getElementById(inputId);
        var icon  = document.getElementById(iconId);
        if (!btn || !input || !icon) return;

        btn.addEventListener('click', function () {
            var hidden = input.type === 'password';
            input.type = hidden ? 'text' : 'password';
            icon.innerHTML = hidden
                ? '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>'
                : '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
        });
    }

    initToggle('toggle-password', 'password',              'eye-icon-pw');
    initToggle('toggle-confirm',  'password_confirmation', 'eye-icon-confirm');
})();
</script>

</body>
</html>
