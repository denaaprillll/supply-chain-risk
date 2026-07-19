<section class="hero">
    <div class="hero-flower hero-flower--left" aria-hidden="true">
            <img src="{{ asset('assets/logo/landing/flower2.png') }}" alt="">
</div>

    <div class="hero-flower hero-flower--right" aria-hidden="true">
        <img src="{{ asset('assets/logo/landing/flower1.png') }}" alt="">
    </div>

    <div class="hero-content">

        <div class="hero-left">

            <div class="hero-badge">
                <span class="badge-dot"></span>
                Global Supply Chain Risk Intelligence Platform
            </div>

            <h1>
                Pantau Risiko.<br>
                Ambil Keputusan.<br>
                <span>Amankan Rantai Pasok Global.</span>
            </h1>

            <p>
                DaisyRisk membantu perusahaan memantau kondisi global secara real-time,
                menganalisis risiko, dan mengambil keputusan yang lebih cerdas
                untuk rantai pasok yang lebih aman dan efisien.
            </p>

            <div class="hero-buttons">

                <a href="{{ route('public.dashboard') }}" class="btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    Jelajahi Dashboard
                </a>

                <a href="#" class="btn-secondary">
                    <span class="btn-play-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                    </span>
                    Lihat Cara Kerja
                </a>

            </div>

        </div>

        <div class="hero-right">
            <div class="hero-dashboard-wrapper">
                {{-- Glow layer --}}
                @if(file_exists(public_path('assets/landing/glow.png')))
                    <img class="hero-glow" src="{{ asset('assets/landing/glow.png') }}" alt="">
                @else
                    <div class="hero-glow-css" aria-hidden="true"></div>
                @endif

                {{-- Dashboard preview --}}
                @if(file_exists(public_path('assets/landing/dashboard-preview.png')))
                    <img class="hero-dashboard-img" src="{{ asset('assets/dashboard/cth-dasbor.png') }}" alt="Dashboard Preview">
                @else
                    <div class="hero-dashboard-placeholder">
                        <div class="hero-dashboard-placeholder__inner">
                            <img src="{{ asset('assets/dashboard/cth-dasbor.png') }}" alt="">
                            
                        </div>
                    </div>
                @endif
            </div>
        </div>

    </div>

</section>
