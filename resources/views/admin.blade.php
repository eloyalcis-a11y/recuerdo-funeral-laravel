@extends('layouts.app')

@section('title', 'Panel de Administración — Recuerdo Eterno')

@push('styles')
<style>
  body {
    font-family: 'Montserrat', sans-serif;
    background: radial-gradient(circle at top right, var(--jgl-navy) 0%, var(--jgl-midnight) 65%);
    color: var(--jgl-cream);
    min-height: 100vh;
  }
  .panel-card {
    background: rgba(15, 30, 106, 0.72);
    border: 1px solid var(--jgl-border);
    border-radius: 1rem;
  }
  .form-label {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--jgl-silver);
  }
  .form-control, .form-select {
    background: rgba(7, 12, 34, 0.75);
    border-color: var(--jgl-border);
    color: #ffffff;
    font-size: 0.9rem;
  }
  .form-control:focus, .form-select:focus {
    background: rgba(7, 12, 34, 0.95);
    border-color: var(--jgl-gold);
    color: #ffffff;
    box-shadow: 0 0 0 0.2rem rgba(247, 190, 0, 0.2);
  }
  .btn-jgl-gold { background: var(--jgl-gold); color: var(--jgl-navy); font-weight: 700; border: none; }
  .btn-jgl-gold:hover { background: var(--jgl-gold-hover); color: var(--jgl-navy); }
  .btn-jgl-outline { border: 1px solid var(--jgl-border); color: var(--jgl-gold); font-weight: 600; }
  .btn-jgl-outline:hover { background: rgba(247, 190, 0, 0.12); border-color: var(--jgl-gold); color: var(--jgl-gold); }
  .mod-item { background: rgba(7, 12, 34, 0.65); border: 1px solid rgba(48, 64, 138, 0.7); border-radius: 0.75rem; }
  .mod-item.hidden-item { opacity: 0.45; }
  .mod-item img { width: 60px; height: 60px; object-fit: cover; border-radius: 0.5rem; flex-shrink: 0; }
</style>
@endpush

