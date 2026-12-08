@extends('layouts.public')
{{-- Frazy z Ahrefs: „minimalna głębokość bieżnika” (400/mies., KD 0), „głębokość bieżnika” (200, KD 0). --}}
@section('meta_title_full', 'Głębokość bieżnika: minimum 1,6 mm i wymiana | CertiCars')
@section('title', 'Głębokość bieżnika')
@section('description', 'Minimalna głębokość bieżnika w Polsce to 1,6 mm. Kiedy wymienić opony letnie i zimowe, jak zmierzyć bieżnik i sprawdzić wiek opony. Poradnik CertiCars.')
@section('og_title', 'Głębokość bieżnika: minimum i kiedy wymienić opony')
@section('og_description', 'Minimalna głębokość bieżnika, zalecenia dla opon letnich i zimowych, pomiar i wiek opony.')
@section('og_type', 'article')

@php
    $faqs = [
        ['Jaka jest minimalna głębokość bieżnika w Polsce?', 'Przepisy wymagają co najmniej 1,6 mm. Tyle pokazują wskaźniki zużycia TWI w rowkach opony. Przy niższym bieżniku auto nie powinno wyjeżdżać na drogę.'],
        ['Kiedy wymienić opony letnie i zimowe?', 'Najczęściej zaleca się wymianę opon letnich przy około 3 mm bieżnika, a zimowych przy około 4 mm. Poniżej tych wartości wyraźnie wydłuża się droga hamowania na mokrej i ośnieżonej nawierzchni.'],
        ['Jak zmierzyć głębokość bieżnika?', 'Najdokładniej głębokościomierzem, w kilku miejscach na szerokości opony: przy zewnętrznej krawędzi, na środku i przy wewnętrznej krawędzi. Pomocą są też wskaźniki TWI w rowkach.'],
        ['Jak sprawdzić wiek opony?', 'Na boku opony jest kod DOT. Ostatnie cztery cyfry to tydzień i rok produkcji, na przykład 2321 oznacza 23. tydzień 2021 roku. Starsza guma twardnieje, nawet gdy bieżnik jest głęboki.'],
    ];
@endphp

@section('extra_head')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => 'Głębokość bieżnika: minimum prawne i kiedy wymienić opony',
    'datePublished' => '2026-12-08',
    'inLanguage' => 'pl-PL',
    'author' => ['@type' => 'Organization', 'name' => 'CertiCars', 'url' => url('/')],
    'publisher' => ['@type' => 'Organization', 'name' => 'CertiCars', 'url' => url('/')],
    'mainEntityOfPage' => url()->current(),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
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
   <div class="eyebrow light"><a href="{{ route('guides') }}">PORADNIKI</a></div>
   <h1>Głębokość bieżnika:<br><span>minimum i wymiana</span></h1>
   <p>Bieżnik decyduje o drodze hamowania i przyczepności na mokrej nawierzchni. Wyjaśniamy, ile wymagają przepisy, kiedy warto wymienić opony i jak sprawdzić ich stan przy zakupie auta.</p>
  </div>
 </div>
 <svg class="hero-curve" viewBox="0 0 1440 58" preserveAspectRatio="none" aria-hidden="true"><path d="M0 8C390 58 1050 58 1440 8V58H0Z" fill="white"/></svg>
</section>

<section class="seo-sekcja">
 <div class="container">
  <article class="seo-artykul">
   <h2>Minimalna głębokość bieżnika: 1,6 mm</h2>
   <p>W Polsce minimalna głębokość bieżnika opon samochodu osobowego to 1,6 mm. W rowkach opony są wskaźniki zużycia TWI: gdy bieżnik zrówna się z nimi, opona osiągnęła to minimum i trzeba ją wymienić.</p>

   <h2>Kiedy wymienić opony</h2>
   <table class="seo-tabela">
    <thead><tr><th>Opony</th><th>Zalecana wymiana</th></tr></thead>
    <tbody>
     <tr><td>letnie</td><td>przy ok. 3 mm bieżnika</td></tr>
     <tr><td>zimowe</td><td>przy ok. 4 mm bieżnika</td></tr>
     <tr><td>każde</td><td>najpóźniej przy 1,6 mm (minimum z przepisów)</td></tr>
    </tbody>
   </table>
   <p class="seo-przypis">Zalecenia producentów opon i organizacji motoryzacyjnych. Przepisy wymagają tylko minimum 1,6 mm.</p>

   <h2>Jak zmierzyć bieżnik</h2>
   <ul>
    <li>Użyj głębokościomierza i mierz w głównych rowkach opony.</li>
    <li>Sprawdź trzy miejsca na szerokości: zewnętrzną krawędź, środek i wewnętrzną krawędź.</li>
    <li>Nierówne zużycie, na przykład tylko na jednej krawędzi, może oznaczać złą geometrię kół albo niewłaściwe ciśnienie.</li>
    <li>Porównaj opony na jednej osi: powinny mieć podobną głębokość bieżnika.</li>
   </ul>

   <h2>Wiek opony też ma znaczenie</h2>
   <p>Na boku opony jest kod DOT. Ostatnie cztery cyfry to tydzień i rok produkcji, na przykład 2321 to 23. tydzień 2021 roku. Z wiekiem guma twardnieje i traci przyczepność, nawet przy głębokim bieżniku, dlatego przy zakupie auta warto sprawdzić także daty opon.</p>

   <div class="seo-ramka">
    <h3>Stan opon w CertiCheck</h3>
    <p>Przy wybranych autach z naszej oferty sprawdzamy opony i pokazujemy ich stan w ogłoszeniu, razem z pomiarami lakieru i zdjęciami śladów użytkowania. Wiesz, czego się spodziewać, zanim przyjedziesz.</p>
    <div class="actions"><a class="button primary" href="{{ route('certicheck.landing') }}">Czym jest CertiCheck <x-icon name="arrow-right" size="16"/></a><a class="button secondary" href="{{ route('catalog') }}">Oferta aut</a></div>
   </div>
  </article>
 </div>
</section>

@include('partials.seo-faq', ['faqs' => $faqs, 'tytul' => 'Pytania o bieżnik i opony'])
</div>
@endsection
