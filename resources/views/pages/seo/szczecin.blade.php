@extends('layouts.public')
{{-- Fraza z Ahrefs: „samochody używane szczecin” (450/mies., KD 0), „komis samochodowy szczecin” (250, KD 0). --}}
@section('meta_title_full', 'Samochody używane Szczecin: komis pod Szczecinem | CertiCars')
@section('title', 'Samochody używane Szczecin')
@section('description', 'Samochody używane blisko Szczecina: komis CertiCars w Lipniku koło Stargardu przy S10. Opis stanu, CertiCheck przy wybranych autach, jazda próbna.')
@section('og_title', 'Samochody używane blisko Szczecina | CertiCars')
@section('og_description', 'Komis CertiCars w Lipniku koło Stargardu, przy drodze S10. Sprawdzone samochody używane z przejrzystym opisem stanu, jazda próbna.')

@php
    $faqs = [
        ['Jak daleko jest komis CertiCars od Szczecina?', 'Komis jest w Lipniku koło Stargardu, przy drodze ekspresowej S10, około 35 km od Szczecina. Dokładny dojazd i mapę znajdziesz na stronie Kontakt.'],
        ['Czy mogę obejrzeć auto i odbyć jazdę próbną?', 'Tak. Zadzwoń pod numer 515 440 623 albo napisz, a potwierdzimy dostępność auta i umówimy termin oględzin z jazdą próbną.'],
        ['Czy mogę sprawdzić auto w wybranym serwisie?', 'Tak. Skontaktuj się z nami przed wizytą, żeby ustalić miejsce, termin i szczegóły dodatkowego sprawdzenia.'],
        ['Czy pomagacie w finansowaniu zakupu?', 'Wyjaśniamy formalności, dokumenty i koszty zakupu. Możemy pomóc w finansowaniu i ubezpieczeniu samochodu.'],
        ['Czy możecie dostarczyć auto do Szczecina?', 'Po wcześniejszym ustaleniu warunków i kosztów możemy zorganizować transport samochodu.'],
    ];
@endphp

@section('extra_head')
@include('partials.seo-faq-jsonld', ['faqs' => $faqs])
@endsection

@section('styles')
@include('partials.onas-styl')
@include('partials.seo-styl')
@endsection

@section('content')
<div class="onas">
<section class="hero seo-hero">
 <div class="container hero-inner">
  <div class="hero-copy">
   <div class="eyebrow light">KOMIS POD SZCZECINEM</div>
   <h1>Samochody używane<br><span>blisko Szczecina</span></h1>
   <p>CertiCars to komis w Lipniku koło Stargardu, przy drodze ekspresowej S10, około 35 km od Szczecina. Każde auto ma przejrzysty opis stanu, pochodzenia i wyposażenia, a wybrane dodatkowo raport CertiCheck z pomiarami lakieru i opon.</p>
   <div class="actions">
    <a class="button primary" href="{{ route('catalog') }}">Zobacz wszystkie auta ({{ $total }}) <x-icon name="arrow-right" size="16"/></a>
    <a class="button secondary" href="tel:+48515440623">Zadzwoń: 515 440 623</a>
   </div>
   <div class="seo-hero-fakty">
    <span><x-icon name="map-pin" size="16"/>Lipnik koło Stargardu, przy S10</span>
    <span><x-icon name="clock" size="16"/>Pn–pt 9:00–18:00, sob.–niedz. 10:00–15:00</span>
   </div>
  </div>
 </div>
 <svg class="hero-curve" viewBox="0 0 1440 58" preserveAspectRatio="none" aria-hidden="true"><path d="M0 8C390 58 1050 58 1440 8V58H0Z" fill="white"/></svg>
</section>

@if($cars->isNotEmpty())
<section class="seo-sekcja" id="oferta">
 <div class="container">
  <div class="section-intro"><div><div class="eyebrow">AKTUALNA OFERTA</div><h2>Auta dostępne od ręki</h2></div><p>Najnowsze samochody w komisie. Ceny, zdjęcia, dane i historię każdego auta zobaczysz w ogłoszeniu.</p></div>
  <div class="seo-lista">
   @foreach($cars as $car)
    <x-car-list-card :car="$car"/>
   @endforeach
  </div>
  <div class="seo-lista-cta"><a class="button primary" href="{{ route('catalog') }}">Pełna oferta: {{ $total }} aut <x-icon name="arrow-right" size="16"/></a></div>
 </div>
</section>
@endif

<section class="seo-sekcja">
 <div class="container">
  <div class="section-intro"><div><div class="eyebrow">DLACZEGO WARTO PRZYJECHAĆ</div><h2>Kupujesz spokojniej,<br>bo wiesz więcej</h2></div></div>
  <div class="seo-karty">
   <div class="seo-karta"><x-icon name="file-check" size="22"/><h3>Opis stanu przed przyjazdem</h3><p>Dane pojazdu, historia, dokumenty i wyposażenie są w każdym ogłoszeniu. Przy wybranych autach dochodzi <a href="{{ route('certicheck.landing') }}">CertiCheck</a>: pomiary lakieru, stan opon i zdjęcia śladów użytkowania.</p></div>
   <div class="seo-karta"><x-icon name="car" size="22"/><h3>Oględziny i jazda próbna</h3><p>Na miejscu obejrzysz auto i odbędziesz jazdę próbną. Jeśli chcesz, ustalimy też sprawdzenie samochodu w wybranym serwisie.</p></div>
   <div class="seo-karta"><x-icon name="wallet" size="22"/><h3>Formalności i finansowanie</h3><p>Wyjaśniamy dokumenty i koszty zakupu. Możemy pomóc w finansowaniu i ubezpieczeniu samochodu.</p></div>
   <div class="seo-karta"><x-icon name="truck" size="22"/><h3>Transport auta</h3><p>Po wcześniejszym ustaleniu warunków i kosztów możemy zorganizować transport samochodu.</p></div>
  </div>
 </div>
</section>

@include('partials.seo-faq', ['faqs' => $faqs, 'tytul' => 'Kupujesz auto ze Szczecina?'])

<section class="seo-sekcja">
 <div class="container">
  <div class="seo-ramka">
   <h3>Dojazd ze Szczecina</h3>
   <p>Jedź drogą ekspresową S10 w stronę Stargardu. Komis jest w Lipniku pod Stargardem, przy ul. Stargardzkiej 18/5. Przed przyjazdem zadzwoń, a potwierdzimy, że wybrane auto na Ciebie czeka.</p>
   <div class="actions">
    <a class="button primary" href="{{ route('contact') }}">Kontakt i mapa <x-icon name="arrow-right" size="16"/></a>
    @if($googleUrl)<a class="button secondary" href="{{ $googleUrl }}" target="_blank" rel="noopener">Wyznacz trasę w Google</a>@endif
   </div>
  </div>
 </div>
</section>
</div>
@endsection
