@extends('layouts.app')

@section('title', 'Iniciar Sesión — Recuerdo Eterno')
@section('body_class', 'theme-navy d-flex align-items-center justify-content-center p-3')

@section('content')
<div class="panel-card p-4 p-md-5 w-100" style="max-width: 440px;">
  <div class="text-center mb-4">
    <span class="brand-eyebrow mb-3">Acceso Administrativo</span>
    <h1 class="h3 font-editorial mb-1" style="color: var(--jgl-gold);">Recuerdo Eterno</h1>
    <p class="small mb-0" style="color: var(--jgl-silver);">Ingresa para gestionar homenajes y moderar recuerdos</p>
  </div>

  @if($errors->any())
    <div class="alert alert-danger border-0 small py-2 mb-3">
      {{ $errors->first() }}
    </div>
  @endif

  <form method="POST" action="{{ route('login.attempt') }}" class="admin-form">
    @csrf
    <div class="mb-3">
      <label class="form-label">Correo electrónico</label>
      <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="admin@recuerdoeterno.mx" />
    </div>
    <div class="mb-3">
      <label class="form-label">Contraseña</label>
      <input type="password" name="password" class="form-control" required placeholder="••••••••" />
    </div>
    <div class="form-check mb-4">
      <input class="form-check-input" type="checkbox" name="remember" id="rememberCheck" />
      <label class="form-check-label small" for="rememberCheck" style="color: var(--jgl-silver);">
        Mantener sesión iniciada
      </label>
    </div>
    <button type="submit" class="btn btn-jgl-gold w-100 py-2 mb-3">
      <i class="bi bi-shield-lock me-1"></i> Entrar al Panel
    </button>
    <div class="text-center">
      <a href="{{ route('portal') }}" class="text-decoration-none small" style="color: var(--jgl-silver);">
        <i class="bi bi-arrow-left me-1"></i> Volver al Portal
      </a>
    </div>
  </form>
</div>
@endsection
