@extends('layouts.app')

@section('title', 'Recuerdo Eterno — Portal de Homenajes')

@push('styles')
<style>
  body {
    font-family: 'Montserrat', sans-serif;
    background: radial-gradient(circle at top center, #1A2E8A 0%, var(--jgl-navy) 32%, var(--jgl-midnight) 85%);
    color: var(--jgl-cream);
    min-height: 100vh;
  }
  .brand-eyebrow {
    background: rgba(247, 190, 0, 0.14);
    border: 1px solid rgba(247, 190, 0, 0.35);
    color: var(--jgl-gold);
    letter-spacing: 0.14em;
    font-size: 0.72rem;
  }
  .memorial-card {
    background: rgba(15, 30, 106, 0.72);
    backdrop-filter: blur(12px);
    border: 1px solid var(--jgl-border);
    border-radius: 1.15rem;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
  }
  .feature-card {
    background: rgba(15, 30, 106, 0.58);
    border: 1px solid var(--jgl-border);
    border-radius: 1.15rem;
    transition: transform 0.2s ease, border-color 0.2s ease;
  }
  .feature-card:hover {
    transform: translateY(-4px);
    border-color: var(--jgl-gold);
  }
  .icon-pill {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    background: rgba(247, 190, 0, 0.14);
    border: 1px solid rgba(247, 190, 0, 0.3);
    color: var(--jgl-gold);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
  }
  .btn-jgl-gold {
    background: var(--jgl-gold);
    color: var(--jgl-navy);
    font-weight: 700;
    border: none;
  }
  .btn-jgl-gold:hover { background: var(--jgl-gold-hover); color: var(--jgl-navy); }
  .btn-jgl-outline {
    border: 1px solid var(--jgl-border);
    color: var(--jgl-gold);
    font-weight: 600;
  }
  .btn-jgl-outline:hover {
    background: rgba(247, 190, 0, 0.12);
    border-color: var(--jgl-gold);
    color: var(--jgl-gold);
  }
</style>
@endpush

@section('content')
<div class="container py-5" style="max-width: 1020px;">
  <header class="text-center mb-5">
    <span class="badge rounded-pill px-3 py-2 text-uppercase fw-semibold brand-eyebrow mb-3">
      Sistema de Homenaje Digital
    </span>
    <h1 class="display-4 fw-bold mb-2" style="font-family: 'PT Serif', serif; color: var(--jgl-gold);">
      Recuerdo Eterno
    </h1>
    <p class="mx-auto mb-0" style="max-width: 620px; color: var(--jgl-silver); font-size: 0.95rem;">
      Plataforma interactiva para salas de velación: proyecta fotografías y condolencias en tiempo real en la pantalla de recepción y permite que familiares y amigos participen desde su celular.
    </p>
  </header>

  <div class="memorial-card p-4 mb-4">
    <div class="row align-items-center g-4">
      <div class="col-md-7">
        <div class="text-uppercase fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.14em; color: var(--jgl-gold);">
          <i class="bi bi-broadcast me-1"></i> Homenaje Activo
        </div>
        <h2 class="h2 mb-1" style="font-family: 'PT Serif', serif; color: var(--jgl-cream);">
          {{ $memorial->full_name }}
        </h2>
        <p class="mb-0" style="color: var(--jgl-silver); font-size: 0.88rem;">
          {{ $memorial->birth_year }} - {{ $memorial->death_year }} · {{ $memorial->funeral_home_name }} ·
          {{ $memorial->visiblePhotos->count() }} fotos · {{ $memorial->visibleCondolences->count() }} condolencias
        </p>
      </div>
      <div class="col-md-5">
        <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: rgba(7, 12, 34, 0.5); border: 1px solid rgba(255,255,255,0.08);">
          <img
            src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data={{ urlencode($mobileUrl) }}"
            alt="Código QR"
            class="rounded bg-white p-1 flex-shrink-0"
            style="width: 88px; height: 88px;"
          />
          <div style="min-width: 0; flex: 1;">
            <div class="fw-semibold text-white small mb-1">Escanea para participar</div>
            <div style="color: var(--jgl-silver); font-size: 0.74rem; overflow-wrap: anywhere;">
              {{ $mobileUrl }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-md-4">
      <div class="feature-card p-4 h-100 d-flex flex-column">
        <div class="icon-pill mb-3"><i class="bi bi-tv"></i></div>
        <h3 class="h5 fw-bold text-white mb-2">Pantalla de Recepción</h3>
        <p class="small flex-grow-1 mb-4" style="color: var(--jgl-silver); line-height: 1.6;">
          Vista vertical 9:16 para televisores de sala: fecha y hora, carrusel de fotos, línea de tiempo, código QR y condolencias en tiempo real.
        </p>
        <a href="{{ route('memorial.pantalla', ['slug' => $memorial->slug]) }}" class="btn btn-jgl-gold w-100 py-2 rounded-3">
          <i class="bi bi-play-circle me-1"></i> Abrir Pantalla TV
        </a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="feature-card p-4 h-100 d-flex flex-column">
        <div class="icon-pill mb-3"><i class="bi bi-qr-code-scan"></i></div>
        <h3 class="h5 fw-bold text-white mb-2">Experiencia Móvil (QR)</h3>
        <p class="small flex-grow-1 mb-4" style="color: var(--jgl-silver); line-height: 1.6;">
          Flujo para invitados al escanear el QR: bienvenida deslizable, subir fotografías, expresar condolencias y ver el homenaje completo.
        </p>
        <a href="{{ route('memorial.movil', ['slug' => $memorial->slug]) }}" class="btn btn-jgl-outline w-100 py-2 rounded-3">
          <i class="bi bi-phone me-1"></i> Abrir Vista Móvil
        </a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="feature-card p-4 h-100 d-flex flex-column">
        <div class="icon-pill mb-3"><i class="bi bi-sliders"></i></div>
        <h3 class="h5 fw-bold text-white mb-2">Administración</h3>
        <p class="small flex-grow-1 mb-4" style="color: var(--jgl-silver); line-height: 1.6;">
          Edita los datos del homenaje, personaliza la funeraria, crea nuevos memoriales y modera las fotos o mensajes recibidos.
        </p>
        <a href="{{ route('admin.index', ['slug' => $memorial->slug]) }}" class="btn btn-jgl-outline w-100 py-2 rounded-3">
          <i class="bi bi-gear me-1"></i> Ir al Panel Admin
        </a>
      </div>
    </div>
  </div>
</div>
@endsection