@section('content')
<div class="container py-4" style="max-width: 1140px;">
  @if(session('toast'))
    <div class="alert alert-warning alert-dismissible fade show border-0 fw-semibold" style="background: var(--jgl-gold); color: var(--jgl-navy);" role="alert">
      <i class="bi bi-check-circle-fill me-1"></i> {{ session('toast') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-3 mb-4 border-bottom" style="border-color: var(--jgl-border) !important;">
    <div>
      <a href="{{ route('portal') }}" class="text-decoration-none small d-inline-block mb-1" style="color: var(--jgl-silver);">
        <i class="bi bi-arrow-left me-1"></i> Volver al Portal
      </a>
      <h1 class="h2 mb-0" style="font-family: 'PT Serif', serif; color: var(--jgl-gold);">Panel de Administración</h1>
    </div>

    <div class="d-flex flex-wrap gap-2 align-items-center">
      <select class="form-select form-select-sm" style="width: auto; min-width: 220px;" onchange="window.location.href='/admin/' + this.value">
        @foreach($memorials as $item)
          <option value="{{ $item->slug }}" @selected($item->id === $memorial->id)>
            {{ $item->full_name }}{{ $item->is_default ? ' (Principal)' : '' }}
          </option>
        @endforeach
      </select>
      <button class="btn btn-sm btn-jgl-outline" data-bs-toggle="modal" data-bs-target="#newMemorialModal">
        <i class="bi bi-plus-lg me-1"></i> Nuevo
      </button>
      <a href="{{ route('memorial.pantalla', ['slug' => $memorial->slug]) }}" target="_blank" class="btn btn-sm btn-jgl-gold">
        <i class="bi bi-tv me-1"></i> Pantalla TV
      </a>
      <a href="{{ route('memorial.movil', ['slug' => $memorial->slug]) }}" target="_blank" class="btn btn-sm btn-jgl-outline">
        <i class="bi bi-phone me-1"></i> QR Móvil
      </a>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-7">
      <div class="panel-card p-4">
        <h2 class="h6 text-uppercase fw-bold mb-3" style="color: var(--jgl-gold); letter-spacing: 0.08em;">
          <i class="bi bi-person-vcard me-2"></i>Datos del Homenaje
        </h2>
        <form method="POST" action="{{ route('admin.memorials.update', ['memorial' => $memorial->slug]) }}">
          @csrf
          @method('PUT')
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label">Nombre completo del fallecido</label>
              <input name="full_name" class="form-control" value="{{ old('full_name', $memorial->full_name) }}" required />
            </div>
            <div class="col-md-6">
              <label class="form-label">Nombre corto (bienvenida)</label>
              <input name="short_name" class="form-control" value="{{ old('short_name', $memorial->short_name) }}" />
            </div>
            <div class="col-md-6">
              <label class="form-label">Funeraria / Mausoleo</label>
              <input name="funeral_home_name" class="form-control" value="{{ old('funeral_home_name', $memorial->funeral_home_name) }}" />
            </div>

            <div class="col-md-6">
              <label class="form-label">Año de nacimiento</label>
              <input name="birth_year" class="form-control" value="{{ old('birth_year', $memorial->birth_year) }}" />
            </div>
            <div class="col-md-6">
              <label class="form-label">Año de fallecimiento</label>
              <input name="death_year" class="form-control" value="{{ old('death_year', $memorial->death_year) }}" />
            </div>
            <div class="col-md-6">
              <label class="form-label">Lugar de nacimiento</label>
              <input name="birth_place" class="form-control" value="{{ old('birth_place', $memorial->birth_place) }}" />
            </div>
            <div class="col-md-6">
              <label class="form-label">Fecha de nacimiento</label>
              <input name="birth_date" class="form-control" value="{{ old('birth_date', $memorial->birth_date) }}" />
            </div>

            <div class="col-md-6">
              <label class="form-label">Lugar de fallecimiento</label>
              <input name="death_place" class="form-control" value="{{ old('death_place', $memorial->death_place) }}" />
            </div>
            <div class="col-md-6">
              <label class="form-label">Fecha de fallecimiento</label>
              <input name="death_date" class="form-control" value="{{ old('death_date', $memorial->death_date) }}" />
            </div>
            <div class="col-md-6">
              <label class="form-label">Edad</label>
              <input name="age_text" class="form-control" value="{{ old('age_text', $memorial->age_text) }}" />
            </div>
            <div class="col-md-6">
              <label class="form-label">Marca (pie izquierdo)</label>
              <input name="brand_name" class="form-control" value="{{ old('brand_name', $memorial->brand_name) }}" />
            </div>

            <div class="col-12">
              <label class="form-label">Templo / Capilla</label>
              <input name="service_title" class="form-control" value="{{ old('service_title', $memorial->service_title) }}" />
            </div>
            <div class="col-md-5">
              <label class="form-label">Ciudad del servicio</label>
              <input name="service_city" class="form-control" value="{{ old('service_city', $memorial->service_city) }}" />
            </div>
            <div class="col-md-4">
              <label class="form-label">Fecha del servicio</label>
              <input name="service_date" class="form-control" value="{{ old('service_date', $memorial->service_date) }}" />
            </div>
            <div class="col-md-3">
              <label class="form-label">Hora</label>
              <input name="service_time" class="form-control" value="{{ old('service_time', $memorial->service_time) }}" />
            </div>

            <div class="col-md-4">
              <label class="form-label">Disposición</label>
              <input name="disposition_type" class="form-control" value="{{ old('disposition_type', $memorial->disposition_type) }}" />
            </div>
            <div class="col-md-4">
              <label class="form-label">Lugar</label>
              <input name="disposition_place" class="form-control" value="{{ old('disposition_place', $memorial->disposition_place) }}" />
            </div>
            <div class="col-md-4">
              <label class="form-label">Fecha</label>
              <input name="disposition_date" class="form-control" value="{{ old('disposition_date', $memorial->disposition_date) }}" />
            </div>
          </div>

          <div class="d-flex flex-wrap align-items-center gap-3 mt-4">
            <button type="submit" class="btn btn-jgl-gold px-4">
              <i class="bi bi-check2-circle me-1"></i> Guardar Cambios
            </button>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="is_default" value="1" id="isDefaultCheck" @checked($memorial->is_default) />
              <label class="form-check-label small" for="isDefaultCheck" style="color: var(--jgl-silver);">
                Definir como homenaje principal
              </label>
            </div>
          </div>
        </form>
      </div>
    </div>

    <div class="col-lg-5 d-flex flex-column gap-4">
      <div class="panel-card p-4">
        <h2 class="h6 text-uppercase fw-bold mb-3" style="color: var(--jgl-gold); letter-spacing: 0.08em;">
          <i class="bi bi-qr-code me-2"></i>Código QR para Invitados
        </h2>
        <div class="d-flex align-items-center gap-3">
          <img
            src="https://api.qrserver.com/v1/create-qr-code/?size=280x280&data={{ urlencode($mobileUrl) }}"
            alt="QR"
            class="rounded bg-white p-2"
            style="width: 112px; height: 112px;"
          />
          <div style="min-width: 0; flex: 1;">
            <p class="small mb-2" style="color: var(--jgl-silver); overflow-wrap: anywhere;">{{ $mobileUrl }}</p>
            <a
              href="https://api.qrserver.com/v1/create-qr-code/?size=512x512&data={{ urlencode($mobileUrl) }}"
              target="_blank"
              class="btn btn-sm btn-jgl-gold"
            >
              <i class="bi bi-download me-1"></i> Abrir QR (HD)
            </a>
          </div>
        </div>
      </div>

      <div class="panel-card p-4">
        <h2 class="h6 text-uppercase fw-bold mb-3" style="color: var(--jgl-gold); letter-spacing: 0.08em;">
          <i class="bi bi-images me-2"></i>Fotografías ({{ $memorial->photos->count() }})
        </h2>
        <div class="d-flex flex-column gap-2" style="max-height: 280px; overflow-y: auto;">
          @foreach($memorial->photos as $photo)
            <div class="mod-item p-2 d-flex align-items-start gap-2 {{ $photo->is_visible ? '' : 'hidden-item' }}">
              <img src="{{ $photo->url }}" alt="Foto" />
              <div class="flex-grow-1 small" style="min-width: 0;">
                <strong class="d-block text-white">{{ $photo->author_name }}</strong>
                <span style="color: var(--jgl-silver);">{{ $photo->caption ?: $photo->relationship ?: 'Sin descripción' }}</span>
              </div>
              <div class="d-flex flex-column gap-1">
                <form method="POST" action="{{ route('admin.photos.toggle', $photo) }}">
                  @csrf @method('PATCH')
                  <button class="btn btn-outline-light btn-sm py-0 px-2" style="font-size: 11px;">
                    {{ $photo->is_visible ? 'Ocultar' : 'Mostrar' }}
                  </button>
                </form>
                <form method="POST" action="{{ route('admin.photos.destroy', $photo) }}" onsubmit="return confirm('¿Eliminar esta fotografía?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-outline-danger btn-sm py-0 px-2" style="font-size: 11px;">Eliminar</button>
                </form>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <div class="panel-card p-4">
        <h2 class="h6 text-uppercase fw-bold mb-3" style="color: var(--jgl-gold); letter-spacing: 0.08em;">
          <i class="bi bi-chat-quote me-2"></i>Condolencias ({{ $memorial->condolences->count() }})
        </h2>
        <div class="d-flex flex-column gap-2" style="max-height: 280px; overflow-y: auto;">
          @foreach($memorial->condolences as $cond)
            <div class="mod-item p-2 d-flex align-items-start gap-2 {{ $cond->is_visible ? '' : 'hidden-item' }}">
              <div class="flex-grow-1 small" style="min-width: 0;">
                <strong class="d-block text-white">{{ $cond->author_name }} {{ $cond->relationship ? '(' . $cond->relationship . ')' : '' }}</strong>
                <span style="color: var(--jgl-silver);">“{{ $cond->message }}”</span>
              </div>
              <div class="d-flex flex-column gap-1">
                <form method="POST" action="{{ route('admin.condolences.toggle', $cond) }}">
                  @csrf @method('PATCH')
                  <button class="btn btn-outline-light btn-sm py-0 px-2" style="font-size: 11px;">
                    {{ $cond->is_visible ? 'Ocultar' : 'Mostrar' }}
                  </button>
                </form>
                <form method="POST" action="{{ route('admin.condolences.destroy', $cond) }}" onsubmit="return confirm('¿Eliminar esta condolencia?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-outline-danger btn-sm py-0 px-2" style="font-size: 11px;">Eliminar</button>
                </form>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Nuevo Homenaje -->
<div class="modal fade" id="newMemorialModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content panel-card text-white" method="POST" action="{{ route('admin.memorials.store') }}">
      @csrf
      <div class="modal-header border-secondary">
        <h5 class="modal-title" style="font-family: 'PT Serif', serif; color: var(--jgl-gold);">Nuevo Homenaje</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <label class="form-label">Nombre completo del fallecido</label>
        <input name="full_name" class="form-control" placeholder="Ej. María Fernanda López" required />
      </div>
      <div class="modal-footer border-secondary">
        <button type="button" class="btn btn-jgl-outline" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-jgl-gold">Crear Homenaje</button>
      </div>
    </form>
  </div>
</div>
@endsection
