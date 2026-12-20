@extends('layouts.app')

@section('title', $memorial->full_name . ' — Pantalla de Recepción')

@push('styles')
<style>
  html, body {
    width: 100%;
    height: 100%;
    background: #040714;
    color: var(--jgl-cream);
    font-family: 'Montserrat', sans-serif;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .tv-frame {
    position: relative;
    width: min(100vw, calc(100vh * 9 / 16));
    height: min(100vh, calc(100vw * 16 / 9));
    background: radial-gradient(ellipse at 50% 25%, #1A2E8A 0%, var(--jgl-navy) 45%, var(--jgl-midnight) 100%);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    padding: clamp(14px, 2.6vh, 30px) clamp(18px, 3.2vw, 38px) clamp(12px, 2vh, 22px);
    box-shadow: 0 0 80px rgba(0, 0, 0, 0.9);
  }

  @media (max-aspect-ratio: 10/16) {
    .tv-frame { width: 100vw; height: 100vh; }
  }

  #sparklesCanvas {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 1;
  }

  .tv-content {
    position: relative;
    z-index: 2;
    display: flex;
    flex-direction: column;
    height: 100%;
    justify-content: space-between;
  }

  .date-label {
    font-size: clamp(9px, 1.35vh, 15px);
    font-weight: 500;
    color: var(--jgl-silver);
    text-transform: uppercase;
    letter-spacing: 0.06em;
  }

  .clock-label {
    font-size: clamp(15px, 2.4vh, 28px);
    font-weight: 700;
    color: #ffffff;
  }

  .photo-border {
    position: relative;
    width: 62%;
    aspect-ratio: 1 / 1;
    max-height: 29vh;
    background: #ffffff;
    padding: clamp(5px, 0.85vh, 10px);
    box-shadow: 0 18px 42px rgba(0, 0, 0, 0.65);
    overflow: hidden;
  }

  .photo-inner {
    position: relative;
    width: 100%;
    height: 100%;
    background: var(--jgl-midnight);
    overflow: hidden;
  }

  .photo-slide {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0;
    transform: scale(1.03);
    transition: opacity 1.1s ease, transform 6.5s ease;
  }

  .photo-slide.active { opacity: 1; transform: scale(1); }

  .photo-author-badge {
    position: absolute;
    top: 8px;
    left: 8px;
    background: rgba(7, 12, 34, 0.72);
    color: var(--jgl-gold);
    font-size: clamp(8px, 1.1vh, 12px);
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 4px;
    z-index: 3;
  }

  .in-memoriam {
    font-family: 'PT Serif', Georgia, serif;
    font-style: italic;
    font-size: clamp(11px, 1.65vh, 19px);
    color: var(--jgl-gold);
  }

  .deceased-name {
    font-family: 'Abril Fatface', Georgia, serif;
    font-weight: 400;
    font-size: clamp(23px, 3.9vh, 45px);
    line-height: 1.04;
    color: var(--jgl-gold);
    max-width: 74%;
    margin: 0 auto;
  }

  .timeline-top {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 6px;
    align-items: end;
    padding-bottom: clamp(4px, 0.7vh, 9px);
    border-bottom: 1px solid rgba(247, 190, 0, 0.55);
  }

  .timeline-head {
    font-family: 'PT Serif', Georgia, serif;
    font-size: clamp(15px, 2.3vh, 27px);
    color: var(--jgl-gold);
    line-height: 1;
  }

  .timeline-bottom {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 8px;
    padding-top: clamp(5px, 0.9vh, 11px);
  }

  .timeline-cell {
    font-size: clamp(8px, 1.15vh, 13px);
    line-height: 1.32;
    color: var(--jgl-silver);
  }

  .timeline-cell strong {
    display: block;
    color: #ffffff;
    font-weight: 600;
  }

  .lower-section {
    display: grid;
    grid-template-columns: 31% 1fr;
    gap: clamp(10px, 1.8vw, 22px);
    align-items: start;
    flex: 1;
    min-height: 0;
  }

  .qr-box {
    background: #ffffff;
    padding: clamp(3px, 0.5vh, 6px);
    border-radius: 6px;
    width: clamp(56px, 8.2vh, 104px);
    height: clamp(56px, 8.2vh, 104px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.5);
  }

  .qr-box img { width: 100%; height: 100%; display: block; }

  .qr-short-url {
    font-size: clamp(7px, 0.95vh, 11px);
    font-weight: 600;
    color: #ffffff;
    overflow-wrap: anywhere;
    line-height: 1.25;
  }

  .qr-action-item span {
    font-size: clamp(6.5px, 0.9vh, 10px);
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--jgl-silver);
    line-height: 1.2;
  }

  .quote-column { transition: opacity 0.45s ease; }
  .quote-column.fading { opacity: 0; }

  .quote-body {
    position: relative;
    padding-left: clamp(20px, 2.8vh, 34px);
  }

  .quote-mark {
    position: absolute;
    left: 0;
    top: -0.18em;
    font-family: Georgia, serif;
    font-size: clamp(32px, 5.2vh, 64px);
    line-height: 1;
    color: var(--jgl-gold);
  }

  .quote-text {
    font-size: clamp(10.5px, 1.58vh, 18.5px);
    font-weight: 600;
    line-height: 1.36;
    color: #ffffff;
    margin-bottom: clamp(8px, 1.2vh, 14px);
  }

  .quote-text.long {
    font-size: clamp(9.5px, 1.35vh, 15.5px);
    line-height: 1.32;
  }

  .quote-author {
    padding-left: clamp(20px, 2.8vh, 34px);
    font-size: clamp(9.5px, 1.3vh, 15px);
  }

  .floating-controls {
    position: fixed;
    bottom: 12px;
    right: 12px;
    display: flex;
    gap: 8px;
    z-index: 50;
    opacity: 0;
    transition: opacity 0.25s ease;
  }

  .floating-controls:hover { opacity: 1; }
