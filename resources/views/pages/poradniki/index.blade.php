@extends('layouts.public')
@section('meta_title_full', 'Poradniki: jak sprawdzić auto używane | CertiCars')
@section('title', 'Poradniki')
@section('description', 'Poradniki CertiCars o sprawdzaniu auta używanego przed zakupem: grubość lakieru i pomiar miernikiem, głębokość bieżnika i wiek opon.')
@section('og_title', 'Poradniki: jak sprawdzić auto używane')
@section('og_description', 'Grubość lakieru, głębokość bieżnika i wiek opon: na co patrzeć przy zakupie auta używanego.')

@section('styles')
@include('partials.onas-styl')
@include('partials.seo-styl')
@endsection

@section('content')
<div class="onas">
<section class="hero seo-hero">
 <div class="container hero-inner">
  <div class="hero-copy">
   <div class="eyebrow light">PORADNIKI CERTICARS</div>
   <h1>Jak sprawdzić<br><span>auto używane</span></h1>
   <p>Krótkie poradniki o tym, co mierzymy w CertiCheck i na co samemu zwrócić uwagę przy oględzinach samochodu.</p>
  </div>
 </div>
 <svg class="hero-curve" viewBox="0 0 1440 58" preserveAspectRatio="none" aria-hidden="true"><path d="M0 8C390 58 1050 58 1440 8V58H0Z" fill="white"/></svg>
</section>

<section class="seo-sekcja">
 <div class="container">
  <div class="seo-karty">
   @foreach($guides as $slug => $tytul)
   <a class="seo-karta" href="{{ route('guide', $slug) }}"><x-icon name="{{ $slug === 'grubosc-lakieru' ? 'paint-roller' : 'circle-dot' }}" size="22"/><h3>{{ $tytul }}</h3><p>Czytaj poradnik <x-icon name="arrow-right" size="14"/></p></a>
   @endforeach
  </div>
 </div>
</section>
</div>
@endsection
