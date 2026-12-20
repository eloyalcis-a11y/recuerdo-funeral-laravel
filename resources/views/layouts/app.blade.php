<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Recuerdo Eterno')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Abril+Fatface&family=Montserrat:wght@400;500;600;700;800&family=PT+Serif:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <style>
    :root {
      --jgl-midnight: #070C22;
      --jgl-navy: #132368;
      --jgl-royal: #0F1E6A;
      --jgl-gold: #F7BE00;
      --jgl-gold-hover: #E5B000;
      --jgl-bronze: #B0842A;
      --jgl-cream: #F6EEE1;
      --jgl-alabaster: #F8F6F3;
      --jgl-silver: #C9CFEA;
      --jgl-border: #30408A;
      --jgl-border-light: #E0D9CA;
      --jgl-ink: #2B292D;
    }
  </style>
  @stack('styles')
</head>
<body>
  @yield('content')
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
