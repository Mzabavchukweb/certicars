@extends('layouts.public')
{{-- Fraza z Ahrefs: „samochody dostawcze używane” (450/mies., KD 1). Lista: nadwozia z grupy „Bus” (bus, dostawczy). --}}
@section('meta_title_full', 'Samochody dostawcze używane: Stargard, Szczecin | CertiCars')
@section('title', 'Samochody dostawcze używane')
@section('description', 'Używane samochody dostawcze i busy w komisie CertiCars w Lipniku koło Stargardu, blisko Szczecina. Opis stanu, forma sprzedaży w ogłoszeniu, jazda próbna.')
@section('og_title', 'Samochody dostawcze używane | CertiCars')
@section('og_description', 'Używane auta dostawcze i busy z przejrzystym opisem stanu. Komis CertiCars w Lipniku koło Stargardu, blisko Szczecina.')

@php
    $faqs = [
        ['Jakie auta dostawcze macie w ofercie?', 'Aktualne busy i samochody dostawcze są na liście na tej stronie. Oferta się zmienia, dlatego cenę i dostępność zawsze potwierdzamy w ogłoszeniu i przez telefon.'],
        ['Na jaką fakturę kupię auto dostawcze?', 'Forma sprzedaży jest podana w ogłoszeniu każdego auta: faktura VAT-marża, faktura VAT 23% albo umowa kupna-sprzedaży.'],
        ['Czy auta dostawcze mają CertiCheck?', 'CertiCheck przygotowujemy przy wybranych autach. Jeśli auto go ma, w ogłoszeniu znajdziesz pomiary lakieru, stan opon i zdjęcia śladów użytkowania.'],
        ['Czy pomagacie w finansowaniu i ubezpieczeniu?', 'Wyjaśniamy formalności, dokumenty i koszty zakupu. Możemy pomóc w finansowaniu i ubezpieczeniu samochodu.'],
        ['Czy mogę obejrzeć auto i odbyć jazdę próbną?', 'Tak. Zadzwoń pod numer 515 440 623, potwierdzimy dostępność i umówimy oględziny w Lipniku koło Stargardu.'],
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
   <div class="eyebrow light">AUTA DO PRACY I DLA RODZINY</div>
   <h1>Samochody dostawcze<br><span>i busy używane</span></h1>
   <p>Furgony, auta brygadowe i busy osobowe z komisu CertiCars w Lipniku koło Stargardu, blisko Szczecina. W każdym ogłoszeniu dane pojazdu, historia, dokumenty, wyposażenie i forma sprzedaży.</p>
   <div class="actions">
    <a class="button primary" href="#oferta">Zobacz auta dostawcze ({{ $cars->count() }}) <x-icon name="arrow-right" size="16"/></a>
    <a class="button secondary" href="tel:+48515440623">Zadzwoń: 515 440 623</a>
   </div>
  </div>
 </div>
 <svg class="hero-curve" viewBox="0 0 1440 58" preserveAspectRatio="none" aria-hidden="true"><path d="M0 8C390 58 1050 58 1440 8V58H0Z" fill="white"/></svg>
</section>

<section class="seo-sekcja" id="oferta">
 <div class="container">
  <div class="section-intro"><div><div class="eyebrow">AKTUALNA OFERTA</div><h2>Busy i auta dostawcze</h2></div><p>Cenę, zdjęcia, dane i formę sprzedaży każdego auta zobaczysz w ogłoszeniu.</p></div>
  @if($cars->isNotEmpty())
   <div class="seo-lista">
    @foreach($cars as $car)
     <x-car-list-card :car="$car"/>
    @endforeach
   </div>
  @else
   <p>W tej chwili nie mamy aut dostawczych w ofercie. Zadzwoń pod numer 515 440 623, a powiemy, kiedy pojawią się kolejne.</p>
  @endif
  <div class="seo-lista-cta"><a class="button secondary" href="{{ route('catalog') }}">Cała oferta komisu <x-icon name="arrow-right" size="16"/></a></div>
 </div>
</section>

@include('partials.seo-faq', ['faqs' => $faqs, 'tytul' => 'Kupujesz auto dostawcze?'])
</div>
@endsection
