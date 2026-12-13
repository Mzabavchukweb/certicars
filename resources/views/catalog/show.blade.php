{{-- Strona ogłoszenia auta: układ, teksty stałe i style 1:1 z projektu klienta (ogloszenie.html).
     Samodzielny dokument (nie layouts.public), bo projekt ma własny nagłówek, stopkę i arkusz.
     Wspólne z resztą serwisu: początek <head>, analityka i baner cookies (layouts/partials).
     Sekcje spoza projektu (stan wizualny, stan techniczny, lakier i opony) pokazują się tylko,
     gdy auto ma te dane, w kartach o wyglądzie z projektu. --}}
@php
    use App\Helpers\CarLabels;
    use App\Helpers\EquipmentCatalog;

    $filled = fn ($v) => $v !== null && $v !== '' && $v !== false;
    $num = fn ($v) => number_format((float) $v, 0, '', ' ');

    $brand = $car->brand?->name;
    $short = trim(($brand ?? '') . ' ' . ($car->model ?? ''));
    $title = $car->title;
    $titleRest = null;
    if ($short !== '' && mb_strlen($title) > mb_strlen($short) && mb_stripos($title, $short) === 0) {
        $titleRest = trim(mb_substr($title, mb_strlen($short)));
    }
    $titleMain = $titleRest ? $short : $title;
    $crumb = $short !== '' ? $short : $title;

    $prodYear = $filled($car->production_year) ? (string) $car->production_year : null;
    if (!$prodYear && $filled($car->first_registration) && preg_match('/(\d{4})/', (string) $car->first_registration, $m)) {
        $prodYear = $m[1];
    }
    $mileage = $filled($car->mileage) ? $num($car->mileage) . ' km' : null;
    $fuel = CarLabels::fuelType($car->fuel_type);
    $gearbox = CarLabels::transmission($car->transmission);
    $body = CarLabels::bodyType($car->body_type ?? $car->category);
    $power = $filled($car->power_hp) ? $car->power_hp . ' KM' : null;
    $priceNum = $car->price ? $num($car->price) : null;
    $priceText = $priceNum ? $priceNum . ' zł' : $car->formatted_price;
    $mapsUrl = (\App\Models\SiteSetting::values()['google_url'] ?? null) ?: 'https://www.google.com/maps/search/?api=1&query=CertiCars%20Lipnik';
    $mail = 'kontakt@certicars.pl';
    $mailto = fn (string $subject) => 'mailto:' . $mail . '?subject=' . rawurlencode($subject);

    // Galeria: zdjęcia auta, a gdy są — zdjęcia stanu (CertiCheck) i dokumentów.
    $photoSets = array_filter([
        'photos'    => ($car->galleryImages->count() ? $car->galleryImages : collect([$car->primaryImage])->filter())
                        ->map(fn ($i) => ['src' => $i->url, 'alt' => $i->alt])->values()->all(),
        'damage'    => $car->has_certicheck ? $car->damageImages->map(fn ($i) => ['src' => $i->url, 'alt' => $i->alt])->values()->all() : [],
        'documents' => $car->documentImages->map(fn ($i) => ['src' => $i->url, 'alt' => $i->alt_text ?: 'Dokument pojazdu'])->values()->all(),
    ]);
    $photos = $photoSets['photos'] ?? [];

    // 360°: zakładki tylko dla stron, które auto ma (gotowe klatki, panorama albo w przygotowaniu).
    $tours = [];
    foreach (['out' => 'exterior', 'in' => 'interior'] as $key => $side) {
        $status = $side === 'exterior' ? $car->exterior360CustomerStatus() : $car->interior360CustomerStatus();
        if ($status === 'missing') continue;
        $frames = $side === 'exterior' ? $car->hasExteriorFrames() : $car->hasInteriorFrames();
        $pano = $side === 'exterior' ? $car->exteriorPano360Image : $car->pano360Image;
        $urls = $frames ? ($side === 'exterior' ? $car->exteriorFrameUrls() : $car->interiorFrameUrls()) : [];
        $tours[$key] = [
            'status' => $status,
            'frames' => $frames,
            'urls'   => $urls,
            'sprites'=> $frames ? $car->frameSprites($side) : null,
            'pano'   => !$frames && $pano ? route('panorama.stream', $pano) : null,
            'thumb'  => $frames ? ($urls[0] ?? null) : $pano?->url,
        ];
    }
    $readyTours = array_filter($tours, fn ($t) => $t['status'] !== 'processing');

    $priceRows = array_filter([
        ['i-spec-mileage', 'Przebieg', $mileage],
        ['i-spec-year', 'Rok produkcji', $prodYear],
        ['i-spec-fuel', 'Paliwo', $fuel],
        ['i-spec-transmission', 'Skrzynia biegów', $gearbox],
        ['i-spec-power', 'Moc', $power],
        ['i-spec-body', 'Nadwozie', $body],
        ['i-spec-seats', 'Liczba miejsc', $filled($car->seats) ? $car->seats : null],
    ], fn ($r) => $filled($r[2]));

    $drive = $filled($car->drivetrain) ? preg_replace('/\s*\([A-Z0-9]{2,4}\)\s*$/', '', trim((string) $car->drivetrain)) : null;
    $dataRows = array_filter([
        ['i-spec-brand', 'Marka', $brand],
        ['i-spec-model', 'Model', $car->model],
        ['i-spec-year', 'Rok produkcji', $prodYear],
        ['i-spec-registration', 'Pierwsza rejestracja', $car->first_registration],
        ['i-spec-fuel', 'Paliwo', $fuel],
        ['i-spec-engine', 'Silnik', $car->engine_version],
        ['i-spec-capacity', 'Pojemność skokowa', $filled($car->engine_capacity) ? $num($car->engine_capacity) . ' cm³' : null],
        ['i-spec-power', 'Moc', $power],
        ['i-spec-transmission', 'Skrzynia biegów', $gearbox],
        ['i-spec-drive', 'Napęd', $drive],
        ['i-spec-body', 'Nadwozie', $body],
        ['i-spec-seats', 'Liczba miejsc', $filled($car->seats) ? $car->seats : null],
        ['i-spec-mileage', 'Przebieg', $mileage],
        ['i-spec-color', 'Kolor nadwozia', $car->color],
        ['i-spec-type', 'Typ samochodu', $car->vehicle_type],
    ], fn ($r) => $filled($r[2]));

    $impFrom = CarLabels::country($car->imported_from) ?? $car->imported_from;
    $bookStatus = CarLabels::status($car->service_book_status) ?? $car->service_book_status;
    $factCards = [
        ['i-clock', 'Historia pojazdu', [
            ['i-spec-country', 'Kraj pochodzenia', CarLabels::country($car->country_registration)],
            ['i-spec-owners', 'Liczba właścicieli', $car->previous_owners === null ? null : ($car->previous_owners == 0 ? 'Pierwszy' : $car->previous_owners)],
            ['i-spec-import', 'Importowany', $car->is_imported || ($filled($car->imported_from) && $impFrom !== 'Polska') ? 'Tak' : 'Nie'],
            ['i-spec-keys', 'Liczba kluczyków', $car->number_of_keys],
        ]],
        ['i-doc', 'Dokumenty i formalności', [
            ['i-spec-invoice', 'Forma sprzedaży', $car->taxation],
            ['i-spec-tax', 'Kupujący nie płaci 2% PCC', $car->pcc_exempt === null ? null : ($car->pcc_exempt ? 'Tak' : 'Nie')],
            ['i-spec-registration-ready', 'Przygotowany do rejestracji', $car->registration_ready === null ? null : ($car->registration_ready ? 'Tak' : 'Nie')],
            ['i-spec-service-book', 'Książka serwisowa', $bookStatus],
        ]],
        // Ogłoszenia sprzed nowego panelu: serwis i spalanie pokazujemy, gdy są wpisane.
        ['i-settings', 'Serwis i przeglądy', [
            ['i-calendar', 'Ostatni serwis', $car->last_service],
            ['i-gauge', 'Przebieg przy serwisie', $filled($car->last_service_mileage) ? $num($car->last_service_mileage) . ' km' : null],
            ['i-calendar', 'Badanie techniczne', $filled($car->de_tech_valid_until) ? 'TÜV · ' . $car->de_tech_valid_until : $car->next_inspection],
            ['i-doc', 'Dokumentacja serwisowa', CarLabels::bool($car->service_documentation)],
        ]],
        ['i-fuel', 'Emisja i spalanie', [
            ['i-world', 'Norma emisji spalin', CarLabels::emissionClass($car->emission_class)],
            ['i-world', 'Emisja CO₂', CarLabels::co2Emission($car->co2_emission)],
            ['i-fuel', 'Średnie zużycie', CarLabels::fuelConsumption($car->fuel_consumption)],
        ]],
    ];
    $factCards = collect($factCards)
        ->map(fn ($c) => [$c[0], $c[1], array_values(array_filter($c[2], fn ($r) => $filled($r[2])))])
        ->filter(fn ($c, $i) => $i === 3 ? count($c[2]) >= 2 : count($c[2]) > 0)
        ->values();

    // Wyposażenie: kafelki z wyróżnionych pozycji, karty kategorii (4 widoczne, reszta po rozwinięciu).
    $spriteFor = [
        'air_manual' => 'i-snow', 'air_auto' => 'i-snow', 'air_auto_2zone' => 'i-snow', 'air_3zone' => 'i-snow', 'air_4zone' => 'i-snow',
        'heated_seats' => 'i-seat', 'heated_rear_seats' => 'i-seat', 'ventilated_seats' => 'i-seat', 'massage_seats' => 'i-seat',
        'electric_seats' => 'i-seat', 'memory_seats' => 'i-seat', 'sport_seats' => 'i-seat', 'comfort_seats' => 'i-seat',
        'leather_upholstery' => 'i-seat', 'alcantara' => 'i-seat',
        'heated_wheel' => 'i-steering', 'leather_multi_wheel' => 'i-steering',
        'usb_aux' => 'i-usb', 'tinted_rear' => 'i-car', 'alu_wheels' => 'i-wheel',
    ];
    $highlights = collect($car->highlighted_equipment ?? [])
        ->map(fn ($k) => ($o = EquipmentCatalog::option($k)) ? ['key' => $k] + $o : null)
        ->filter()->take(6)->values();
    $catSprite = ['safety' => 'i-shield', 'comfort' => 'i-settings', 'exterior' => 'i-car', 'interior' => 'i-seat', 'extra' => 'i-check'];
    $equipGroups = collect(EquipmentCatalog::groupEquipmentForDisplay($car->equipment))
        ->filter(fn ($items, $key) => isset(EquipmentCatalog::CATEGORIES[$key]));
    $equipCount = $equipGroups->flatten()->count();
    $equipHasMore = $equipGroups->contains(fn ($items) => count($items) > 4);
    $hasEquipment = $highlights->isNotEmpty() || $equipCount > 0;

    $paintMeasurements = collect($car->paint_measurements ?? [])->filter(function ($v) {
        $val = is_array($v) ? ($v['value'] ?? $v[0] ?? null) : $v;
        return (int) preg_replace('/[^0-9]/', '', (string) $val) > 0;
    });
    $showPaint = $car->has_certicheck && $paintMeasurements->isNotEmpty();
    $showTires = $car->has_certicheck && $car->tireSets->count() > 0;

    $sections = array_filter([
        'dane-pojazdu' => 'Dane pojazdu',
        'historia'     => $factCards->isNotEmpty() ? 'Historia i dokumenty' : null,
        'opis'         => filled($car->description) ? 'Opis' : null,
        'wyposazenie'  => $hasEquipment ? 'Wyposażenie' : null,
        'widok-360'    => $readyTours ? 'Widok 360°' : null,
    ]);

    $contactFacts = implode(' · ', array_filter([$prodYear, $mileage, $priceNum ? $priceText : null]));
    $carData = [
        'id'       => $car->id,
        'title'    => $title,
        'short'    => $crumb,
        'price'    => (float) ($car->price ?? 0),
        'sets'     => (object) $photoSets,
        'inquiry'  => route('inquiry.store'),
        'csrf'     => csrf_token(),
    ];
