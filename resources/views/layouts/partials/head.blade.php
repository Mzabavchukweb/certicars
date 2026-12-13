{{-- Wspólny początek <head>: tytuł, opisy, Open Graph, canonical i dane firmy (AutoDealer).
     Używają go układ strony (layouts.public) i samodzielna strona ogłoszenia auta. --}}
<meta charset="UTF-8">
<meta name="viewport" content="@yield('viewport', 'width=device-width, initial-scale=1.0')">
@hasSection('meta_title_full')
<title>@yield('meta_title_full')</title>
@else
<title>@yield('title','Sprawdzone samochody używane') | CertiCars</title>
@endif
<meta name="description" content="@yield('description','CertiCars: komis samochodowy w Lipniku koło Stargardu. Sprawdzone samochody używane z przejrzystym opisem stanu i jazdą próbną.')">
{{-- Domyslnie indeksujemy. Strony bez wartosci dla wyszukiwarki (np. lista
     obserwowanych, ktora zyje w localStorage i dla kazdego jest pusta)
     nadpisuja to przez @section('robots','noindex,follow'). --}}
<meta name="robots" content="@yield('robots','index,follow')">
<meta name="theme-color" content="@yield('theme_color', '#0066ff')">
<meta property="og:type" content="@yield('og_type','website')">
<meta property="og:site_name" content="CertiCars">
<meta property="og:locale" content="pl_PL">
<meta property="og:title" content="@yield('og_title','CertiCars: sprawdzone samochody używane')">
<meta property="og:description" content="@yield('og_description','Komis samochodowy w Lipniku koło Stargardu. Sprawdzone samochody używane z przejrzystym opisem stanu i jazdą próbną.')">
<meta property="og:url" content="{{ url()->current() }}">
{{-- Nowa nazwa pliku (-v2) jest celowa: Facebook i LinkedIn cache'uja
     podglad po URL obrazka, wiec nadpisanie starego og-default.jpg nie
     odswiezyloby juz udostepnionych linkow. --}}
<meta property="og:image" content="@yield('og_image', asset('img/og-default-v2.jpg'))">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="CertiCars: pewne auta, przejrzyste opisy. Sprawdzone samochody używane.">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="@yield('og_title','CertiCars: sprawdzone samochody używane')">
<meta name="twitter:description" content="@yield('og_description','Komis samochodowy w Lipniku koło Stargardu. Sprawdzone samochody używane z przejrzystym opisem stanu i jazdą próbną.')">
<meta name="twitter:image" content="@yield('og_image', asset('img/og-default-v2.jpg'))">
<link rel="canonical" href="{{ url()->current() }}">
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
<link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">
<meta name="format-detection" content="telephone=no">
@hasSection('extra_head')@yield('extra_head')@endif
<script type="application/ld+json">
{{-- AutoDealer jest podtypem LocalBusiness. @id daje encji stabilny
     identyfikator, do ktorego moga sie odwolywac inne schematy. geo i
     hasMap to najmocniejsze sygnaly lokalne zaraz po samym adresie. --}}
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'AutoDealer',
    '@id' => url('/') . '#organizacja',
    'name' => 'CertiCars',
    'description' => 'Komis samochodów używanych w Lipniku koło Stargardu. Przejrzysty opis stanu, jazda próbna i możliwość sprawdzenia auta przed zakupem.',
    'url' => url('/'),
    'logo' => asset('favicon.svg'),
    'image' => asset('img/og-default-v2.jpg'),
    'telephone' => '+48515440623',
    'email' => 'kontakt@certicars.pl',
    'vatID' => 'PL8542461227',
    'taxID' => '8542461227',
    'address' => [
        '@type' => 'PostalAddress',
        'addressLocality' => 'Lipnik',
        'addressRegion' => 'zachodniopomorskie',
        'addressCountry' => 'PL',
    ],
    // Wspolrzedne pinezki z mapy w stopce.
    'geo' => [
        '@type' => 'GeoCoordinates',
        'latitude' => 53.3502947,
        'longitude' => 14.9399374,
    ],
    'hasMap' => 'https://www.openstreetmap.org/?mlat=53.3502947&mlon=14.9399374#map=15/53.3502947/14.9399374',
    // sameAs laczy witryne z oficjalnymi profilami marki — wzmacnia
    // rozpoznawanie encji przez Google i modele jezykowe. Parametry
    // sledzace (?igsh=...) sa celowo obciete, bo nie sa czescia URL profilu.
    'sameAs' => ['https://www.instagram.com/certicars.pl'],
    'openingHoursSpecification' => [
        ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday','Tuesday','Wednesday','Thursday','Friday'], 'opens' => '09:00', 'closes' => '18:00'],
        ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Saturday','Sunday'], 'opens' => '10:00', 'closes' => '15:00'],
    ],
    'areaServed' => [
        ['@type' => 'City', 'name' => 'Stargard'],
        ['@type' => 'City', 'name' => 'Szczecin'],
        ['@type' => 'AdministrativeArea', 'name' => 'zachodniopomorskie'],
        ['@type' => 'Country', 'name' => 'Polska'],
    ],
    'currenciesAccepted' => 'PLN',
    'paymentAccepted' => 'Gotówka, Przelew bankowy, Leasing, Kredyt samochodowy',
    'priceRange' => '$$',
], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
