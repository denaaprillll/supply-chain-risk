<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — DaisyRisk</title>
<meta name="description" content="Monitor risiko rantai pasok global dengan DaisyRisk.">
@vite(['resources/css/app.css','resources/js/app.js'])
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="du-body">

{{-- Background flowers & glow --}}
<div class="du-bg" aria-hidden="true">
  <div class="du-bg__glow du-bg__glow--left"></div>
  <div class="du-bg__glow du-bg__glow--right"></div>
  <div class="du-bg__flower du-bg__flower--left">
    <svg viewBox="0 0 260 300" xmlns="http://www.w3.org/2000/svg">
      <ellipse cx="130" cy="40" rx="24" ry="52" fill="white"   transform="rotate(0   130 130)"/>
      <ellipse cx="130" cy="40" rx="24" ry="52" fill="#FFF9E0" transform="rotate(36  130 130)"/>
      <ellipse cx="130" cy="40" rx="24" ry="52" fill="white"   transform="rotate(72  130 130)"/>
      <ellipse cx="130" cy="40" rx="24" ry="52" fill="#FFF9E0" transform="rotate(108 130 130)"/>
      <ellipse cx="130" cy="40" rx="24" ry="52" fill="white"   transform="rotate(144 130 130)"/>
      <ellipse cx="130" cy="40" rx="24" ry="52" fill="#FFF9E0" transform="rotate(180 130 130)"/>
      <ellipse cx="130" cy="40" rx="24" ry="52" fill="white"   transform="rotate(216 130 130)"/>
      <ellipse cx="130" cy="40" rx="24" ry="52" fill="#FFF9E0" transform="rotate(252 130 130)"/>
      <ellipse cx="130" cy="40" rx="24" ry="52" fill="white"   transform="rotate(288 130 130)"/>
      <ellipse cx="130" cy="40" rx="24" ry="52" fill="#FFF9E0" transform="rotate(324 130 130)"/>
      <circle cx="130" cy="130" r="38" fill="#F4B400"/>
      <circle cx="130" cy="130" r="24" fill="#E09800"/>
      <rect x="124" y="170" width="12" height="115" rx="6" fill="#7CB87C"/>
      <ellipse cx="108" cy="218" rx="18" ry="8" fill="#8DC88D" transform="rotate(-28 108 218)"/>
      <ellipse cx="152" cy="238" rx="18" ry="8" fill="#8DC88D" transform="rotate(28 152 238)"/>
    </svg>
  </div>
  <div class="du-bg__flower du-bg__flower--right">
    <svg viewBox="0 0 220 260" xmlns="http://www.w3.org/2000/svg">
      <ellipse cx="110" cy="34" rx="20" ry="44" fill="white"   transform="rotate(0   110 110)"/>
      <ellipse cx="110" cy="34" rx="20" ry="44" fill="#FFF9E0" transform="rotate(36  110 110)"/>
      <ellipse cx="110" cy="34" rx="20" ry="44" fill="white"   transform="rotate(72  110 110)"/>
      <ellipse cx="110" cy="34" rx="20" ry="44" fill="#FFF9E0" transform="rotate(108 110 110)"/>
      <ellipse cx="110" cy="34" rx="20" ry="44" fill="white"   transform="rotate(144 110 110)"/>
      <ellipse cx="110" cy="34" rx="20" ry="44" fill="#FFF9E0" transform="rotate(180 110 110)"/>
      <ellipse cx="110" cy="34" rx="20" ry="44" fill="white"   transform="rotate(216 110 110)"/>
      <ellipse cx="110" cy="34" rx="20" ry="44" fill="#FFF9E0" transform="rotate(252 110 110)"/>
      <ellipse cx="110" cy="34" rx="20" ry="44" fill="white"   transform="rotate(288 110 110)"/>
      <ellipse cx="110" cy="34" rx="20" ry="44" fill="#FFF9E0" transform="rotate(324 110 110)"/>
      <circle cx="110" cy="110" r="32" fill="#F4B400"/>
      <circle cx="110" cy="110" r="20" fill="#E09800"/>
      <rect x="105" y="144" width="10" height="100" rx="5" fill="#7CB87C"/>
      <ellipse cx="91"  cy="188" rx="16" ry="7" fill="#8DC88D" transform="rotate(-28 91 188)"/>
      <ellipse cx="129" cy="206" rx="16" ry="7" fill="#8DC88D" transform="rotate(28 129 206)"/>
    </svg>
  </div>
