@if(session('toast'))
  <div class="alert alert-warning alert-dismissible fade show border-0 fw-semibold mb-3" style="background: var(--jgl-gold); color: var(--jgl-navy); z-index: 10;" role="alert">
    <i class="bi bi-check-circle-fill me-1"></i> {{ session('toast') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
@endif
