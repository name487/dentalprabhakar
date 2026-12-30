@props(['title', 'active' => null])
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title }} · {{ config('clinic.name') }}</title>
  <link rel="stylesheet" href="{{ asset('assets/styles.css') }}?v={{ filemtime(public_path('assets/styles.css')) }}">
</head>
<body>
@auth
<header class="top"><div class="wrap">
  <div class="brand"><x-logo /><div><b>{{ config('clinic.name') }}</b><small>{{ collect([config('clinic.doctor'), config('clinic.qualification')])->filter()->implode(' · ') }}</small></div></div>
  <nav class="tabs">
    @foreach (['dashboard' => 'Today', 'visits.create' => 'New visit', 'patients.index' => 'Patients', 'calendar' => 'Calendar', 'catalog.index' => 'Catalog'] as $route => $label)
      <a @class(['on' => $active === $route]) href="{{ route($route) }}">{{ $label }}</a>
    @endforeach
  </nav>
  <form method="post" action="{{ route('logout') }}">@csrf<button class="btn sm ghost">Sign out</button></form>
</div></header>
<main class="wrap"><div class="stack">
  @if (session('status'))
    <div class="alertbar good no-print" role="status">{{ session('status') }}</div>
  @endif
  <x-errors />
  {{ $slot }}
</div></main>
@else
{{ $slot }}
@endauth
</body>
</html>