</div>

{{-- ════════════════════════════════════════════
     HEADER
     ════════════════════════════════════════════ --}}
<header class="du-header">
  <div class="du-header__inner">

    {{-- Brand Logo --}}
    <div class="du-header__brand">
      <div class="du-header__logo-box">
        <img src="{{ asset('assets/logo/logorisk.png') }}" alt="DaisyRisk">
      </div>
      <div class="du-header__brand-text">
        <div class="du-header__brand-name">Daisy<span>Risk</span></div>
        <small class="du-header__brand-sub">Supply Chain Risk Intelligence</small>
      </div>
    </div>

    {{-- Divider --}}
    <div class="du-header__divider"></div>

    {{-- Greeting --}}
    <div class="du-header__greeting">
      <span class="du-header__greeting-label">Selamat datang kembali 👋</span>
      <span class="du-header__greeting-name">Andi Pratama</span>
    </div>

    {{-- Search --}}
    <div class="du-header__search">
      <span class="du-header__search-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      </span>
      <input type="text" placeholder="Cari negara, berita, data..." class="du-header__search-input" id="dashboard-search">
    </div>

    {{-- Right: Notif + User --}}
    <div class="du-header__right">

      {{-- Notification --}}
      <button class="du-notif-btn" aria-label="Notifikasi" id="btn-notif">
        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        <span class="du-notif-btn__badge">3</span>
      </button>

      {{-- Last Login --}}
      <div class="du-lastlogin">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#F4B400" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        <div class="du-lastlogin__text">
          <span class="du-lastlogin__label">Last login</span>
          <span class="du-lastlogin__value">12 Jul · 10:45 WIB</span>
        </div>
      </div>

      {{-- User --}}
      <div class="du-user-card" id="user-menu-btn">
        <div class="du-user-card__avatar">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"/><path d="M3 21a9 9 0 0 1 18 0"/></svg>
        </div>
        <div class="du-user-card__info">
          <div class="du-user-card__name">Andi Pratama</div>
          <div class="du-user-card__role">User</div>
        </div>
        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#BBB" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
      </div>

    </div>
  </div>
</header>

{{-- ════════════════════════════════════════════
     MAIN WRAPPER
     ════════════════════════════════════════════ --}}