@endphp
<!DOCTYPE html>
<html lang="pl">
<head>
@section('meta_title_full', $car->seo_title)
@section('title', $car->title)
@section('description', $car->seo_description)
@section('og_title', $car->seo_title)
@section('og_description', $car->seo_description)
@if($car->primaryImage)
@section('og_image', $car->primaryImage->url)
@endif
@section('og_type', 'product')
@section('viewport', 'width=device-width,initial-scale=1,viewport-fit=cover')
@section('theme_color', '#101f3b')
@if($car->noindex)@section('robots', 'noindex,nofollow')@endif
@include('layouts.partials.head')
@php
    $schema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Vehicle',
        'name' => $car->title,
        'description' => $car->seo_description,
        'url' => url('/samochody/'.$car->slug),
        'brand' => ['@type' => 'Brand', 'name' => $brand],
        'model' => $car->model,
        'vehicleIdentificationNumber' => $car->has_valid_vin ? $car->vin : null,
        'productionDate' => $car->first_registration ?: null,
        'bodyType' => $car->body_type ?? $car->category,
        'color' => $car->color,
        'fuelType' => $car->fuel_type,
        'numberOfDoors' => $car->doors ? (int) $car->doors : null,
        'seatingCapacity' => $car->seats,
        'vehicleTransmission' => $car->transmission,
        'vehicleConfiguration' => $car->transmission_detail,
        'numberOfPreviousOwners' => $car->previous_owners,
        'mileageFromOdometer' => $car->mileage ? ['@type' => 'QuantitativeValue', 'value' => $car->mileage, 'unitCode' => 'KMT'] : null,
        'vehicleEngine' => $car->power_hp ? [
            '@type' => 'EngineSpecification',
            'enginePower' => ['@type' => 'QuantitativeValue', 'value' => $car->power_hp, 'unitText' => 'HP'],
            'engineDisplacement' => $car->engine_capacity ? ['@type' => 'QuantitativeValue', 'value' => $car->engine_capacity, 'unitCode' => 'CMQ'] : null,
            'fuelType' => $car->fuel_type,
        ] : null,
        'dateModified' => $car->updated_at?->toAtomString(),
        'image' => array_column($photos, 'src'),
        'offers' => $car->price ? [
            '@type' => 'Offer',
            'priceCurrency' => $car->currency ?: 'PLN',
            'price' => (float) $car->price,
            'availability' => $car->is_sold ? 'https://schema.org/SoldOut' : 'https://schema.org/InStock',
            'itemCondition' => 'https://schema.org/UsedCondition',
            'url' => url('/samochody/'.$car->slug),
            'seller' => ['@type' => 'AutoDealer', 'name' => 'CertiCars'],
        ] : null,
    ], fn ($v) => $v !== null && $v !== '');
