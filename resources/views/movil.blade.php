@extends('layouts.app')

@section('title', $memorial->full_name . ' — Homenaje')

@push('styles')
<style>
  body {
    font-family: 'Montserrat', sans-serif;
    background: var(--jgl-alabaster);
    color: var(--jgl-ink);
    min-height: 100vh;
  }

  .hub-wrapper {
    max-width: 668px;
    margin: 0 auto;
    background: var(--jgl-alabaster);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    position: relative;
    overflow-x: hidden;
  }

  .polaroid-deco {
    position: absolute;
    width: 145px;
    height: 165px;
    background: #ffffff;
    padding: 8px 8px 26px;
    box-shadow: 0 6px 24px rgba(19, 35, 104, 0.12);
    pointer-events: none;
    opacity: 0.45;
    z-index: 0;
  }
  .polaroid-deco .p-img { width: 100%; height: 100%; }
  .polaroid-deco.tl { top: 10px; left: -38px; transform: rotate(-10deg); }
  .polaroid-deco.tl .p-img { background: linear-gradient(135deg, #30408A 0%, #9ca3af 60%, #e5e7eb 100%); }
  .polaroid-deco.tr { top: 14px; right: -36px; transform: rotate(9deg); }
  .polaroid-deco.tr .p-img { background: linear-gradient(160deg, #93c5fd 0%, #E0D9CA 55%, #C9CFEA 100%); }
  .polaroid-deco.bl { bottom: -24px; left: -26px; transform: rotate(6deg); }
  .polaroid-deco.bl .p-img { background: linear-gradient(145deg, #C9CFEA 0%, #E0D9CA 60%, #a8a29e 100%); }
  .polaroid-deco.br { bottom: -20px; right: -28px; transform: rotate(-7deg); }
  .polaroid-deco.br .p-img { background: linear-gradient(145deg, #d9e4cc 0%, #F0EDE8 60%, #cbd5c0 100%); }

  .hub-name {
    font-family: 'Abril Fatface', Georgia, serif;
    font-size: clamp(32px, 6.5vw, 44px);
    color: var(--jgl-navy);
    line-height: 1.05;
    max-width: 340px;
    margin: 0 auto 10px;
  }

  .action-bar {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    background: #ffffff;
    padding: 24px 8px;
    box-shadow: 0 2px 18px rgba(19, 35, 104, 0.08);
    position: relative;
    z-index: 3;
  }

  .action-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 10px;
    background: transparent;
    border: none;
    cursor: pointer;
    position: relative;
  }

  .action-item:not(:last-child)::after {
    content: '';
    position: absolute;
    right: 0;
    top: 10%;
    height: 80%;
    width: 1px;
    background: var(--jgl-border-light);
  }

  .action-item i {
    font-size: 2.3rem;
    color: var(--jgl-navy);
    line-height: 1;
  }

  .action-item span {
    font-size: 11.5px;
    font-weight: 800;
    text-transform: uppercase;
    line-height: 1.25;
    color: var(--jgl-ink);
  }

  .btn-ver-homenaje {
    border: 1.5px solid var(--jgl-navy);
    background: #ffffff;
    color: var(--jgl-navy);
    font-weight: 700;
    border-radius: 10px;
  }
  .btn-ver-homenaje:hover {
    background: var(--jgl-navy);
    color: var(--jgl-gold);
  }
</style>
@endpush

@section('content')
<main class="hub-wrapper">
  @if(session('toast'))
    <div class="alert alert-warning alert-dismissible fade show m-3 border-0 fw-semibold" style="background: var(--jgl-gold); color: var(--jgl-navy); z-index: 10;" role="alert">
      <i class="bi bi-check-circle-fill me-1"></i> {{ session('toast') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  <div class="position-relative overflow-hidden pb-3">
    <div class="polaroid-deco tl"><div class="p-img"></div></div>
    <div class="polaroid-deco tr"><div class="p-img"></div></div>

    <div class="position-relative" style="z-index: 2;">
      <div class="d-flex justify-content-between align-items-center px-3 pt-3 pb-1">
        <a href="{{ route('portal') }}" class="btn btn-sm btn-link text-dark text-decoration-none">
          <i class="bi bi-arrow-left fs-5"></i>
        </a>
        <div class="text-center">
          <i class="bi bi-fire d-block" style="color: var(--jgl-gold);"></i>
          <span style="font-family: 'PT Serif', serif; font-size: 11px; letter-spacing: 0.14em; text-transform: uppercase; color: var(--jgl-navy); font-weight: 700;">
            {{ $memorial->funeral_home_name }}
          </span>
        </div>
        <a href="{{ route('memorial.pantalla', ['slug' => $memorial->slug]) }}" class="btn btn-sm btn-link text-dark text-decoration-none" title="Pantalla TV">
          <i class="bi bi-tv fs-5"></i>
        </a>
      </div>

      <section class="text-center px-3 pt-2 pb-3">
        <div style="font-family: 'Abril Fatface', serif; font-size: 16px; color: var(--jgl-bronze);">In memoriam</div>
        <h1 class="hub-name">{{ $memorial->full_name }}</h1>
        <h2 style="font-family: 'Abril Fatface', serif; font-size: 24px; color: var(--jgl-bronze); font-weight: 400;">
          {{ $memorial->birth_year }} - {{ $memorial->death_year }}
        </h2>
      </section>
    </div>
  </div>

  <section class="action-bar">
    <button class="action-item" data-bs-toggle="modal" data-bs-target="#shareModal">
      <i class="bi bi-whatsapp"></i>
      <span>Notificar a<br/>Familiares</span>
    </button>

    <button class="action-item" data-bs-toggle="modal" data-bs-target="#photoModal">
      <i class="bi bi-camera"></i>
      <span>Compartir<br/>Fotos</span>
    </button>

    <button class="action-item" data-bs-toggle="modal" data-bs-target="#condolenceModal">
      <i class="bi bi-pen"></i>
      <span>Expresar<br/>Condolencia</span>
    </button>
  </section>

  <div class="position-relative overflow-hidden mt-auto pb-5 flex-grow-1">
    <div class="polaroid-deco bl"><div class="p-img"></div></div>
    <div class="polaroid-deco br"><div class="p-img"></div></div>

    <div class="position-relative text-center px-3 pt-4" style="z-index: 2;">
      <button class="btn btn-ver-homenaje px-4 py-2 mb-3" data-bs-toggle="collapse" data-bs-target="#galleryCollapse">
        <i class="bi bi-tv me-2"></i> Ver homenaje
      </button>

      <div class="d-flex flex-column align-items-center gap-2 small fw-semibold" style="color: var(--jgl-ink);">
        <div><i class="bi bi-person me-1"></i> {{ $participants }} Participantes</div>
        <div><i class="bi bi-eye me-1"></i> <span id="visitsCount">{{ $memorial->visits }}</span> Visitas</div>
      </div>

      <!-- Gallery Collapse -->
      <div class="collapse mt-4 text-start" id="galleryCollapse">
        <ul class="nav nav-pills nav-fill mb-3 bg-white p-1 rounded-3 shadow-sm">
          <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tabPhotos">
              Fotografías ({{ $memorial->visiblePhotos->count() }})
            </button>
          </li>
          <li class="nav-item">
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabCondolences">
              Condolencias ({{ $memorial->visibleCondolences->count() }})
            </button>
          </li>
        </ul>

        <div class="tab-content">
          <div class="tab-pane fade show active" id="tabPhotos">
            <div class="row g-2">
              @foreach($memorial->visiblePhotos as $photo)
                <div class="col-6">
                  <div class="card border-0 shadow-sm overflow-hidden">
                    <img src="{{ $photo->url }}" class="card-img-top" style="aspect-ratio: 1/1; object-fit: cover;" alt="Recuerdo" />
                    <div class="card-body p-2">
                      <div class="fw-bold small">{{ $photo->author_name }}</div>
                      <div class="text-muted" style="font-size: 11px;">{{ $photo->caption ?: $photo->relationship }}</div>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>

          <div class="tab-pane fade" id="tabCondolences">
            <div class="d-flex flex-column gap-2">
              @foreach($memorial->visibleCondolences as $cond)
                <div class="card border-0 shadow-sm p-3" style="border-left: 3px solid var(--jgl-navy) !important;">
                  <p class="small mb-2">“{{ $cond->message }}”</p>
                  <div class="small text-muted">
                    <strong class="text-dark">{{ $cond->author_name }}</strong>
                    {{ $cond->relationship ? '· ' . $cond->relationship : '' }}
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<!-- Modal Compartir -->
<div class="modal fade" id="shareModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <div class="modal-header border-0">
        <h5 class="modal-title" style="font-family: 'Abril Fatface', serif; color: var(--jgl-navy);">Compartir Homenaje</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body d-grid gap-2">
        <a href="https://wa.me/?text={{ urlencode('Participa en el homenaje a ' . $memorial->full_name . ': ' . $mobileUrl) }}" target="_blank" class="btn btn-success rounded-pill fw-bold">WHATSAPP</a>
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($mobileUrl) }}" target="_blank" class="btn btn-primary rounded-pill fw-bold">FACEBOOK</a>
        <button onclick="navigator.clipboard.writeText('{{ $mobileUrl }}')" class="btn btn-dark rounded-pill fw-bold">COPIAR ENLACE</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Subir Fotos -->
<div class="modal fade" id="photoModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="POST" action="{{ route('memorial.photos.store', ['memorial' => $memorial->slug]) }}" enctype="multipart/form-data">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title" style="font-family: 'Abril Fatface', serif; color: var(--jgl-navy);">Compartir Fotografías</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label fw-bold small">Tu Nombre *</label>
          <input name="author_name" class="form-control" required placeholder="Ej. María González" />
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold small">Parentesco (opcional)</label>
          <input name="relationship" class="form-control" placeholder="Ej. Sobrina, Amigo..." />
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold small">Fotografías *</label>
          <input type="file" name="photos[]" class="form-control" accept="image/*" multiple required />
        </div>
        <div class="mb-2">
          <label class="form-label fw-bold small">Descripción breve (opcional)</label>
          <input name="caption" class="form-control" placeholder="Ej. En familia..." />
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn w-100 fw-bold" style="background: var(--jgl-navy); color: var(--jgl-gold);">Subir Fotografías</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Condolencia -->
<div class="modal fade" id="condolenceModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="POST" action="{{ route('memorial.condolences.store', ['memorial' => $memorial->slug]) }}">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title" style="font-family: 'Abril Fatface', serif; color: var(--jgl-navy);">Expresar Condolencia</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label fw-bold small">Tu Nombre *</label>
          <input name="author_name" class="form-control" required placeholder="Ej. María González" />
        </div>
        <div class="mb-3">
          <label class="form-label fw-bold small">Parentesco (opcional)</label>
          <input name="relationship" class="form-control" placeholder="Ej. Sobrina, Amigo..." />
        </div>
        <div class="mb-2">
          <label class="form-label fw-bold small">Tu Mensaje o Recuerdo *</label>
          <textarea name="message" class="form-control" rows="4" required placeholder="Escribe unas palabras para la familia..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn w-100 fw-bold" style="background: var(--jgl-navy); color: var(--jgl-gold);">Enviar Condolencia</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  if (!sessionStorage.getItem('visited_{{ $memorial->slug }}')) {
    sessionStorage.setItem('visited_{{ $memorial->slug }}', '1');
    fetch('{{ route('memorial.visit', ['memorial' => $memorial->slug]) }}', {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
    }).then(r => r.json()).then(d => {
      if (d.visits) document.getElementById('visitsCount').textContent = d.visits;
    }).catch(() => {});
  }
</script>
@endpush
