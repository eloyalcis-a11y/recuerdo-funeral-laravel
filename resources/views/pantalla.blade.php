@extends('layouts.app')

@section('title', $memorial->full_name . ' — Pantalla de Recepción')
@section('body_class', 'tv-body')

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
      <div class="tv-date" id="dateLabel">—</div>
      <div class="tv-clock" id="clockLabel">—</div>
    </div>

    <div class="d-flex justify-content-center align-items-center mb-2">
      <div class="tv-photo-border">
        <div class="tv-photo-inner" id="photoInner">
          <div class="photo-author-badge" id="photoAuthorBadge" style="display:none;"></div>
        </div>
      </div>
    </div>

    <div class="text-center mb-2">
      <div class="tv-in-memoriam">In memoriam</div>
      <h1 class="tv-deceased-name">{{ $memorial->full_name }}</h1>
    </div>

    <x-tv-timeline :memorial="$memorial" />

    <div class="tv-lower">
      <div class="d-flex flex-column align-items-center text-center gap-1">
        <div class="tv-qr-box">
          <img src="{{ $qrDataUri }}" alt="QR" />
        </div>
        <div class="tv-qr-url">▸ {{ $memorial->short_url_label ?: str_replace(['https://', 'http://'], '', $mobileUrl) }}</div>

        <div class="mt-1">
          <i class="bi bi-camera text-white fs-5 d-block"></i>
          <span class="tv-qr-label d-block">Comparte<br/>Fotografías</span>
        </div>

        <div class="mt-1">
          <i class="bi bi-pen text-white fs-5 d-block"></i>
          <span class="tv-qr-label d-block">Expresa tus<br/>Condolencias</span>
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
        <span class="font-editorial fst-italic" style="color: var(--jgl-gold); font-size: clamp(15px, 2.2vh, 24px);">
          {{ $memorial->brand_name }}
        </span>
      </div>
      <div class="text-center">
        <i class="bi bi-fire d-block" style="color: var(--jgl-gold); font-size: clamp(12px, 1.8vh, 20px);"></i>
        <span class="font-editorial text-uppercase" style="font-size: clamp(9px, 1.3vh, 14px); letter-spacing: 0.12em; color: var(--jgl-gold);">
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