@endphp
{{-- JSON_HEX_TAG: "</script>" wpisany w panelu nie wyjdzie poza blok skryptu. --}}
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT) !!}</script>
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Strona główna', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Oferta samochodów', 'item' => url('/samochody')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $car->title, 'item' => url('/samochody/'.$car->slug)],
    ],
], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
<link rel="preload" as="font" type="font/woff2" href="/fonts/ogloszenie/plus-jakarta-sans-400.woff2" crossorigin>
<link rel="preload" as="font" type="font/woff2" href="/fonts/ogloszenie/plus-jakarta-sans-700.woff2" crossorigin>
<link rel="stylesheet" href="{{ asset('css/ogloszenie.css') }}?v={{ filemtime(public_path('css/ogloszenie.css')) }}">
<link rel="stylesheet" href="{{ asset('css/ogloszenie-stan.css') }}?v={{ filemtime(public_path('css/ogloszenie-stan.css')) }}">
<script src="https://unpkg.com/lucide@1.47.0/dist/umd/lucide.min.js" defer></script>
</head>
<body>
<a class="skip" href="#main">Przejdź do treści</a>
@include('catalog.partials.ikony')
<div class="topbar" data-page-root><div class="container topbar-inner"><div class="toplinks"><a href="tel:+48515440623"><svg class="ico" aria-hidden="true"><use href="#i-phone"/></svg>+48 515 440 623</a><a href="mailto:{{ $mail }}"><svg class="ico" aria-hidden="true"><use href="#i-mail"/></svg>{{ $mail }}</a></div><div class="toplinks"><span>Pn–Pt 9:00–18:00</span><span>Sb–Nd 10:00–15:00</span><a href="{{ $mapsUrl }}" target="_blank" rel="noopener"><svg class="ico" aria-hidden="true"><use href="#i-pin"/></svg>Lipnik k. Stargardu</a></div></div></div>
<header class="navshell" data-page-root><div class="container nav"><a class="brand" href="{{ route('home') }}" aria-label="CertiCars — strona główna"><span class="brand-lockup"><svg class="brand-badge" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z" fill="#0066ff"/>
                    <path d="M9 12l2 2 4-4" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg><span class="brand-wordmark">Certi<span>Cars</span></span></span><small>Sprawdzone samochody używane</small></a><nav class="navlinks" aria-label="Nawigacja główna"><a href="{{ route('home') }}">Strona główna</a><a class="active" href="{{ route('catalog') }}" aria-current="page">Oferta</a><a href="{{ route('certicheck.landing') }}">CertiCheck</a><a href="{{ route('about') }}">O nas</a><a href="{{ route('contact') }}">Kontakt</a></nav><div class="nav-actions"><button class="icon-button nav-favorite" id="nav-faves" aria-label="Obserwuj ten samochód" aria-pressed="false"><svg class="ico" aria-hidden="true"><use href="#i-heart"/></svg></button><a class="button primary" href="{{ route('catalog') }}"><svg class="ico" aria-hidden="true"><use href="#i-search"/></svg>Znajdź auto</a><button class="icon-button menu" id="menu-toggle" aria-controls="mobile-nav" aria-expanded="false" aria-label="Otwórz menu"><svg class="ico" aria-hidden="true"><use href="#i-menu"/></svg></button></div></div><nav class="mobile-nav" id="mobile-nav" aria-label="Menu mobilne"><a href="{{ route('home') }}">Strona główna</a><a href="{{ route('catalog') }}">Oferta samochodów</a><a href="{{ route('certicheck.landing') }}">CertiCheck</a><a href="{{ route('about') }}">O nas</a><a href="{{ route('contact') }}">Kontakt</a></nav></header>