<div class="du-wrapper bnav-wrapper">
  <main class="du-main">

    {{-- ── SUMMARY STAT CARDS ─────────────────────── --}}
    <section class="du-stats" aria-label="Ringkasan Statistik">

      {{-- Negara Favorit --}}
      <div class="du-stat-card du-stat-card--gold">
        <div class="du-stat-card__icon-wrap">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F4B400" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
        </div>
        <div class="du-stat-card__content">
          <span class="du-stat-card__label">Negara Favorit</span>
          <span class="du-stat-card__value">{{ $watchlistCount }}</span>
          <span class="du-stat-card__sub">Dalam watchlist</span>
        </div>
        <div class="du-stat-card__trend du-trend--neutral">+1 baru</div>
      </div>

      {{-- Berita Baru --}}
      <div class="du-stat-card du-stat-card--indigo">
        <div class="du-stat-card__icon-wrap du-stat-card__icon-wrap--indigo">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#6366F1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v2"/><path d="M2 8h6"/><path d="M2 12h4"/><path d="M2 16h4"/></svg>
        </div>
        <div class="du-stat-card__content">
          <span class="du-stat-card__label">Berita Baru</span>
          <span class="du-stat-card__value">{{ $newsCount }}</span>
          <span class="du-stat-card__sub">7 hari terakhir</span>
        </div>
        <div class="du-stat-card__trend du-trend--up">↑ Terbaru</div>
      </div>

      {{-- Update Cuaca --}}
      <div class="du-stat-card du-stat-card--sky">
        <div class="du-stat-card__icon-wrap du-stat-card__icon-wrap--sky">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0EA5E9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9z"/></svg>
        </div>
        <div class="du-stat-card__content">
          <span class="du-stat-card__label">Update Cuaca</span>
          <span class="du-stat-card__value">{{ $weatherUpdateCount }}</span>
          <span class="du-stat-card__sub">Negara diperbarui</span>
        </div>
        <div class="du-stat-card__trend du-trend--neutral">Hari ini</div>
      </div>

      {{-- Update Kurs --}}
      <div class="du-stat-card du-stat-card--emerald">
        <div class="du-stat-card__icon-wrap du-stat-card__icon-wrap--emerald">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <div class="du-stat-card__content">
          <span class="du-stat-card__label">Update Kurs</span>
          <span class="du-stat-card__value">{{ $exchangeUpdateCount }}</span>
          <span class="du-stat-card__sub">Mata uang diperbarui</span>
        </div>
        <div class="du-stat-card__trend du-trend--up">Hari ini</div>
      </div>

      {{-- Pelabuhan --}}
      <div class="du-stat-card du-stat-card--orange">
        <div class="du-stat-card__icon-wrap du-stat-card__icon-wrap--orange">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="5" r="3"/><line x1="12" y1="22" x2="12" y2="8"/><path d="M5 12H2a10 10 0 0 0 20 0h-3"/></svg>
        </div>
        <div class="du-stat-card__content">
          <span class="du-stat-card__label">Pelabuhan</span>
          <span class="du-stat-card__value">{{ $portIssuesCount }}</span>
          <span class="du-stat-card__sub">Total pelabuhan</span>
        </div>
        <div class="du-stat-card__trend du-trend--neutral">Terpantau</div>
      </div>

    </section>
    {{-- / Stats --}}

    {{-- ── ROW TENGAH: PETA | WATCHLIST + AKTIVITAS ── --}}
    <div class="du-row-mid">

      {{-- Kiri: Peta Risiko --}}
      <div class="du-card du-card--map">
        <div class="du-card__header">
          <div class="du-card__header-left">
            <span class="du-card__title">
              Peta Risiko Rantai Pasok
            </span>
            <span class="du-card__subtitle">Data realtime negara watchlist</span>
          </div>
          <div class="du-card__header-right">
            <select class="du-select" id="map-filter" aria-label="Filter peta">
              <option>Skor Risiko</option>
              <option>GDP</option>
              <option>Inflasi</option>
            </select>
            <button class="du-icon-btn" title="Informasi peta" aria-label="Info peta">
              <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#AAA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            </button>
          </div>
        </div>
        <div id="du-leaflet-map" class="du-map"></div>
        <div class="du-map__footer">
          <div class="du-map__legend">
            <span class="du-map__legend-label">Rendah</span>
            <div class="du-map__legend-bar"></div>
            <span class="du-map__legend-label">Tinggi</span>
          </div>
          <div class="du-map__meta">
            <span class="du-map__meta-dot du-dot--green"></span> Very Low
            <span class="du-map__meta-dot du-dot--yellow"></span> Low
            <span class="du-map__meta-dot du-dot--amber"></span> Medium
            <span class="du-map__meta-dot du-dot--red"></span> High
          </div>
        </div>
      </div>
      {{-- / Peta --}}

      {{-- Kanan: Watchlist + Aktivitas --}}
      <div class="du-col-right">

        {{-- My Watchlist --}}
        <div class="du-card">
          <div class="du-card__header">
            <div class="du-card__header-left">
              <span class="du-card__title">My Watchlist</span>
              <span class="du-card__subtitle">8 negara dipantau</span>
            </div>
            <a href="#" class="du-card__link" id="link-watchlist-semua">Lihat Semua →</a>
          </div>
          <div class="du-watchlist-list">

            <div class="du-watchlist-row">
              <div class="du-watchlist-row__flag"><img src="https://flagcdn.com/w40/id.png" width="26" alt="Indonesia"></div>
              <span class="du-watchlist-row__name">Indonesia</span>
              <span class="du-watchlist-row__badge du-badge--medium">Medium</span>
              <span class="du-watchlist-row__score">56.8</span>
              <svg class="du-watchlist-row__arrow" xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </div>

            <div class="du-watchlist-row">
              <div class="du-watchlist-row__flag"><img src="https://flagcdn.com/w40/cn.png" width="26" alt="China"></div>
              <span class="du-watchlist-row__name">China</span>
              <span class="du-watchlist-row__badge du-badge--high">High</span>
              <span class="du-watchlist-row__score du-score--high">72.3</span>
              <svg class="du-watchlist-row__arrow" xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </div>

            <div class="du-watchlist-row">
              <div class="du-watchlist-row__flag"><img src="https://flagcdn.com/w40/jp.png" width="26" alt="Jepang"></div>
              <span class="du-watchlist-row__name">Jepang</span>
              <span class="du-watchlist-row__badge du-badge--low">Low</span>
              <span class="du-watchlist-row__score">34.5</span>
              <svg class="du-watchlist-row__arrow" xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </div>

            <div class="du-watchlist-row">
              <div class="du-watchlist-row__flag"><img src="https://flagcdn.com/w40/de.png" width="26" alt="Jerman"></div>
              <span class="du-watchlist-row__name">Jerman</span>
              <span class="du-watchlist-row__badge du-badge--low">Low</span>
              <span class="du-watchlist-row__score">32.1</span>
              <svg class="du-watchlist-row__arrow" xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </div>

            <div class="du-watchlist-row">
              <div class="du-watchlist-row__flag"><img src="https://flagcdn.com/w40/sg.png" width="26" alt="Singapura"></div>
              <span class="du-watchlist-row__name">Singapura</span>
              <span class="du-watchlist-row__badge du-badge--very-low">Very Low</span>
              <span class="du-watchlist-row__score">28.7</span>
              <svg class="du-watchlist-row__arrow" xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </div>

          </div>
        </div>
        {{-- / Watchlist --}}

        {{-- Aktivitas Terbaru --}}
        <div class="du-card">
          <div class="du-card__header">
            <div class="du-card__header-left">
              <span class="du-card__title">Aktivitas Terbaru</span>
              <span class="du-card__subtitle">Update hari ini</span>
            </div>
            <a href="#" class="du-card__link" id="link-aktivitas-semua">Lihat Semua →</a>
          </div>
          <div class="du-activity-list">

            <div class="du-activity-item">
              <div class="du-activity-item__icon du-activity-item__icon--green">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
              </div>
              <div class="du-activity-item__body">
                <div class="du-activity-item__text">Skor risiko Indonesia berubah → <strong>56.8</strong></div>
                <div class="du-activity-item__time">10:30 WIB</div>
              </div>
            </div>

            <div class="du-activity-item">
              <div class="du-activity-item__icon du-activity-item__icon--yellow">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
              </div>
              <div class="du-activity-item__body">
                <div class="du-activity-item__text">Kurs <strong>USD/IDR naik 0.35%</strong></div>
                <div class="du-activity-item__time">09:45 WIB</div>
              </div>
            </div>

            <div class="du-activity-item">
              <div class="du-activity-item__icon du-activity-item__icon--blue">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9z"/></svg>
              </div>
              <div class="du-activity-item__body">
                <div class="du-activity-item__text">Update cuaca di <strong>Jepang</strong> diperbarui</div>
                <div class="du-activity-item__time">09:20 WIB</div>
              </div>
            </div>

            <div class="du-activity-item">
              <div class="du-activity-item__icon du-activity-item__icon--purple">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v2"/><path d="M2 8h6"/><path d="M2 12h4"/></svg>
              </div>
              <div class="du-activity-item__body">
                <div class="du-activity-item__text">Berita baru terkait <strong>China</strong> (3 berita)</div>
                <div class="du-activity-item__time">08:55 WIB</div>
              </div>
            </div>

            <div class="du-activity-item">
              <div class="du-activity-item__icon du-activity-item__icon--orange">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="5" r="3"/><line x1="12" y1="22" x2="12" y2="8"/><path d="M5 12H2a10 10 0 0 0 20 0h-3"/></svg>
              </div>
              <div class="du-activity-item__body">
                <div class="du-activity-item__text">Shanghai Port mengalami <strong>keterlambatan</strong></div>
                <div class="du-activity-item__time">08:30 WIB</div>
              </div>
            </div>

          </div>
        </div>
        {{-- / Aktivitas --}}

      </div>
      {{-- / Kanan --}}

    </div>
    {{-- / Row Tengah --}}

    {{-- ── BERITA TERBARU ─────────────────────── --}}
    <section class="du-section" aria-label="Berita Terbaru">
      <div class="du-section__header">
        <div>
          <span class="du-section__title">Berita Terbaru</span>
          <span class="du-section__subtitle">Terkait negara watchlist Anda</span>
        </div>
        <a href="#" class="du-card__link" id="link-berita-semua">Lihat Semua →</a>
      </div>
      <div class="du-news-scroll">

        <div class="du-news-card">
          <img src="https://images.unsplash.com/photo-1610563166150-b34df4f3bcd6?w=320&h=170&fit=crop&q=70" alt="Selat Malaka" class="du-news-card__img" onerror="this.style.background='#F0E8D0';this.removeAttribute('src')">
          <div class="du-news-card__body">
            <span class="du-news-card__tag">Terkait Watchlist</span>
            <div class="du-news-card__title">Gangguan di Selat Malaka picu keterlambatan pengiriman</div>
            <div class="du-news-card__date">12 Jul 2026 · 09:15 WIB</div>
          </div>
        </div>

        <div class="du-news-card">
          <img src="https://images.unsplash.com/photo-1487611459768-bd414656ea10?w=320&h=170&fit=crop&q=70" alt="Ekspor China" class="du-news-card__img" onerror="this.style.background='#F0E8D0';this.removeAttribute('src')">
          <div class="du-news-card__body">
            <span class="du-news-card__tag">Terkait Watchlist</span>
            <div class="du-news-card__title">Ekspor China melambat akibat permintaan global turun</div>
            <div class="du-news-card__date">12 Jul 2026 · 08:40 WIB</div>
          </div>
        </div>

        <div class="du-news-card">
          <img src="https://images.unsplash.com/photo-1601919051950-bb9f3ffb3fee?w=320&h=170&fit=crop&q=70" alt="Topan Jepang" class="du-news-card__img" onerror="this.style.background='#F0E8D0';this.removeAttribute('src')">
          <div class="du-news-card__body">
            <span class="du-news-card__tag">Terkait Watchlist</span>
            <div class="du-news-card__title">Topan di Jepang sebabkan gangguan rantai pasok</div>
            <div class="du-news-card__date">12 Jul 2026 · 09:30 WIB</div>
          </div>
        </div>

        <div class="du-news-card">
          <img src="https://images.unsplash.com/photo-1590283603385-17ffb3a7f29f?w=320&h=170&fit=crop&q=70" alt="Inflasi Jerman" class="du-news-card__img" onerror="this.style.background='#F0E8D0';this.removeAttribute('src')">
          <div class="du-news-card__body">
            <span class="du-news-card__tag">Terkait Watchlist</span>
            <div class="du-news-card__title">Inflasi Jerman turun ke level terendah dalam 2 tahun</div>
            <div class="du-news-card__date">12 Jul 2026 · 07:55 WIB</div>
          </div>
        </div>

        <div class="du-news-card">
          <img src="https://images.unsplash.com/photo-1466611653911-95081537e5b7?w=320&h=170&fit=crop&q=70" alt="Singapura Hub" class="du-news-card__img" onerror="this.style.background='#F0E8D0';this.removeAttribute('src')">
          <div class="du-news-card__body">
            <span class="du-news-card__tag">Terkait Watchlist</span>
            <div class="du-news-card__title">Singapura perkuat posisi sebagai hub logistik regional</div>
            <div class="du-news-card__date">12 Jul 2026 · 07:20 WIB</div>
          </div>
        </div>

      </div>
    </section>
    {{-- / Berita Terbaru --}}

    {{-- ── ROW BAWAH: CUACA | EKONOMI | KURS | PELABUHAN ── --}}
    <div class="du-row-bottom">

      {{-- Cuaca --}}
      <div class="du-card du-card--weather">
        <div class="du-card__header">
          <div class="du-card__header-left">
            <span class="du-card__title">Cuaca</span>
            <span class="du-card__subtitle">{{ $weatherUpdateCount }} negara diperbarui</span>
          </div>
          <a href="#" class="du-card__link" id="link-cuaca">Semua →</a>
        </div>

        @if($latestWeather->isNotEmpty())
          {{-- Cuaca Utama (Data Pertama) --}}
          <div class="du-weather-main">
            <div class="du-weather-main__icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#60A5FA" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9z"/><path d="M11 20v2"/><path d="M13 20v2"/><path d="M9 20v2"/></svg>
            </div>
            <div class="du-weather-main__info">
              <div class="du-weather-main__city">{{ $latestWeather[0]['country_name'] }}</div>
              <div class="du-weather-main__temp">{{ number_format($latestWeather[0]['temperature'], 1) }}°C</div>
              <div class="du-weather-main__desc">Update: {{ \Carbon\Carbon::parse($latestWeather[0]['updated_at'])->format('H:i') }} WIB</div>
            </div>
          </div>
          <div class="du-weather-extra">
            <div class="du-weather-extra__item">
              <span class="du-weather-extra__label">Kelembaban</span>
              <span class="du-weather-extra__val">{{ number_format($latestWeather[0]['humidity'], 0) }}%</span>
            </div>
            <div class="du-weather-extra__item">
              <span class="du-weather-extra__label">Angin</span>
              <span class="du-weather-extra__val">{{ number_format($latestWeather[0]['wind_speed'], 1) }} km/h</span>
            </div>
            <div class="du-weather-extra__item">
              <span class="du-weather-extra__label">Data dari</span>
              <span class="du-weather-extra__val">Database</span>
            </div>
          </div>
        @else
          <div class="du-weather-main">
            <div class="du-weather-main__info">
              <div class="du-weather-main__desc">Belum ada data cuaca tersedia</div>
            </div>
          </div>
        @endif
      </div>

      {{-- Ekonomi --}}
      <div class="du-card du-card--econ">
        <div class="du-card__header">
          <div class="du-card__header-left">
            <span class="du-card__title">Ekonomi Global</span>
            <span class="du-card__subtitle">Indikator utama</span>
          </div>
          <a href="#" class="du-card__link" id="link-ekonomi">Semua →</a>
        </div>
        <div class="du-econ-main">
          <div class="du-econ-main__label">Global PMI</div>
          <div class="du-econ-main__value">51.2</div>
          <div class="du-econ-main__tag du-econ-tag--up">
            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
            Ekspansi
          </div>
        </div>
        <div class="du-econ-rows">
          <div class="du-econ-row">
            <span class="du-econ-row__label">US GDP</span>
            <span class="du-econ-row__val du-econ-row__val--up">+2.8%</span>
          </div>
          <div class="du-econ-row">
            <span class="du-econ-row__label">Euro Inflasi</span>
            <span class="du-econ-row__val du-econ-row__val--down">2.1%</span>
          </div>
          <div class="du-econ-row">
            <span class="du-econ-row__label">Asia Trade</span>
            <span class="du-econ-row__val du-econ-row__val--up">+4.2%</span>
          </div>
        </div>
      </div>

      {{-- Nilai Tukar --}}
      <div class="du-card du-card--fx">
        <div class="du-card__header">
          <div class="du-card__header-left">
            <span class="du-card__title">Nilai Tukar</span>
            <span class="du-card__subtitle">8 mata uang diperbarui</span>
          </div>
          <a href="#" class="du-card__link" id="link-kurs">Semua →</a>
        </div>
        <div class="du-fx-main">
          <div class="du-fx-main__pair">USD / IDR</div>
          <div class="du-fx-main__rate">16,255</div>
          <div class="du-fx-main__change du-fx-change--up">
            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
            +0.35% hari ini
          </div>
        </div>
        <div class="du-fx-rows">
          <div class="du-fx-row">
            <span class="du-fx-row__pair">EUR/IDR</span>
            <span class="du-fx-row__rate">17,820</span>
            <span class="du-fx-row__change du-fx-change--down">−0.12%</span>
          </div>
          <div class="du-fx-row">
            <span class="du-fx-row__pair">JPY/IDR</span>
            <span class="du-fx-row__rate">107.4</span>
            <span class="du-fx-row__change du-fx-change--up">+0.08%</span>
          </div>
          <div class="du-fx-row">
            <span class="du-fx-row__pair">CNY/IDR</span>
            <span class="du-fx-row__rate">2,240</span>
            <span class="du-fx-row__change du-fx-change--up">+0.21%</span>
          </div>
        </div>
      </div>

      {{-- Pelabuhan --}}
      <div class="du-card du-card--port">
        <div class="du-card__header">
          <div class="du-card__header-left">
            <span class="du-card__title">Pelabuhan</span>
            <span class="du-card__subtitle">5 gangguan aktif</span>
          </div>
          <a href="#" class="du-card__link" id="link-pelabuhan">Semua →</a>
        </div>
        <div class="du-port-main">
          <div class="du-port-main__name">Shanghai Port</div>
          <div class="du-port-main__status du-port-status--delay">
            <span class="du-port-status__dot"></span>
            Delay 2–3 hari
          </div>
          <div class="du-port-main__desc">Penundaan akibat cuaca buruk & antrian kapal masuk.</div>
        </div>
        <div class="du-port-rows">
          <div class="du-port-row">
            <span class="du-port-row__name">Port Klang</span>
            <span class="du-port-row__status du-port-row__status--ok">Normal</span>
          </div>
          <div class="du-port-row">
            <span class="du-port-row__name">Tanjung Priok</span>
            <span class="du-port-row__status du-port-row__status--delay">Sibuk</span>
          </div>
          <div class="du-port-row">
            <span class="du-port-row__name">Singapore PSA</span>
            <span class="du-port-row__status du-port-row__status--ok">Normal</span>
          </div>
        </div>
      </div>

    </div>
    {{-- / Row Bawah --}}

  </main>
