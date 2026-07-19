@extends('public.layouts.public')
@section('title', 'DaisyRisk — Global Supply Chain Risk Intelligence')

@section('content')

{{-- Background flowers & glow --}}
<div class="pd-bg" aria-hidden="true">
  <div class="pd-bg__glow pd-bg__glow--left"></div>
  <div class="pd-bg__glow pd-bg__glow--right"></div>
  <div class="pd-bg__flower pd-bg__flower--left">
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
  <div class="pd-bg__flower pd-bg__flower--right">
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

<header class="pd-header">
  <div class="pd-header__inner">
    <div class="pd-header__brand">
      <div class="pd-header__logo-box">
        <img src="{{ asset('assets/logo/logorisk.png') }}" alt="DaisyRisk">
      </div>
      <div class="pd-header__brand-text">
        <div class="pd-header__brand-name">Daisy<span>Risk</span></div>
        <small class="pd-header__brand-sub">Supply Chain Risk Intelligence</small>
      </div>
    </div>
    <div class="pd-header__divider"></div>
    <div class="pd-header__greeting">
      <span class="pd-header__greeting-label">Live Dashboard 🟢</span>
      <span class="pd-header__greeting-name">Data Publik</span>
    </div>
    
    <div class="pd-header__right" style="gap: 12px;">
      <a href="{{ route('login') }}" style="font-size: 13px; font-weight: 600; color: #111; text-decoration: none; padding: 8px 16px;">Masuk</a>
      <a href="{{ route('register') }}" style="font-size: 13px; font-weight: 600; background: #F4B400; color: #fff; padding: 8px 20px; border-radius: 8px; text-decoration: none; box-shadow: 0 4px 10px rgba(244,180,0,0.3);">Daftar Gratis</a>
    </div>
  </div>
</header>