<main class="container main" id="main" data-page-root>
<div class="page-actions"><nav class="crumbs" aria-label="Ścieżka strony"><a href="{{ route('catalog') }}"><svg class="ico" aria-hidden="true"><use href="#i-chevron-left"/></svg>Powrót do oferty</a><span>/</span><strong>{{ $crumb }}</strong></nav><div class="action-group"><button class="mini-btn" id="share"><svg class="ico" aria-hidden="true"><use href="#i-share"/></svg>Udostępnij</button></div></div>
<div class="vehicle-heading"><div><h1 class="vehicle-title">{{ $titleMain }}@if($titleRest) <span>{{ $titleRest }}</span>@endif</h1><div class="vehicle-meta">@if($prodYear)<span><svg class="ico" aria-hidden="true"><use href="#i-spec-year"/></svg>{{ $prodYear }}</span>@endif @if($mileage)<span><svg class="ico" aria-hidden="true"><use href="#i-spec-mileage"/></svg>{{ $mileage }}</span>@endif @if($fuel)<span><svg class="ico" aria-hidden="true"><use href="#i-spec-fuel"/></svg>{{ $fuel }}</span>@endif @if($gearbox)<span><svg class="ico" aria-hidden="true"><use href="#i-spec-transmission"/></svg>{{ $gearbox }}</span>@endif</div></div></div>
<section class="hero-grid" aria-label="Zdjęcia, cena i kontakt">
<div class="card gallery"><div class="gallery-tabs" role="tablist" aria-label="Materiały o samochodzie"><button class="gallery-tab" id="tab-photos" role="tab" aria-selected="true" aria-controls="hero-photo" data-mode="photos"><svg class="ico" aria-hidden="true"><use href="#i-camera"/></svg>Zdjęcia <span class="tab-count">{{ count($photos) }}</span></button>@if(isset($tours['out']))<button class="gallery-tab" role="tab" aria-selected="false" aria-controls="hero-photo" tabindex="-1" data-mode="out" data-status="{{ $tours['out']['status'] }}">Z zewnątrz 360°</button>@endif @if(isset($tours['in']))<button class="gallery-tab" role="tab" aria-selected="false" aria-controls="hero-photo" tabindex="-1" data-mode="in" data-status="{{ $tours['in']['status'] }}">Wnętrze 360°</button>@endif @if(!empty($photoSets['damage']))<button class="gallery-tab" role="tab" aria-selected="false" aria-controls="hero-photo" tabindex="-1" data-mode="damage">Zdjęcia stanu pojazdu <span class="tab-count">{{ count($photoSets['damage']) }}</span></button>@endif @if(!empty($photoSets['documents']))<button class="gallery-tab" role="tab" aria-selected="false" aria-controls="hero-photo" tabindex="-1" data-mode="documents">Dokumenty <span class="tab-count">{{ count($photoSets['documents']) }}</span></button>@endif @if($showPaint)<button class="gallery-tab" role="tab" aria-selected="false" tabindex="-1" data-mode="paint">Pomiary lakieru</button>@endif</div><div class="hero-photo" id="hero-photo" role="tabpanel" aria-label="Podgląd materiałów samochodu"><button class="photo-open" id="photo-open" aria-label="Powiększ zdjęcie 1 z {{ count($photos) }}"><img src="{{ $photos[0]['src'] ?? asset('images/placeholder-car.svg') }}" alt="{{ $photos[0]['alt'] ?? $title }}" id="hero-img" width="1440" height="1080" fetchpriority="high"></button>@foreach($tours as $key => $tour)@if($tour['status'] !== 'processing')<div class="hero-360{{ $tour['frames'] ? ' cs-interior-frames-pane' : '' }}" id="{{ $key === 'out' ? ($tour['frames'] ? 'csExteriorFrames' : 'csPanoramaExtContainer') : ($tour['frames'] ? 'csInteriorFrames' : 'csPanoramaContainer') }}" data-tour="{{ $key }}" @if($tour['frames']) data-frames='@json($tour['urls'])' data-sprites='@json($tour['sprites'])' @else data-pano-src="{{ $tour['pano'] }}" @endif hidden>@if($tour['frames'])<img class="cs-interior-frames-img" alt="{{ $key === 'out' ? 'Zewnętrze 360°' : 'Wnętrze 360°' }}" draggable="false" decoding="async"><div class="cs-interior-frames-progress"><span></span></div>@endif</div>@endif @endforeach<span class="gallery-counter" id="gallery-counter">1 / {{ count($photos) }}</span><button class="gallery-nav prev" id="prev-pic" aria-label="Poprzednie zdjęcie"><svg class="ico" aria-hidden="true"><use href="#i-chevron-left"/></svg></button><button class="gallery-nav next" id="next-pic" aria-label="Następne zdjęcie"><svg class="ico" aria-hidden="true"><use href="#i-chevron-right"/></svg></button>@if($car->available_now || $car->home_delivery)<div class="gallery-badges" aria-label="Dostępność i dostawa">@if($car->available_now)<span class="vehicle-badge badge-ready"><svg class="ico" aria-hidden="true"><use href="#i-box-check"/></svg>Od ręki</span>@endif @if($car->home_delivery)<span class="vehicle-badge badge-delivery"><svg class="ico" aria-hidden="true"><use href="#i-truck"/></svg>Dostawa</span>@endif</div>@endif<span class="gallery-mode" id="gallery-mode"></span><button class="gallery-expand" id="expand-gallery" aria-label="Powiększ galerię"><svg class="ico" aria-hidden="true"><use href="#i-expand"/></svg><span>Powiększ zdjęcie</span></button></div><div class="gallery-rail">@if($readyTours)<button class="tour-shortcut" id="tour-shortcut" type="button" data-tour="{{ array_key_first($readyTours) }}" aria-label="Pokaż widok 360° samochodu" aria-pressed="false" aria-controls="hero-photo"><svg class="ico" aria-hidden="true"><use href="#i-globe"/></svg><span>360°</span></button>@endif<div class="thumbs" id="thumbs" aria-label="Miniatury zdjęć">@foreach($photos as $i => $p)<button class="thumb {{ $i === 0 ? 'is-active' : '' }}" type="button" aria-label="Pokaż zdjęcie {{ $i + 1 }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"><img src="{{ $p['src'] }}" alt="{{ $p['alt'] }}" loading="lazy" decoding="async"></button>@endforeach</div></div><div class="gallery-status"><svg class="ico" aria-hidden="true"><use href="#i-camera"/></svg>Kliknij zdjęcie, aby zobaczyć je w powiększeniu</div></div>
<aside class="card price-card" id="price-card" aria-label="Cena i kontakt ze sprzedawcą"><div class="price-intro"><div class="price-main">@if($priceNum){{ $priceNum }} <span>zł</span>@else{{ $priceText }}@endif</div><p class="price-note">{{ $car->taxation ? 'Cena brutto · ' . $car->taxation : 'Cena brutto' }}</p>@if($car->has_certicheck)<x-certicheck-cta :slug="$car->slug" :status="$car->brochureCustomerStatus()"/>@endif</div>@if($priceRows)<dl class="price-data">@foreach($priceRows as [$ico, $label, $value])<div><dt><svg class="ico" aria-hidden="true"><use href="#{{ $ico }}"/></svg><span>{{ $label }}</span></dt><dd>{{ $value }}</dd></div>@endforeach</dl>@endif<div class="price-actions"><a class="button primary call-button" href="tel:+48515440623"><svg class="ico" aria-hidden="true"><use href="#i-phone"/></svg><strong>Zadzwoń</strong><span>+48 515 440 623</span></a><a class="button outline message-button" href="{{ $mailto('Zapytanie: ' . $title) }}" data-contact="vehicle" data-source="main_car_cta" aria-haspopup="dialog" aria-controls="contact-modal"><svg class="ico" aria-hidden="true"><use href="#i-mail"/></svg><span><strong>Napisz wiadomość</strong><small>Odpowiadamy na każde pytanie</small></span></a><div class="secondary-actions"><button class="button ghost favorite" id="favorite" aria-pressed="false"><svg class="ico" aria-hidden="true"><use href="#i-heart"/></svg><span id="favorite-label">Obserwuj</span></button><a class="button ghost location-button" href="{{ $mapsUrl }}" target="_blank" rel="noopener"><svg class="ico" aria-hidden="true"><use href="#i-spec-directions"/></svg>Jak dojechać</a></div></div></aside>
</section>
<div class="services" aria-label="Usługi przy zakupie"><div class="services-label"><strong>Nasze wsparcie</strong>przy zakupie auta</div><div class="service-list"><a class="service" href="{{ $mailto('Dostawa pod dom: ' . $title) }}" data-contact="delivery" data-source="service_delivery" aria-haspopup="dialog" aria-controls="contact-modal"><svg class="ico" aria-hidden="true"><use href="#i-truck"/></svg><span>Dostawa pod dom</span></a><a class="service" href="{{ $mailto('Rejestracja: ' . $title) }}" data-contact="registration" data-source="service_registration" aria-haspopup="dialog" aria-controls="contact-modal"><svg class="ico" aria-hidden="true"><use href="#i-doc"/></svg><span>Pomoc w rejestracji</span></a><a class="service" href="{{ $mailto('Ubezpieczenie: ' . $title) }}" data-contact="insurance" data-source="service_insurance" aria-haspopup="dialog" aria-controls="contact-modal"><svg class="ico" aria-hidden="true"><use href="#i-shield"/></svg><span>Ubezpieczenie OC / AC</span></a>@if($car->price)<a class="service" href="#finansowanie"><svg class="ico" aria-hidden="true"><use href="#i-briefcase"/></svg><span>Finansowanie</span></a>@endif<a class="service" href="#gwarancja"><svg class="ico" aria-hidden="true"><use href="#i-shield"/></svg><span>Gwarancja GetHelp</span></a></div></div>
<nav class="section-nav" aria-label="Sekcje ogłoszenia"><div class="section-nav-links">@foreach($sections as $anchor => $label)<a href="#{{ $anchor }}" @if($loop->first) class="is-active" @endif>{{ $label }}</a>@endforeach</div><div class="nav-contact" id="nav-contact"><strong>{{ $priceText }}</strong><a href="tel:+48515440623" class="button primary"><svg class="ico" aria-hidden="true"><use href="#i-phone"/></svg>Zadzwoń</a></div></nav>
<div class="two-cards">
@if($car->price)
<section class="card benefit-card" id="finansowanie" aria-labelledby="finance-head">
  <div class="benefit-head"><span class="section-icon"><svg class="ico" aria-hidden="true"><use href="#i-wallet"/></svg></span><div><h2 id="finance-head">Finansowanie pojazdu</h2><p>Sprawdź orientacyjną ratę dla tego auta.</p></div></div>
  <div class="finance-controls">
    <div class="field vehicle-price-field"><label for="fin-price">Cena pojazdu</label><input type="text" id="fin-price" value="{{ $priceText }}" readonly></div>
    <div class="field"><label for="fin-deposit">Wpłata własna</label><div class="input-shell"><input type="number" id="fin-deposit" min="0" max="{{ (int) $car->price }}" step="100" value="{{ (int) (round($car->price * 0.2 / 100) * 100) }}" inputmode="numeric"><span>zł</span></div></div>
    <div class="field"><label for="fin-months">Okres finansowania</label><select id="fin-months"><option value="24">24 mies.</option><option value="36">36 mies.</option><option value="48" selected>48 mies.</option><option value="60">60 mies.</option><option value="72">72 mies.</option></select></div>
  </div>
  <div class="finance-output">
    <div><small>Orientacyjna rata miesięczna</small><output class="monthly" id="fin-result" aria-live="polite"><span id="fin-result-value" style="font:inherit">—</span> <span class="monthly-currency">zł</span><span class="monthly-period"> / mies.</span></output>
      <div class="apr-row"><span>RRSO 13%*</span><details class="benefit-info"><summary aria-label="Założenia wyliczenia raty">i</summary><div class="benefit-info-panel"><p>Kwota finansowania: <strong id="finance-amount">—</strong>.</p><p>Model zakłada równe miesięczne raty, pierwszą ratę po miesiącu i brak dodatkowych opłat. RRSO 13% przyjęto wyłącznie do symulacji. Ostateczne warunki i przyznanie finansowania zależą od instytucji finansującej.</p></div></details></div>
    </div>
    <a class="button primary" id="finance-inquiry" href="{{ $mailto('Finansowanie: ' . $title) }}" data-contact="finance" data-source="financing_form" aria-haspopup="dialog" aria-controls="contact-modal">Zapytaj o finansowanie <svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
  </div>
  <p class="finance-note">*Przykładowa rata przy założonym RRSO 13%. Kalkulacja poglądowa, nie stanowi oferty finansowania.</p>
