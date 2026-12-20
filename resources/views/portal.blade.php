@extends('layouts.app')

@section('title', 'Recuerdo Eterno — Portal de Homenajes')
@section('body_class', 'theme-navy')

@section('content')
<div class="container py-5" style="max-width: 1040px;">
  <div class="row align-items-center g-5 mb-5">
    <div class="col-lg-7">
      <span class="brand-eyebrow mb-3">Sistema de Homenaje Digital</span>
      <h1 class="display-4 fw-bold font-editorial mb-3" style="color: var(--jgl-gold);">
        {{ $memorial->brand_name }}
      </h1>
      <p class="mb-4" style="color: var(--jgl-silver); font-size: 0.98rem; line-height: 1.7;">
        Plataforma para salas de velación: proyecta fotografías y condolencias en tiempo real en la pantalla de recepción y permite que familiares y amigos participen desde su celular.
      </p>

      <div class="panel-card p-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
          <div>
            <div class="text-uppercase fw-bold mb-1" style="font-size: 0.72rem; letter-spacing: 0.14em; color: var(--jgl-gold);">
              <i class="bi bi-broadcast me-1"></i> Homenaje Activo
            </div>
            <h2 class="h3 font-editorial mb-1" style="color: var(--jgl-cream);">{{ $memorial->full_name }}</h2>
            <p class="mb-0 small" style="color: var(--jgl-silver);">
              {{ $memorial->birth_year }} - {{ $memorial->death_year }} · {{ $memorial->funeral_home_name }} ·
              {{ $memorial->visiblePhotos->count() }} fotos · {{ $memorial->visibleCondolences->count() }} condolencias
            </p>
          </div>
          <div class="d-flex align-items-center gap-3 p-2 rounded-3" style="background: rgba(7, 12, 34, 0.55); border: 1px solid rgba(255,255,255,0.08);">
            <img src="{{ $qrDataUri }}" alt="Código QR" class="rounded bg-white p-1 flex-shrink-0" style="width: 84px; height: 84px;" />
            <div style="min-width: 0; max-width: 170px;">
              <div class="fw-semibold text-white small mb-1">Escanea para participar</div>
              <div class="qr-url-wrap">{{ $mobileUrl }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-5 d-flex flex-column gap-3">
      <a href="{{ route('memorial.pantalla', ['slug' => $memorial->slug]) }}" class="portal-nav-link">
        <div class="d-flex align-items-center gap-3">
          <div class="icon-pill"><i class="bi bi-tv"></i></div>
          <div>
            <div class="fw-bold text-white">Pantalla de Recepción (TV)</div>
            <div class="small" style="color: var(--jgl-silver);">Vista vertical 9:16 para sala</div>
          </div>
        </div>
        <i class="bi bi-arrow-right fs-5" style="color: var(--jgl-gold);"></i>
      </a>

      <a href="{{ route('memorial.movil', ['slug' => $memorial->slug]) }}" class="portal-nav-link">
        <div class="d-flex align-items-center gap-3">
          <div class="icon-pill"><i class="bi bi-qr-code-scan"></i></div>
          <div>
            <div class="fw-bold text-white">Experiencia Móvil (QR)</div>
            <div class="small" style="color: var(--jgl-silver);">Subir fotos y condolencias</div>
          </div>
        </div>
        <i class="bi bi-arrow-right fs-5" style="color: var(--jgl-gold);"></i>
      </a>

      <a href="{{ route('admin.index', ['slug' => $memorial->slug]) }}" class="portal-nav-link">
        <div class="d-flex align-items-center gap-3">
          <div class="icon-pill"><i class="bi bi-sliders"></i></div>
          <div>
            <div class="fw-bold text-white">Panel de Administración</div>
            <div class="small" style="color: var(--jgl-silver);">Editar datos y moderar contenido</div>
          </div>
        </div>
        <i class="bi bi-arrow-right fs-5" style="color: var(--jgl-gold);"></i>
      </a>
    </div>
  </div>
</div>
@endsection
