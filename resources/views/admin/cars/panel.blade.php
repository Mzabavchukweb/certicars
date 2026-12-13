@php
    $user = auth()->user();
    $initials = collect(preg_split('/\s+/', trim((string) $user?->name)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $asset = fn (string $path) => asset($path) . '?v=' . filemtime(public_path($path));
@endphp
<!doctype html>
<html lang="pl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="theme-color" content="#f5f7fa">
<meta name="robots" content="noindex,nofollow">
<meta name="car-map" content="{{ $asset('img/panel/car-map.webp') }}">
<title>{{ $car ? 'Edytuj samochód' : 'Dodaj samochód' }} · CertiCars</title>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link rel="preload" href="{{ asset('fonts/panel/plus-jakarta-sans-400.ttf') }}" as="font" type="font/ttf" crossorigin>
<link rel="stylesheet" href="{{ $asset('admin/car-panel.css') }}">
</head>
<body>
<a class="skip" href="#content">Przejdź do formularza</a>
<header class="masthead">
  <div class="frame masthead-inner">
    <div class="brand-area"><a class="brand" href="{{ route('admin.dashboard') }}" aria-label="CertiCars — panel"><svg class="brand-badge" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z" fill="#0066ff"/>
                    <path d="M9 12l2 2 4-4" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg><span>Certi<span>Cars</span></span></a><span class="brand-context">Panel sprzedawcy</span></div>
    <nav class="head-tools" aria-label="Samochody">
<button class="btn quiet" data-action="drafts"><span data-icon="folder"></span><span>Moje auta</span></button>
<button class="btn outline" data-action="new" aria-label="Dodaj nowe auto"><span data-icon="plus"></span><span>Nowe auto</span></button>
<span class="avatar" aria-label="{{ $user?->name }}">{{ $initials }}</span></nav></div></header>
<main class="frame workspace" id="content" tabindex="-1">
  <header class="pagebar">
    <div class="heading"><h1 id="page-title">{{ $car ? 'Edytuj samochód' : 'Dodaj samochód' }}</h1><button id="save-status" class="save-indicator" data-action="save"></button><span class="visually-hidden" id="save-announcement" role="status"></span></div>
    <div class="actions"><button class="btn primary" data-action="save"><span data-icon="save"></span><span id="save-main-label">Zapisz szkic</span></button></div>
  </header>
<section id="cc-type" class="cc-type-panel" aria-label="Rodzaj ogłoszenia"></section>
      <section class="transfer" id="transfer">
        <div class="transfer-head"><h2>Import z <span class="oto">OTO<span>MOTO</span></span></h2><button class="text-btn" data-action="import"><span data-icon="paste"></span>Wklej treść</button></div>
        <div class="import-line"><label class="link-field"><span class="visually-hidden">Link do ogłoszenia OTOMOTO</span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7.1-7.1l-1.7 1.7M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7.1 7.1l1.7-1.7"/></svg><input type="url" id="oto-url" class="control" autocomplete="off" placeholder="Wklej link do ogłoszenia"></label><button class="btn primary" id="fetch-oto" data-action="fetch-oto"><span data-icon="download"></span>Pobierz dane</button></div>
        <p id="import-status" role="status" hidden></p>
      </section>
<div class="cc-layout"><aside class="cc-nav"><div class="cc-overline">SEKCJE OGŁOSZENIA</div><nav id="step-nav" aria-label="Sekcje ogłoszenia"></nav><div class="cc-nav-foot"><div class="cc-progress-head"><strong>Kompletność ogłoszenia</strong><strong id="cc-progress-value">0%</strong></div><div class="cc-progress-track" role="progressbar" aria-label="Kompletność ogłoszenia" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><div id="cc-progress-bar"></div></div><small>Wskaźnik orientacyjny. Nie wszystkie pola są wymagane.</small></div></aside><section class="editor">
<label class="mobile-nav"><span class="visually-hidden">Sekcja ogłoszenia</span><select class="control" id="jump"></select></label>
<header class="cc-editor-head"><div class="cc-overline">EDYCJA OGŁOSZENIA</div><h2 id="cc-section-title"></h2></header><div id="step-content" tabindex="-1"></div>
<div class="tab-foot">
<div><button id="prev-tab" class="btn quiet" data-action="previous">Wstecz</button><button class="btn outline" id="cc-final-save" data-action="save" hidden>Zapisz szkic</button><button class="btn primary" id="next-tab"></button></div></div>
</section><aside class="cc-live"><div class="cc-live-head"><strong>Podgląd na żywo</strong><span class="cc-live-dot">●</span></div><div id="cc-preview"></div></aside></div><p class="local-caption">Zdjęcia i filmy wysyłają się na serwer od razu po dodaniu. Pozostałe dane zapisują się po kliknięciu „Zapisz szkic” lub „Opublikuj ogłoszenie”.</p>
</main>
<dialog id="dialog" aria-labelledby="dialog-title"><div class="dialog-head"><div><span class="eyebrow" id="dialog-eyebrow">CERTICARS</span><h2 id="dialog-title"></h2></div><button class="icon-btn" data-action="close-dialog" aria-label="Zamknij okno"><span data-icon="x"></span></button></div><div id="dialog-body"></div><div id="dialog-footer"></div></dialog>

<div class="toast" id="toast" role="status" aria-live="polite"></div>
<script type="application/json" id="panel-data">@json($panel)</script>
<script src="{{ $asset('admin/car-panel.js') }}"></script>
</body>
</html>