</section>
@endif
<section class="card benefit-card warranty-card" id="gwarancja" aria-labelledby="warranty-head">
  <div class="benefit-head"><span class="section-icon"><svg class="ico" aria-hidden="true"><use href="#i-shield"/></svg></span><div class="benefit-title-row"><h2 id="warranty-head">Gwarancja techniczna GetHelp</h2><details class="benefit-info"><summary aria-label="Informacje o gwarancji GetHelp">i</summary><div class="benefit-info-panel"><p>Pakiety są dodatkowo płatne. Podane ceny bazowe obejmują 12 miesięcy ochrony. Ewentualne dopłaty, limity i wyłączenia określają warunki GetHelp.</p><p>Gwarancja nie ogranicza ustawowych praw kupującego wobec sprzedawcy.</p></div></details></div></div>
  <div class="warranty-grid"><div class="warranty-plan"><span class="plan-icon"><svg class="ico" aria-hidden="true"><use href="#i-shield"/></svg></span><strong>GetHelp <span class="plan-name">Classic</span></strong><p class="warranty-price">1 000&nbsp;zł / rok</p></div><div class="warranty-plan"><span class="plan-icon"><svg class="ico" aria-hidden="true"><use href="#i-shield"/></svg></span><strong>GetHelp <span class="plan-name">Optimum</span></strong><p class="warranty-price">1 495&nbsp;zł / rok</p></div><div class="warranty-plan"><span class="plan-icon"><svg class="ico" aria-hidden="true"><use href="#i-shield"/></svg></span><strong>GetHelp <span class="plan-name">Grand</span></strong><p class="warranty-price">1 995&nbsp;zł / rok</p></div></div>
  <div class="warranty-bottom"><a class="text-link" href="{{ $mailto('Gwarancja GetHelp: ' . $title) }}" data-contact="warranty" data-source="gethelp_card" aria-haspopup="dialog" aria-controls="contact-modal">Dowiedz się więcej o gwarancji <svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></div>
  <p class="warranty-note">Dostępność i zakres gwarancji zależą od pojazdu, jego wieku, przebiegu oraz historii serwisowej. Szczegóły i ostateczną cenę pakietu potwierdzisz u naszego doradcy.</p>