</style>
@endpush

@section('content')
<div class="floating-controls">
  <a href="{{ route('memorial.movil', ['slug' => $memorial->slug]) }}" class="btn btn-sm btn-dark border-warning text-warning" target="_blank">Abrir QR Móvil</a>
  <a href="{{ route('admin.index', ['slug' => $memorial->slug]) }}" class="btn btn-sm btn-dark border-warning text-warning">Admin</a>
  <button class="btn btn-sm btn-warning fw-bold" onclick="toggleFullscreen()">Pantalla Completa</button>
</div>

<div class="tv-frame">
  <canvas id="sparklesCanvas"></canvas>

  <div class="tv-content">
    <div class="d-flex justify-content-between align-items-baseline mb-2">
      <div class="date-label" id="dateLabel">—</div>
      <div class="clock-label" id="clockLabel">—</div>
    </div>

    <div class="d-flex justify-content-center align-items-center mb-2">
      <div class="photo-border">
        <div class="photo-inner" id="photoInner">
          <div class="photo-author-badge" id="photoAuthorBadge" style="display:none;"></div>
        </div>
      </div>
    </div>

    <div class="text-center mb-2">
      <div class="in-memoriam">In memoriam</div>
      <h1 class="deceased-name">{{ $memorial->full_name }}</h1>
    </div>

    <div class="mb-3">
      <div class="timeline-top">
        <div class="timeline-head">{{ $memorial->birth_year }}</div>
        <div class="timeline-head">{{ $memorial->death_year }}</div>
        <div class="timeline-head"><i class="bi bi-building"></i></div>
        <div class="timeline-head"><i class="bi bi-award"></i></div>
      </div>
      <div class="timeline-bottom">
        <div class="timeline-cell">
          <strong>{{ $memorial->birth_place }}</strong>
          {{ $memorial->birth_date }}
        </div>
        <div class="timeline-cell">
          <strong>{{ $memorial->death_place }}</strong>
          {{ $memorial->death_date }}<br/>{{ $memorial->age_text }}
        </div>
        <div class="timeline-cell">
          <strong>{{ $memorial->service_title }}</strong>
          {{ $memorial->service_city }}<br/>{{ $memorial->service_date }}<br/>{{ $memorial->service_time }}
        </div>
        <div class="timeline-cell">
          <strong>{{ $memorial->disposition_type }}</strong>
          {{ $memorial->disposition_place }}<br/>{{ $memorial->disposition_date }}
        </div>
      </div>
    </div>

    <div class="lower-section">
      <div class="d-flex flex-column align-items-center text-center gap-1">
        <div class="qr-box">
          <img src="https://api.qrserver.com/v1/create-qr-code/?size=280x280&data={{ urlencode($mobileUrl) }}" alt="QR" />
        </div>
        <div class="qr-short-url">▸ {{ $memorial->short_url_label ?: str_replace(['https://', 'http://'], '', $mobileUrl) }}</div>

        <div class="qr-action-item mt-1">
          <i class="bi bi-camera text-white fs-5 d-block"></i>
          <span>Comparte<br/>Fotografías</span>
        </div>

        <div class="qr-action-item mt-1">
          <i class="bi bi-pen text-white fs-5 d-block"></i>
          <span>Expresa tus<br/>Condolencias</span>
        </div>
      </div>

      <div class="quote-column" id="quoteColumn">
        <div class="quote-body">
          <span class="quote-mark">“</span>
          <div class="quote-text" id="quoteText"></div>
        </div>
        <div class="quote-author">
          <strong class="d-block text-white" id="quoteAuthor">—</strong>
          <span style="color: var(--jgl-silver);" id="quoteRelation"></span>
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-between align-items-end pt-2">
      <div>
        <span style="font-family: 'PT Serif', serif; font-style: italic; color: var(--jgl-gold); font-size: clamp(15px, 2.2vh, 24px);">
          {{ $memorial->brand_name }}
        </span>
      </div>
      <div class="text-center">
        <i class="bi bi-fire d-block" style="color: var(--jgl-gold); font-size: clamp(12px, 1.8vh, 20px);"></i>
        <span style="font-family: 'PT Serif', serif; font-size: clamp(9px, 1.3vh, 14px); letter-spacing: 0.12em; text-transform: uppercase; color: var(--jgl-gold);">
          {{ $memorial->funeral_home_name }}
        </span>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  let photos = @json($memorial->visiblePhotos->values());
  let condolences = @json($memorial->visibleCondolences->values());
  let photoIndex = 0;
  let quoteIndex = 0;

  function updateClock() {
    const now = new Date();
    const days = ['DOMINGO', 'LUNES', 'MARTES', 'MIÉRCOLES', 'JUEVES', 'VIERNES', 'SÁBADO'];
    const months = ['ENERO', 'FEBRERO', 'MARZO', 'ABRIL', 'MAYO', 'JUNIO', 'JULIO', 'AGOSTO', 'SEPTIEMBRE', 'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE'];
    document.getElementById('dateLabel').textContent = `${days[now.getDay()]}, ${now.getDate()} DE ${months[now.getMonth()]} DE ${now.getFullYear()}`;
    let h = now.getHours();
    const ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12 || 12;
    document.getElementById('clockLabel').textContent = `${String(h).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')} ${ampm}`;
  }
  updateClock();
  setInterval(updateClock, 10000);

  function renderPhotos() {
    const container = document.getElementById('photoInner');
    const badge = document.getElementById('photoAuthorBadge');
    container.querySelectorAll('img.photo-slide').forEach(el => el.remove());
    if (!photos.length) { badge.style.display = 'none'; return; }
    if (photoIndex >= photos.length) photoIndex = 0;
    photos.forEach((p, idx) => {
      const img = document.createElement('img');
      img.src = p.url;
      img.className = 'photo-slide' + (idx === photoIndex ? ' active' : '');
      container.appendChild(img);
    });
    const cur = photos[photoIndex];
    if (cur && cur.author_name) {
      badge.textContent = cur.author_name;
      badge.style.display = 'block';
    } else {
      badge.style.display = 'none';
    }
  }

  function nextPhoto() {
    if (photos.length <= 1) return;
    photoIndex = (photoIndex + 1) % photos.length;
    document.querySelectorAll('#photoInner img.photo-slide').forEach((el, idx) => el.classList.toggle('active', idx === photoIndex));
    const cur = photos[photoIndex];
    const badge = document.getElementById('photoAuthorBadge');
    badge.textContent = cur?.author_name || '';
    badge.style.display = cur?.author_name ? 'block' : 'none';
  }

  function renderQuote() {
    const textEl = document.getElementById('quoteText');
    const authorEl = document.getElementById('quoteAuthor');
    const relEl = document.getElementById('quoteRelation');
    if (!condolences.length) {
      textEl.textContent = 'Escanea el código QR para compartir tus fotografías y condolencias.';
      authorEl.textContent = @json($memorial->funeral_home_name);
      relEl.textContent = '';
      return;
    }
    if (quoteIndex >= condolences.length) quoteIndex = 0;
    const item = condolences[quoteIndex];
    textEl.textContent = `${item.message}”`;
    textEl.classList.toggle('long', (item.message || '').length > 220);
    authorEl.textContent = item.author_name;
    relEl.textContent = item.relationship || '';
  }

  function nextQuote() {
    if (condolences.length <= 1) return;
    const col = document.getElementById('quoteColumn');
    col.classList.add('fading');
    setTimeout(() => {
      quoteIndex = (quoteIndex + 1) % condolences.length;
      renderQuote();
      col.classList.remove('fading');
    }, 450);
  }

  renderPhotos();
  renderQuote();
  setInterval(nextPhoto, 6500);
  setInterval(nextQuote, 9500);

  // Live polling every 10s
  setInterval(async () => {
    try {
      const res = await fetch(@json(route('memorial.state', ['memorial' => $memorial->slug])));
      if (!res.ok) return;
      const data = await res.json();
      if (data.photos.length !== photos.length) {
        photos = data.photos;
        photoIndex = 0;
        renderPhotos();
      }
      if (data.condolences.length !== condolences.length) {
        condolences = data.condolences;
        quoteIndex = 0;
        renderQuote();
      }
    } catch {}
  }, 10000);

  // Gold sparkles
  (function initSparkles() {
    const canvas = document.getElementById('sparklesCanvas');
    const ctx = canvas.getContext('2d');
    let w, h;
    const particles = [];
    function resize() {
      const r = canvas.parentElement.getBoundingClientRect();
      w = canvas.width = r.width;
      h = canvas.height = r.height;
    }
    resize();
    window.addEventListener('resize', resize);
    for (let i = 0; i < 150; i++) {
      const edge = i < 105 ? (Math.random() < 0.5 ? Math.random() * 0.22 : 1 - Math.random() * 0.22) : Math.random();
      particles.push({ x: edge, y: Math.random(), r: Math.random() * 2.6 + 0.7, vy: -(Math.random() * 0.0002 + 0.00005), alpha: Math.random() * 0.7 + 0.25, phase: Math.random() * 6.28 });
    }
    function draw() {
      ctx.clearRect(0, 0, w, h);
      const t = Date.now() * 0.0015;
      for (const p of particles) {
        p.y += p.vy;
        if (p.y < -0.02) p.y = 1.02;
        const f = 0.5 + 0.5 * Math.sin(t + p.phase);
        ctx.beginPath();
        ctx.arc(p.x * w, p.y * h, p.r, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(247, 190, 0, ${p.alpha * f})`;
        ctx.fill();
      }
      requestAnimationFrame(draw);
    }
    draw();
  })();

  function toggleFullscreen() {
    if (!document.fullscreenElement) document.documentElement.requestFullscreen().catch(() => {});
    else document.exitFullscreen().catch(() => {});
  }
</script>
@endpush