<div class="pd-wrapper bnav-wrapper">
  <main class="pd-main">

    {{-- Stats Row --}}
    <section class="pd-stats" aria-label="Ringkasan Statistik">
      <div class="pd-stat-card pd-stat-card--gold">
        <div class="pd-stat-card__icon-wrap">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F4B400" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
        </div>
        <div class="pd-stat-card__content">
          <span class="pd-stat-card__label">Total Negara</span>
          <span class="pd-stat-card__value">{{ $totalCountries }}</span>
          <span class="pd-stat-card__sub">Negara terpantau</span>
        </div>
        <div class="pd-stat-card__trend pd-trend--neutral">Global</div>
      </div>

      <div class="pd-stat-card pd-stat-card--indigo">
        <div class="pd-stat-card__icon-wrap pd-stat-card__icon-wrap--indigo">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#6366F1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div>
        <div class="pd-stat-card__content">
          <span class="pd-stat-card__label">Risiko Tinggi</span>
          <span class="pd-stat-card__value">{{ $highRiskCount }}</span>
          <span class="pd-stat-card__sub">Negara level high</span>
        </div>
        <div class="pd-stat-card__trend pd-trend--up">Waspada</div>
      </div>

      <div class="pd-stat-card pd-stat-card--orange">
        <div class="pd-stat-card__icon-wrap pd-stat-card__icon-wrap--orange">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="5" r="3"/><line x1="12" y1="22" x2="12" y2="8"/><path d="M5 12H2a10 10 0 0 0 20 0h-3"/></svg>
        </div>
        <div class="pd-stat-card__content">
          <span class="pd-stat-card__label">Total Pelabuhan</span>
          <span class="pd-stat-card__value">{{ $totalPorts }}</span>
          <span class="pd-stat-card__sub">Pelabuhan strategis</span>
        </div>
        <div class="pd-stat-card__trend pd-trend--neutral">Global</div>
      </div>

      <div class="pd-stat-card pd-stat-card--sky">
        <div class="pd-stat-card__icon-wrap pd-stat-card__icon-wrap--sky">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0EA5E9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>
        </div>
        <div class="pd-stat-card__content">
          <span class="pd-stat-card__label">API Aktif</span>
          <span class="pd-stat-card__value">{{ $totalApis }}</span>
          <span class="pd-stat-card__sub">Sumber data eksternal</span>
        </div>
        <div class="pd-stat-card__trend pd-trend--neutral">Real-time</div>
      </div>

      <div class="pd-stat-card pd-stat-card--emerald">
        <div class="pd-stat-card__icon-wrap pd-stat-card__icon-wrap--emerald">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v2"/><path d="M2 8h6"/><path d="M2 12h4"/><path d="M2 16h4"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="8" y1="16" x2="16" y2="16"/></svg>
        </div>
        <div class="pd-stat-card__content">
          <span class="pd-stat-card__label">Berita Hari Ini</span>
          <span class="pd-stat-card__value">{{ $todayNewsCount }}</span>
          <span class="pd-stat-card__sub">Berita masuk hari ini</span>
        </div>
        <div class="pd-stat-card__trend pd-trend--up">Terbaru</div>
      </div>
    </section>

    {{-- Map & Top Risk --}}
    <div class="pd-row-mid">
      <div class="pd-card pd-card--map">
        <div class="pd-card__header">
          <div class="pd-card__header-left">
            <span class="pd-card__title">Peta Risiko Rantai Pasok Global</span>
            <span class="pd-card__subtitle">Data real-time (Update: {{ $lastUpdated['risk'] }})</span>
          </div>
        </div>
        <div id="pd-leaflet-map" class="pd-map"></div>
        <div class="pd-map__footer">
          <div class="pd-map__legend">
            <span class="pd-map__legend-label">Rendah</span>
            <div class="pd-map__legend-bar"></div>
            <span class="pd-map__legend-label">Tinggi</span>
          </div>
          <div class="pd-map__meta" style="margin-left: 20px;">
            <a href="{{ route('login') }}" style="color: #F4B400; text-decoration: underline; font-size: 11px; font-weight: 600;">Login untuk akses fitur filter peta</a>
          </div>
        </div>
      </div>

      <div class="pd-col-right">
        <div class="pd-card">
          <div class="pd-card__header">
            <div class="pd-card__header-left">
              <span class="pd-card__title">10 Negara Risiko Tertinggi</span>
            </div>
            <a href="{{ route('login') }}" class="pd-card__link">Lihat Semua →</a>
          </div>
          <div class="pd-watchlist-list" style="max-height: 400px; overflow-y: auto;">
             @forelse($topRiskCountries as $c)
             <div class="pd-watchlist-row">
                <div class="pd-watchlist-row__flag"><img src="https://flagcdn.com/w40/{{ $c['code'] }}.png" width="26"></div>
                <span class="pd-watchlist-row__name">{{ $c['name'] }}</span>
                <span class="pd-watchlist-row__badge pd-badge--{{ $c['level'] }}">{{ ucfirst($c['level']) }}</span>
                <span class="pd-watchlist-row__score">{{ $c['score'] }}</span>
             </div>
             @empty
             <div style="padding: 20px; text-align: center; color: #999; font-size: 12px;">Data negara risiko tinggi belum tersedia</div>
             @endforelse
          </div>
        </div>
      </div>
    </div>

  </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var map = L.map('pd-leaflet-map', {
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
    @foreach($topRiskCountries as $country)
    { lat: {{ $country['latitude'] }}, lng: {{ $country['longitude'] }}, risk: '{{ $country['level'] }}', score: {{ $country['score'] }}, name: '{{ $country['name'] }}' },
    @endforeach
  ];

  function getRiskColor(score) {
      if (score >= 70) return '#EF4444'; 
      if (score >= 55) return '#F97316'; 
      if (score >= 40) return '#EAB308'; 
      return '#22C55E'; 
  }

  countries.forEach(function (c) {
    var markerHtml = '<div style="width:14px;height:14px;border-radius:50%;background:' +
      getRiskColor(c.score) + ';border:2px solid white;box-shadow:0 2px 6px rgba(0,0,0,0.3)"></div>';
    var icon = L.divIcon({ className: '', html: markerHtml, iconSize: [14, 14], iconAnchor: [7, 7] });
    L.marker([c.lat, c.lng], { icon: icon })
      .addTo(map)
      .bindPopup('<strong>' + c.name + '</strong><br>Skor: ' + c.score);
  });
});
setTimeout(function() {
  location.reload();
}, 60000);
</script>
@endsection
