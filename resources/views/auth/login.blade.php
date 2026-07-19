<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — DaisyRisk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="login-body">

{{-- Background decorations --}}
<div class="login-bg" aria-hidden="true">
    <div class="login-bg__glow login-bg__glow--left"></div>
    <div class="login-bg__glow login-bg__glow--right"></div>



    {{-- Flower bottom-left --}}
    <div class="bg-flower bg-flower--left">
       <img src="{{ asset('assets/logo/bunga1.png') }}" alt="DaisyRisk">
    </div>

    {{-- Flower bottom-right --}}
    <div class="bg-flower bg-flower--right">
        <img src="{{ asset('assets/logo/bunga2.png') }}" alt="DaisyRisk">
    </div>
</div>

<div class="login-page">

    {{-- ── Header logo ── --}}
    <header class="login-header">
        <div class="login-header__logo">
            <div class="login-header__logo-icon">
                <img src="{{ asset('assets/logo/logorisk.png') }}" alt="DaisyRisk">
            </div>
            <div class="login-header__logo-text">
                <span class="lh-name">Daisy<span>Risk</span></span>
                <small class="lh-sub">Global Supply Chain Risk Intelligence Platform</small>
            </div>
        </div>
    </header>

    {{-- ── Login card ── --}}
    <div class="login-card">

        {{-- Illustration inside card --}}
        <div class="login-card__illustration" aria-hidden="true">

            {{-- Daisy flower in center --}}
            <img src="{{ asset('assets/logo/bunga3.png') }}" alt="DaisyRisk">
        </div>

        {{-- Title --}}
        <h1 class="login-card__title">Welcome</h1>
        <p class="login-card__subtitle">Masuk untuk melanjutkan ke dashboard DaisyRisk</p>

        {{-- Flash message registrasi berhasil --}}
        @if (session('success'))
        <div class="login-success" role="alert">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ url('/login') }}" class="login-form">
            @csrf

            {{-- Email --}}
            <div class="form-field">
                <label class="form-field__label" for="email">Email</label>
                <div class="form-field__wrap">
                    <span class="form-field__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                    </span>
                    <input id="email" type="email" name="email"
                        class="form-field__input @error('email') is-error @enderror"
                        placeholder="Masukkan email Anda"
                        value="{{ old('email') }}"
                        required autocomplete="email">
                </div>
            </div>

            {{-- Password --}}
            <div class="form-field">
                <label class="form-field__label" for="password">Password</label>
                <div class="form-field__wrap">
                    <span class="form-field__icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </span>
                    <input id="password" type="password" name="password"
                        class="form-field__input @error('password') is-error @enderror"
                        placeholder="Masukkan password Anda"
                        required autocomplete="current-password">
                    <button type="button" class="form-field__toggle" id="toggle-password" aria-label="Toggle password">
                        <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                    </button>
                </div>
                <div class="form-field__row-end">
                    <a href="#" class="form-field__forgot">Lupa password?</a>
                </div>
            </div>

            <input type="hidden" name="remember" value="0">

            <button type="submit" class="login-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                Masuk
            </button>
        </form>

        <div class="login-card__divider"></div>

        <p class="login-register">
            Belum punya akun? <a href="{{ route('register') }}" id="link-daftar">Daftar sekarang</a>
        </p>

    </div>{{-- /login-card --}}

</div>{{-- /login-page --}}

<script>
    const btn = document.getElementById('toggle-password');
    const pwd = document.getElementById('password');
    const eye = document.getElementById('eye-icon');
    if (btn && pwd) {
        btn.addEventListener('click', function () {
            const hidden = pwd.type === 'password';
            pwd.type = hidden ? 'text' : 'password';
            eye.innerHTML = hidden
                ? '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>'
                : '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';
        });
    }
</script>

</body>
</html>