</section>
</div>
<section class="card details" id="dane-pojazdu" aria-labelledby="vehicle-data-title"><div class="card-head"><h2 id="vehicle-data-title"><span class="section-icon"><svg class="ico" aria-hidden="true"><use href="#i-car"/></svg></span>Dane pojazdu</h2></div><dl class="vehicle-data">@foreach($dataRows as [$ico, $label, $value])<div class="data-cell"><dt><svg class="ico" aria-hidden="true"><use href="#{{ $ico }}"/></svg><span>{{ $label }}</span></dt><dd>{{ $value }}</dd></div>@endforeach<div class="data-cell"><dt><svg class="ico" aria-hidden="true"><use href="#i-spec-vin"/></svg><span>VIN</span></dt><dd>@if($car->has_valid_vin){{ substr(strtoupper($car->vin), 0, 12) . str_repeat('*', max(0, strlen($car->vin) - 12)) }}@else<a href="{{ $mailto('Prośba o VIN — ' . $crumb) }}" data-contact="vin" data-source="vin_request" aria-haspopup="dialog" aria-controls="contact-modal">Zapytaj sprzedawcę <svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>@endif</dd></div></dl></section>
@if($factCards->isNotEmpty())
<section class="history-wrap" id="historia" aria-label="Historia i dokumenty"><div class="facts">@foreach($factCards as [$ico, $heading, $rows])<article class="card facts-card"><h2><span class="section-icon"><svg class="ico" aria-hidden="true"><use href="#{{ $ico }}"/></svg></span>{{ $heading }}</h2>@foreach($rows as [$rowIco, $label, $value])<div class="fact-row"><span class="fact-label"><svg class="ico" aria-hidden="true"><use href="#{{ $rowIco }}"/></svg><span>{{ $label }}</span></span><strong>{{ $value }}</strong></div>@endforeach</article>@endforeach</div></section>
@endif
@if(filled($car->description))
<section class="card about-vehicle" id="opis" aria-labelledby="about-car-title"><div class="about-vehicle-head"><h2 id="about-car-title"><span class="section-icon"><svg class="ico" aria-hidden="true"><use href="#i-car"/></svg></span>O tym samochodzie</h2></div><div class="about-vehicle-text">@foreach(preg_split('/\R{2,}/', trim($car->description)) as $paragraph)<p>{!! preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', nl2br(e($paragraph))) !!}</p>@endforeach</div></section>
@endif
@if($hasEquipment)
<section class="equipment" id="wyposazenie" aria-labelledby="equipment-title"><div class="section-heading"><div><h2 id="equipment-title">Wyposażenie</h2><p>To, co znajdziesz w tym egzemplarzu.</p></div></div>@if($highlights->isNotEmpty())<div class="feature-grid" style="--n:{{ $highlights->count() }}">@foreach($highlights as $h)<div class="feature">@if(isset($spriteFor[$h['key']]))<svg class="ico" aria-hidden="true"><use href="#{{ $spriteFor[$h['key']] }}"/></svg>@elseif(str_contains($h['icon'], ':'))<x-icon :name="$h['icon']" class="ico"/>@else<i data-lucide="{{ $h['icon'] }}" class="ico" aria-hidden="true"></i>@endif<strong>{{ $h['label'] }}</strong></div>@endforeach</div>@endif @if($equipCount)<div class="equipment-grid" id="equipment-list">@foreach($equipGroups as $catKey => $items)<article class="card equip-card"><h3><svg class="ico" aria-hidden="true"><use href="#{{ $catSprite[$catKey] ?? 'i-check' }}"/></svg>{{ EquipmentCatalog::CATEGORIES[$catKey]['label'] }}</h3><ul class="equip-list">@foreach($items as $i => $item)<li @if($i >= 4) class="extra-equip" @endif>{{ $item }}</li>@endforeach</ul></article>@endforeach</div>@if($equipHasMore)<div class="equip-action"><button class="button outline equip-toggle" id="equip-toggle" aria-expanded="false" aria-controls="equipment-list"><span id="equip-label">Pokaż pełne wyposażenie</span><span class="equip-count">{{ $equipCount }}</span><svg class="ico" aria-hidden="true"><use href="#i-chevron-down"/></svg></button></div>@endif @endif</section>
@endif
@include('catalog.partials.stan-pojazdu')
@if($readyTours)
<section class="card tour-section" id="widok-360" aria-labelledby="tour-title"><div class="framed-head"><span class="section-icon"><svg class="ico" aria-hidden="true"><use href="#i-spec-orbit"/></svg></span><div><h2 id="tour-title">Widok 360° pojazdu</h2><p>Przyjrzyj się nadwoziu i zajrzyj do wnętrza samochodu.</p></div></div><div class="tours{{ count($readyTours) === 1 ? ' single' : '' }}">@if(isset($readyTours['out']))<button class="tour-tile" id="tour-out" data-panorama="out" aria-label="Otwórz podgląd 360° z zewnątrz">@if($readyTours['out']['thumb'])<img src="{{ $readyTours['out']['thumb'] }}" alt="Podgląd panoramy zewnętrznej" loading="lazy" decoding="async">@endif<span class="tour-tag"><svg class="ico" aria-hidden="true"><use href="#i-pin"/></svg>360° · Z ZEWNĄTRZ</span><span class="tour-center"><svg class="ico" aria-hidden="true"><use href="#i-spec-orbit"/></svg></span><span class="tour-caption"><span><strong>360° z zewnątrz</strong><small>Zobacz nadwozie samochodu</small></span></span></button>@endif @if(isset($readyTours['in']))<button class="tour-tile" id="tour-in" data-panorama="in" aria-label="Otwórz podgląd 360° wnętrza">@if($readyTours['in']['thumb'])<img src="{{ $readyTours['in']['thumb'] }}" alt="Podgląd panoramy wnętrza" loading="lazy" decoding="async">@endif<span class="tour-tag"><svg class="ico" aria-hidden="true"><use href="#i-spec-seats"/></svg>360° · WNĘTRZE</span><span class="tour-center"><svg class="ico" aria-hidden="true"><use href="#i-spec-interior"/></svg></span><span class="tour-caption"><span><strong>360° wnętrza</strong><small>Zobacz kabinę kierowcy i przestrzeń pasażerską</small></span></span></button>@endif</div></section>
@endif
@if($relatedCars->count())
<section class="card similar" aria-labelledby="similar-title"><div class="related-heading"><div class="framed-head"><span class="section-icon"><svg class="ico" aria-hidden="true"><use href="#i-spec-model"/></svg></span><div><h2 id="similar-title">Więcej samochodów w ofercie</h2></div></div><a class="text-link" href="{{ route('catalog') }}">Zobacz wszystkie <svg class="ico" aria-hidden="true"><use href="#i-chevron-right"/></svg></a></div><div class="suggestions">@foreach($relatedCars as $rel)@php $relFuel = CarLabels::fuelType($rel->fuel_type) ?? $rel->fuel_type; $relYear = $rel->production_year ?: (preg_match('/(\d{4})/', (string) $rel->first_registration, $ry) ? $ry[1] : null); $relGear = CarLabels::transmission($rel->transmission) ?? $rel->transmission; @endphp<article class="card suggestion"><div class="sug-img">@if($rel->primaryImage)<img src="{{ $rel->primaryImage->url }}" alt="{{ $rel->primaryImage->alt }}" loading="lazy" decoding="async">@endif @if($relFuel)<span class="sug-fuel"><svg class="ico" aria-hidden="true"><use href="#i-spec-fuel"/></svg>{{ $relFuel }}</span>@endif<button class="related-favorite" data-related="{{ $rel->id }}" aria-label="Obserwuj {{ trim(($rel->brand?->name ?? '') . ' ' . $rel->model) }}" aria-pressed="false"><svg class="ico" aria-hidden="true"><use href="#i-heart"/></svg></button></div><div class="sug-body"><h3>{{ $rel->title }}</h3><div class="sug-tags">@if($relYear)<span><svg class="ico" aria-hidden="true"><use href="#i-spec-year"/></svg>{{ $relYear }}</span>@endif @if($rel->mileage)<span><svg class="ico" aria-hidden="true"><use href="#i-spec-mileage"/></svg>{{ $num($rel->mileage) }} km</span>@endif @if($relGear)<span><svg class="ico" aria-hidden="true"><use href="#i-spec-transmission"/></svg>{{ $relGear }}</span>@endif</div><div class="sug-foot"><strong>@if($rel->price){{ $num($rel->price) }} <span>zł</span>@else{{ $rel->formatted_price }}@endif</strong><a class="button primary" href="{{ route('catalog.show', $rel->slug) }}">Zobacz ofertę <svg class="ico" aria-hidden="true"><use href="#i-chevron-right"/></svg></a></div></div></article>@endforeach</div></section>
@endif
<p class="legal-note"><svg class="ico" aria-hidden="true"><use href="#i-info"/></svg>Przed przyjazdem potwierdź dostępność samochodu i umów oględziny. Ogłoszenie stanowi zaproszenie do zawarcia umowy w rozumieniu art. 71 Kodeksu cywilnego.</p>
</main>
<footer class="footer" data-page-root><div class="container"><div class="footer-brand"><a href="{{ route('home') }}" aria-label="CertiCars — strona główna"><span class="brand-lockup"><svg class="brand-badge" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z" fill="#0066ff"/>
                    <path d="M9 12l2 2 4-4" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg><span class="brand-wordmark">Certi<span>Cars</span></span></span></a></div><div class="footer-grid"><div><h4>O CertiCars</h4><p>Samochody używane z jasnym opisem stanu, pochodzenia i wyposażenia. Przy wybranych autach dostępny jest również raport CertiCheck.</p><div class="hours"><strong>Godziny otwarcia</strong><div><span>Poniedziałek – Piątek</span><span>9:00–18:00</span></div><div><span>Sobota – Niedziela</span><span>10:00–15:00</span></div></div></div><div><h4>Kontakt</h4><p><a href="tel:+48515440623">+48 515 440 623</a></p><p><a href="mailto:{{ $mail }}">{{ $mail }}</a></p><p>Lipnik k. Stargardu, Polska</p></div><div><h4>Nawigacja</h4><ul><li><a href="{{ route('home') }}">Strona główna</a></li><li><a href="{{ route('catalog') }}">Oferta samochodów</a></li><li><a href="{{ route('certicheck.landing') }}">CertiCheck</a></li><li><a href="{{ route('about') }}">O nas</a></li><li><a href="{{ route('contact') }}">Kontakt</a></li></ul></div><div><h4>Informacje</h4><ul><li><a href="{{ route('privacy') }}">Polityka prywatności</a></li><li><a href="{{ route('terms') }}">Regulamin</a></li><li><a href="{{ route('cookies') }}">Pliki cookies</a></li></ul></div></div><div class="footer-map"><img loading="lazy" decoding="async" src="{{ asset('img/ogloszenie/mapa.jpg') }}" alt="Mapa okolicy CertiCars"><a class="map-link" href="{{ $mapsUrl }}" target="_blank" rel="noopener">↗ Otwórz lokalizację</a></div><div class="copyright"><span>© {{ now()->year }} CertiCars. Wszelkie prawa zastrzeżone.</span><span>Lipnik k. Stargardu</span></div></div></footer>
<div class="mobile-bottom" data-page-root><div><strong>{{ $priceText }}</strong><small>{{ $title }}</small></div><a class="button outline mobile-message" href="{{ $mailto('Zapytanie: ' . $title) }}" data-contact="vehicle" data-source="sticky_mobile_cta" aria-haspopup="dialog" aria-controls="contact-modal" aria-label="Napisz wiadomość o tym samochodzie"><svg class="ico" aria-hidden="true"><use href="#i-mail"/></svg></a><a class="button primary" href="tel:+48515440623"><svg class="ico" aria-hidden="true"><use href="#i-phone"/></svg>Zadzwoń</a></div>
<div class="toast" id="toast" role="status" aria-live="polite"></div>
<div class="modal" id="contact-modal" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="contact-title" aria-describedby="contact-subtitle">
  <div class="contact-panel">
    <div class="contact-heading">
      <div><h2 id="contact-title">Napisz do nas</h2><p id="contact-subtitle">Zapytaj o samochód lub umów oględziny.</p></div>
      <button class="icon-button" type="button" data-close aria-label="Zamknij formularz"><svg class="ico" aria-hidden="true"><use href="#i-close"/></svg></button>
    </div>
    <div class="contact-vehicle"><svg class="ico" aria-hidden="true"><use href="#i-car"/></svg><div><strong>{{ $title }}</strong>@if($contactFacts)<span>{{ $contactFacts }}</span>@endif</div></div>
    {{-- Pola zgodne z /zapytanie (InquiryController): imię i telefon wymagane, zgoda RODO wymagana. --}}
    <form id="contact-form" novalidate>
      <input type="hidden" name="car_id" value="{{ $car->id }}">
      <input type="hidden" id="contact-type" name="type" value="general">
      <input type="hidden" id="contact-source" name="form_source" value="">
      <input type="hidden" id="contact-page" name="source_page" value="">
      <input type="hidden" id="contact-referrer" name="referrer" value="">
      @foreach(['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'] as $utm)<input type="hidden" name="{{ $utm }}" data-utm value="">@endforeach
      <input type="text" name="website" class="sr-only" tabindex="-1" autocomplete="off" aria-hidden="true">
      <input type="hidden" name="_ts" value="{{ \App\Support\SpamGuard::timestampField() }}">
      <div class="contact-fields">
        <div class="contact-field"><label for="contact-name">Imię</label><input id="contact-name" name="name" autocomplete="name" required maxlength="100" placeholder="Twoje imię"></div>
        <div class="contact-field"><label for="contact-phone">Telefon</label><input id="contact-phone" name="phone" type="tel" autocomplete="tel" required maxlength="30" placeholder="Numer telefonu"></div>
        <div class="contact-field full"><label for="contact-email">E-mail <small>(opcjonalnie)</small></label><input id="contact-email" name="email" type="email" autocomplete="email" maxlength="200" autocapitalize="off" spellcheck="false" placeholder="Adres e-mail"></div>
        <div class="contact-field full"><label for="contact-message">Wiadomość</label><textarea id="contact-message" name="message" maxlength="2000"></textarea></div>
      </div>
      @if(config('services.turnstile.sitekey'))
      <div class="cf-turnstile contact-turnstile" data-sitekey="{{ config('services.turnstile.sitekey') }}" data-language="pl" data-size="flexible"></div>
      <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
      @endif
      <label class="contact-consent"><input type="checkbox" id="csInquiryConsent" name="consent" value="1" required><span>Wyrażam zgodę na przetwarzanie moich danych osobowych w celu obsługi zapytania.</span></label>
      <p class="contact-privacy">Dane kontaktowe służą do odpowiedzi na Twoje zapytanie. <a href="{{ route('privacy') }}" target="_blank" rel="noopener">Polityka prywatności</a>.</p>
      <button class="button primary contact-submit" id="contact-submit" type="submit"><svg class="ico" aria-hidden="true"><use href="#i-mail"/></svg><span id="contact-submit-label">Wyślij wiadomość</span></button>
      <p class="contact-feedback" id="contact-feedback" role="status" tabindex="-1" hidden></p>
    </form>
  </div>
</div>

<div class="modal" id="photo-modal" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="modal-title"><div class="modal-panel"><div class="modal-head"><div><strong id="modal-title">{{ $crumb }} · galeria zdjęć</strong><small id="modal-subtitle"></small></div><button class="icon-button" data-close aria-label="Zamknij podgląd"><svg class="ico" aria-hidden="true"><use href="#i-close"/></svg></button></div><div class="modal-media" id="modal-media"><img id="modal-image" alt="{{ $crumb }}"><button class="gallery-nav prev" id="modal-prev" aria-label="Poprzednie zdjęcie w powiększeniu"><svg class="ico" aria-hidden="true"><use href="#i-chevron-left"/></svg></button><button class="gallery-nav next" id="modal-next" aria-label="Następne zdjęcie w powiększeniu"><svg class="ico" aria-hidden="true"><use href="#i-chevron-right"/></svg></button></div><div class="modal-note"><span id="modal-note-text">Zdjęcia z galerii tego egzemplarza.</span><span class="keyboard-tip">← → zmiana zdjęcia · Esc zamyka</span></div><div class="modal-foot-thumbs" id="modal-thumbs" aria-label="Miniatury galerii w powiększeniu"></div></div></div>
<div class="modal" id="share-modal" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="share-title"><div class="share-panel"><button class="icon-button" data-close aria-label="Zamknij udostępnianie"><svg class="ico" aria-hidden="true"><use href="#i-close"/></svg></button><h2 id="share-title">Udostępnij samochód</h2><p>Skopiuj link do ogłoszenia i prześlij go komuś, kto szuka takiego auta.</p><label class="sr-only" for="share-url">Link do ogłoszenia</label><input class="share-input" id="share-url" readonly><button class="button primary" id="share-copy"><svg class="ico" aria-hidden="true"><use href="#i-share"/></svg>Kopiuj link</button><div class="share-feedback" id="share-feedback" aria-live="polite"></div></div></div>
@if($readyTours)
<div class="cs-360-lightbox" id="cs360Lightbox" role="dialog" aria-modal="true" aria-label="Widok 360°">
    <div class="cs-360-lightbox-stage">
        <div class="cs-360-lightbox-title" id="cs360LightboxTitle"><svg class="ico" aria-hidden="true"><use href="#i-globe"/></svg><span></span></div>
        <button type="button" class="cs-360-lightbox-close" data-close-360 aria-label="Zamknij"><svg class="ico" aria-hidden="true"><use href="#i-close"/></svg></button>
        <div class="cs-360-lightbox-pane cs-interior-frames-pane" id="cs360LightboxPane" hidden><img class="cs-interior-frames-img" alt="" draggable="false" decoding="async"><div class="cs-interior-frames-progress"><span></span></div></div>
        <div class="cs-360-lightbox-pannellum" id="cs360LightboxPannellum" hidden></div>
        <div class="cs-360-lightbox-hint"><svg class="ico" aria-hidden="true"><use href="#i-spec-orbit"/></svg><span>Przeciągnij, aby obrócić</span></div>
    </div>
</div>
@endif
@if(count($readyTours) < count($tours))
<div id="cs360PendingModal" class="cs-360-modal" role="dialog" aria-modal="true" aria-labelledby="cs360PendingTitle">
    <div class="cs-360-modal-box">
        <div class="cs-360-modal-ico" aria-hidden="true"><svg class="ico"><use href="#i-clock"/></svg></div>
        <h3 id="cs360PendingTitle" class="cs-360-modal-title">Widok 360° jest przygotowywany</h3>
        <p class="cs-360-modal-body">Przetwarzamy klatki do interaktywnej prezentacji pojazdu. To zwykle zajmuje kilka chwil — wróć tu za moment.</p>
        <button type="button" class="cs-360-modal-cta" data-close-pending>Rozumiem</button>
    </div>
</div>
@endif
<script type="application/json" id="car-data">{!! json_encode($carData, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) !!}</script>
<script src="{{ asset('js/ogloszenie.js') }}?v={{ filemtime(public_path('js/ogloszenie.js')) }}" defer></script>
@include('layouts.partials.analytics')
@include('layouts.partials.cookie-banner')
</body>
</html>
