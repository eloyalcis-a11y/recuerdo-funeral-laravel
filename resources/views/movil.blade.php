@extends('layouts.app')

@section('title', $memorial->full_name . ' — Homenaje')
@section('body_class', 'theme-alabaster')

@section('content')
<!-- 1. ONBOARDING CAROUSEL -->
<section id="onboardingScreen" class="onboarding-screen">
  <div class="font-editorial fst-italic fs-3" style="color: var(--jgl-gold);">
    {{ $memorial->brand_name }}
  </div>

  <div class="onboarding-slider-wrap">
    <div class="onboarding-track" id="sliderTrack">
      <div class="onboarding-slide">
        <div class="onboarding-icon"><i class="bi bi-heart"></i></div>
        <h2 class="font-display fw-normal" style="color: var(--jgl-gold); font-size: clamp(24px, 5vw, 32px);">
          Sentimos mucho la pérdida de {{ $memorial->short_name ?: $memorial->full_name }}.
        </h2>
        <p class="small mx-auto mb-1" style="color: var(--jgl-silver); max-width: 380px; line-height: 1.65;">
          Queremos ayudarte a que su recuerdo esté muy presente en este momento, de un modo muy especial.
        </p>
        <button type="button" class="btn btn-link text-decoration-none fw-bold small text-uppercase" style="color: var(--jgl-gold); letter-spacing: 0.08em;" onclick="goToSlide(1)">
          Desliza <i class="bi bi-arrow-right ms-1"></i>
        </button>
      </div>

      <div class="onboarding-slide">
        <div class="onboarding-icon"><i class="bi bi-images"></i></div>
        <h2 class="font-display fw-normal" style="color: var(--jgl-gold); font-size: clamp(24px, 5vw, 32px);">
          Al recordar, revivimos.
        </h2>
        <p class="small mx-auto mb-1" style="color: var(--jgl-silver); max-width: 380px; line-height: 1.65;">
          Las fotografías y mensajes nos permiten viajar a los momentos vividos y mantener vivo su legado junto a quienes lo amaron.
        </p>
        <button type="button" class="btn btn-link text-decoration-none fw-bold small text-uppercase" style="color: var(--jgl-gold); letter-spacing: 0.08em;" onclick="goToSlide(2)">
          Desliza <i class="bi bi-arrow-right ms-1"></i>
        </button>
      </div>

      <div class="onboarding-slide">
        <div class="onboarding-icon"><i class="bi bi-cloud-arrow-up"></i></div>
        <h2 class="font-display fw-normal" style="color: var(--jgl-gold); font-size: clamp(24px, 5vw, 32px);">
          Comparte su recuerdo.
        </h2>
        <p class="small mx-auto mb-2" style="color: var(--jgl-silver); max-width: 380px; line-height: 1.65;">
          Sube fotografías desde tu celular o escribe una condolencia para que aparezcan en la pantalla de recepción.
        </p>
        <button type="button" class="btn btn-jgl-gold rounded-pill px-4 py-2 text-uppercase" style="letter-spacing: 0.08em;" onclick="enterHub()">
          Comenzar
        </button>
      </div>
    </div>

    <div class="onboarding-dots">
      <span class="onboarding-dot active" onclick="goToSlide(0)"></span>
      <span class="onboarding-dot" onclick="goToSlide(1)"></span>
      <span class="onboarding-dot" onclick="goToSlide(2)"></span>
    </div>
  </div>

  <div class="small" style="color: var(--jgl-silver); opacity: 0.75;">{{ $memorial->funeral_home_name }}</div>
</section>

<!-- 2. MEMORIAL HUB -->
<main id="hubScreen" class="hub-wrapper d-none">
  <x-toast-alert />

  <div class="position-relative overflow-hidden pb-3">
    <div class="polaroid-deco tl"><div class="p-img"></div></div>
    <div class="polaroid-deco tr"><div class="p-img"></div></div>

    <div class="position-relative" style="z-index: 2;">
      <div class="d-flex justify-content-between align-items-center px-3 pt-3 pb-1">
        <button type="button" class="btn btn-sm btn-link text-dark text-decoration-none" onclick="showOnboarding()" title="Volver">
          <i class="bi bi-arrow-left fs-5"></i>
        </button>
        <div class="text-center">
          <i class="bi bi-fire d-block" style="color: var(--jgl-gold);"></i>
          <span class="font-editorial text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.14em; color: var(--jgl-navy);">
            {{ $memorial->funeral_home_name }}
          </span>
        </div>
        <a href="{{ route('memorial.pantalla', ['slug' => $memorial->slug]) }}" class="btn btn-sm btn-link text-dark text-decoration-none" title="Pantalla TV">
          <i class="bi bi-tv fs-5"></i>
        </a>
      </div>

      <section class="text-center px-3 pt-2 pb-3">
        <div class="font-display" style="font-size: 16px; color: var(--jgl-bronze);">In memoriam</div>
        <h1 class="hub-name">{{ $memorial->full_name }}</h1>
        <h2 class="font-display fw-normal" style="font-size: 24px; color: var(--jgl-bronze);">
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

<div class="modal fade" id="shareModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <div class="modal-header border-0">
        <h5 class="modal-title font-display" style="color: var(--jgl-navy);">Compartir Homenaje</h5>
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

<div class="modal fade" id="photoModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="POST" action="{{ route('memorial.photos.store', ['memorial' => $memorial->slug]) }}" enctype="multipart/form-data">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title font-display" style="color: var(--jgl-navy);">Compartir Fotografías</h5>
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
        <button type="submit" class="btn btn-jgl-navy w-100">Subir Fotografías</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="condolenceModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" method="POST" action="{{ route('memorial.condolences.store', ['memorial' => $memorial->slug]) }}">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title font-display" style="color: var(--jgl-navy);">Expresar Condolencia</h5>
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
        <button type="submit" class="btn btn-jgl-navy w-100">Enviar Condolencia</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function goToSlide(idx) {
    document.getElementById('sliderTrack').style.transform = `translateX(-${idx * 100}%)`;
    document.querySelectorAll('.onboarding-dot').forEach((d, i) => d.classList.toggle('active', i === idx));
  }

  function enterHub() {
    sessionStorage.setItem('onboarded_{{ $memorial->slug }}', '1');
    document.getElementById('onboardingScreen').classList.add('d-none');
    document.getElementById('hubScreen').classList.remove('d-none');
  }

  function showOnboarding() {
    document.getElementById('hubScreen').classList.add('d-none');
    document.getElementById('onboardingScreen').classList.remove('d-none');
    goToSlide(0);
  }

  if (sessionStorage.getItem('onboarded_{{ $memorial->slug }}') === '1' || @json(session('toast') !== null)) {
    enterHub();
  }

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
