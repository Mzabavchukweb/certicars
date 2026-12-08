{{-- Pytania i odpowiedzi na stronach SEO; dane FAQPage w <head> buduje sama strona z tej samej tablicy $faqs. --}}
<section class="seo-sekcja" id="pytania">
 <div class="container">
  <div class="section-intro"><div><div class="eyebrow">PYTANIA I ODPOWIEDZI</div><h2>{{ $tytul ?? 'Najczęstsze pytania' }}</h2></div></div>
  <div class="seo-faq-lista">
   @foreach($faqs as [$pytanie, $odpowiedz])
   <details><summary>{{ $pytanie }}<x-icon name="chevron-down" size="18"/></summary><p>{{ $odpowiedz }}</p></details>
   @endforeach
  </div>
 </div>
</section>
