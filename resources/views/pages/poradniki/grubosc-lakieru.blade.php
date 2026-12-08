@extends('layouts.public')
{{-- Frazy z Ahrefs: „miernik grubości lakieru” (900/mies.), „grubość lakieru” (150), „pomiar grubości lakieru” (80), „jaka powinna być grubość lakieru” (30). --}}
@section('meta_title_full', 'Grubość lakieru: normy, pomiar i miernik | CertiCars')
@section('title', 'Grubość lakieru')
@section('description', 'Jaka grubość lakieru jest typowa dla fabrycznej powłoki, jak mierzyć miernikiem i jak czytać wyniki przed zakupem auta używanego. Poradnik CertiCars.')
@section('og_title', 'Grubość lakieru: normy, pomiar i miernik')
@section('og_description', 'Typowa grubość fabrycznego lakieru, jak mierzyć i jak czytać wyniki przed zakupem auta używanego.')
@section('og_type', 'article')

@php
    $faqs = [
        ['Jaka powinna być grubość fabrycznego lakieru?', 'W większości aut fabryczna powłoka ma zwykle od około 80 do 150–160 µm. Dokładny zakres zależy od producenta, modelu i elementu, dlatego ważniejsze od pojedynczej liczby jest porównanie elementów tego samego auta.'],
        ['Od jakiej grubości lakier był poprawiany?', 'Odczyty wyraźnie wyższe od reszty auta, orientacyjnie powyżej 200–250 µm, zwykle oznaczają dodatkową warstwę lakieru. Bardzo wysokie wartości, rzędu kilkuset mikrometrów, mogą wskazywać na szpachlę.'],
        ['Czy miernik zmierzy lakier na zderzaku?', 'Zwykły miernik do stali i aluminium nie mierzy powłoki na tworzywach sztucznych, czyli zwykle na zderzakach. Do tego potrzebny jest miernik ultradźwiękowy.'],
        ['Czy wyższy odczyt oznacza, że auto było po wypadku?', 'Nie zawsze. Element mógł być lakierowany po zarysowaniu albo poprawiany jeszcze w fabryce. Wynik warto zestawić z oględzinami, dokumentami i rozmową ze sprzedawcą.'],
    ];
@endphp

@section('extra_head')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => 'Grubość lakieru: jakie wartości są normalne i jak mierzyć',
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
   <h1>Grubość lakieru:<br><span>normy i pomiar</span></h1>
   <p>Pomiar grubości lakieru to jeden z najprostszych sposobów, żeby sprawdzić, czy elementy auta były lakierowane ponownie. Wyjaśniamy, jakie wartości są typowe i jak czytać wyniki.</p>
  </div>
 </div>
 <svg class="hero-curve" viewBox="0 0 1440 58" preserveAspectRatio="none" aria-hidden="true"><path d="M0 8C390 58 1050 58 1440 8V58H0Z" fill="white"/></svg>
</section>

<section class="seo-sekcja">
 <div class="container">
  <article class="seo-artykul">
   <h2>W czym mierzy się grubość lakieru</h2>
   <p>Grubość powłoki lakierniczej podaje się w mikrometrach (µm). Jeden mikrometr to tysięczna część milimetra, więc 100 µm to 0,1 mm. Powłoka fabryczna składa się z kilku warstw: podkładu, lakieru bazowego i lakieru bezbarwnego.</p>

   <h2>Jaka grubość lakieru jest typowa</h2>
   <p>Poniższe zakresy są orientacyjne. Producenci stosują różne grubości, a nawet w jednym aucie dach, maska i drzwi mogą się różnić o kilkadziesiąt mikrometrów.</p>
   <table class="seo-tabela">
    <thead><tr><th>Odczyt</th><th>Co zwykle oznacza</th></tr></thead>
    <tbody>
     <tr><td>ok. 80–160 µm</td><td>typowa powłoka fabryczna</td></tr>
     <tr><td>ok. 160–250 µm</td><td>możliwa dodatkowa warstwa lakieru, warto porównać z sąsiednimi elementami</td></tr>
     <tr><td>powyżej ok. 250 µm</td><td>element najpewniej lakierowany ponownie</td></tr>
     <tr><td>kilkaset µm i więcej</td><td>możliwa szpachla pod lakierem</td></tr>
    </tbody>
   </table>
   <p class="seo-przypis">Najważniejsze jest porównanie: lewe i prawe drzwi, błotniki, progi. Jeden element wyraźnie grubszy od reszty mówi więcej niż sama liczba.</p>

   <h2>Jak mierzyć lakier miernikiem</h2>
   <ul>
    <li>Mierz w kilku punktach każdego elementu, nie w jednym miejscu.</li>
    <li>Porównuj elementy symetryczne po obu stronach auta.</li>
    <li>Sprawdź, czy miernik obsługuje stal i aluminium: na aluminiowych elementach potrzebny jest pomiar wiroprądowy.</li>
    <li>Na zderzakach i innych częściach z tworzywa zwykły miernik nic nie pokaże.</li>
    <li>Czysta i sucha powierzchnia daje dokładniejszy odczyt.</li>
   </ul>

   <h2>Wyższy odczyt to nie zawsze wypadek</h2>
   <p>Element mógł być lakierowany po zarysowaniu, obiciu na parkingu albo poprawiany jeszcze w fabryce. Pomiar to wskazówka, a nie wyrok. Zestaw go z oględzinami szczelin i kolorów, dokumentami i historią auta, a w razie wątpliwości z opinią serwisu.</p>

   <div class="seo-ramka">
    <h3>Pomiary lakieru w CertiCheck</h3>
    <p>Przy wybranych autach z naszej oferty mierzymy grubość lakieru w punktach kontrolnych i pokazujemy wyniki w ogłoszeniu, razem ze stanem opon i zdjęciami śladów użytkowania. Wyniki zobaczysz, zanim przyjedziesz na oględziny.</p>
    <div class="actions"><a class="button primary" href="{{ route('certicheck.landing') }}">Czym jest CertiCheck <x-icon name="arrow-right" size="16"/></a><a class="button secondary" href="{{ route('catalog') }}">Oferta aut</a></div>
   </div>
  </article>
 </div>
</section>

@include('partials.seo-faq', ['faqs' => $faqs, 'tytul' => 'Pytania o grubość lakieru'])
</div>
@endsection
