@props(['memorial'])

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
