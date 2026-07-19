{{-- ════════════════════════════════════════════
     PUBLIC BOTTOM NAVIGATION — DaisyRisk
     Usage: @include('components.navbar.public-navbar')
     ════════════════════════════════════════════ --}}
<nav class="bnav" aria-label="Navigasi Utama Public" id="public-bottom-nav">

  {{-- Beranda --}}
  <a href="{{ route('public.dashboard') }}" class="bnav__item bnav__item--active" id="pnav-beranda" aria-label="Beranda">
    <span class="bnav__icon">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
    </span>
    <span class="bnav__label">Beranda</span>
  </a>

  {{-- Peta Risiko Global --}}
  <a href="#" class="bnav__item" id="pnav-peta" aria-label="Peta Risiko Global">
    <span class="bnav__icon">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/></svg>
    </span>
    <span class="bnav__label">Peta Risiko</span>
  </a>

  {{-- Negara --}}
  <a href="#" class="bnav__item" id="pnav-negara" aria-label="Negara">
    <span class="bnav__icon">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg>
    </span>
    <span class="bnav__label">Negara</span>
  </a>

  {{-- Berita --}}
  <a href="#" class="bnav__item" id="pnav-berita" aria-label="Berita">
    <span class="bnav__icon">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v2"/><path d="M2 8h6"/><path d="M2 12h4"/><path d="M2 16h4"/></svg>
    </span>
    <span class="bnav__label">Berita</span>
  </a>

  {{-- Ekonomi Global --}}
  <a href="#" class="bnav__item" id="pnav-ekonomi" aria-label="Ekonomi Global">
    <span class="bnav__icon">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
    </span>
    <span class="bnav__label">Ekonomi</span>
  </a>

  {{-- Nilai Tukar --}}
  <a href="#" class="bnav__item" id="pnav-kurs" aria-label="Nilai Tukar">
    <span class="bnav__icon">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
    </span>
    <span class="bnav__label">Nilai Tukar</span>
  </a>

  {{-- Pelabuhan --}}
  <a href="#" class="bnav__item" id="pnav-pelabuhan" aria-label="Pelabuhan">
    <span class="bnav__icon">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="5" r="3"/><line x1="12" y1="22" x2="12" y2="8"/><path d="M5 12H2a10 10 0 0 0 20 0h-3"/></svg>
    </span>
    <span class="bnav__label">Pelabuhan</span>
  </a>

  {{-- Tentang --}}
  <a href="#" class="bnav__item" id="pnav-tentang" aria-label="Tentang">
    <span class="bnav__icon">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
    </span>
    <span class="bnav__label">Tentang</span>
  </a>

</nav>