</div>
{{-- / Wrapper --}}

{{-- ════════════════════════════════════════════
     BOTTOM NAVIGATION (reusable component)
     ════════════════════════════════════════════ --}}
@include('components.navbar.user-navbar')

{{-- ════════════════════════════════════════════
     LEAFLET MAP INIT SCRIPT
     ════════════════════════════════════════════ --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

  var map = L.map('du-leaflet-map', {
    center: [20, 15],
    zoom: 2,
    zoomControl: true,
    attributionControl: false,
    scrollWheelZoom: false
  });

  L.tileLayer('https://{s}.basemaps.cartocdn.com/light_nolabels/{z}/{x}/{y}{r}.png', {
    subdomains: 'abcd',
    maxZoom: 19,
  }).addTo(map);

  var countries = [
    { name: 'Indonesia',  lat: -2.5,   lng: 117.9,  risk: 'medium',   score: 56.8, color: '#F59E0B' },
    { name: 'China',      lat: 35.9,   lng: 104.2,  risk: 'high',     score: 72.3, color: '#EF4444' },
    { name: 'Jepang',     lat: 36.2,   lng: 138.2,  risk: 'low',      score: 34.5, color: '#EAB308' },
    { name: 'Jerman',     lat: 51.2,   lng: 10.5,   risk: 'low',      score: 32.1, color: '#EAB308' },
    { name: 'Singapura',  lat: 1.35,   lng: 103.8,  risk: 'very-low', score: 28.7, color: '#22C55E' },
    { name: 'Amerika',    lat: 37.1,   lng: -95.7,  risk: 'low',      score: 31.5, color: '#EAB308' },
    { name: 'India',      lat: 20.6,   lng: 78.9,   risk: 'medium',   score: 51.2, color: '#F59E0B' },
    { name: 'Brazil',     lat: -14.2,  lng: -51.9,  risk: 'medium',   score: 48.6, color: '#F59E0B' }
  ];

  countries.forEach(function (c) {
    var markerHtml = '<div style="width:14px;height:14px;border-radius:50%;background:' +
      c.color + ';border:2px solid white;box-shadow:0 2px 6px rgba(0,0,0,0.3)"></div>';

    var icon = L.divIcon({
      className: '',
      html: markerHtml,
      iconSize: [14, 14],
      iconAnchor: [7, 7]
    });

    var label = c.risk === 'high' ? 'High Risk' :
                c.risk === 'medium' ? 'Medium Risk' :
                c.risk === 'low' ? 'Low Risk' : 'Very Low Risk';

    L.marker([c.lat, c.lng], { icon: icon })
      .addTo(map)
      .bindPopup('<strong>' + c.name + '</strong><br>Skor: ' + c.score + '<br>' + label);
  });

});
</script>

{{-- ════════════════════════════════════════════
     AUTO REFRESH SETIAP 60 DETIK
     ════════════════════════════════════════════ --}}
<script>
// Auto refresh halaman setiap 60 detik untuk update data terbaru dari database
setTimeout(function() {
  location.reload();
}, 60000); // 60000 ms = 60 detik
</script>

</body>
</html>
