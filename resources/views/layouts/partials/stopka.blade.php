{{-- Stopka serwisu: wspólna dla layouts.public i strony ogłoszenia; style w public/css/stopka.css. --}}
<footer class="footer" id="kontakt">
    {{-- Bottom-left ambient glow (top-right glow comes from .footer::after). --}}
    <div class="footer-glow-bl" aria-hidden="true"></div>

    {{-- Brand row. --}}
    <div class="footer-top">
        <a href="{{ route('home') }}" class="footer-logo">
            <svg class="footer-logo-badge" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z" fill="#0066ff"/><path d="M9 12l2 2 4-4" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span class="footer-logo-text">Certi<span>Cars</span></span>
        </a>
    </div>

    <div class="footer-in">
        {{-- Col 1: O CertiCars — description + opening hours card. --}}
        <div class="footer-brand">
            <h3>O CertiCars</h3>
            <p>Samochody używane z jasnym opisem stanu, pochodzenia i wyposażenia. Przy wybranych pojazdach dostępny jest rozszerzony raport CertiCheck, który pomaga lepiej ocenić auto jeszcze przed przyjazdem.</p>
            <div class="footer-hours-card">
                <div class="footer-hours-head">
                    <span class="footer-hours-head-ico"><x-icon name="clock" size="13"/></span>
                    <span>Godziny otwarcia</span>
                </div>
                <div class="footer-hours">
                    <div class="footer-hours-row"><span>Poniedziałek – Piątek</span><span class="val">9:00 – 18:00</span></div>
                    <div class="footer-hours-row"><span>Sobota – Niedziela</span><span class="val">10:00 – 15:00</span></div>
                </div>
            </div>
        </div>

        {{-- Col 2: Kontakt — phone / email / address + map preview card. --}}
        <div>
            <h3>Kontakt</h3>
            <div class="footer-contact-item">
                <div class="footer-contact-icon"><x-icon name="phone" size="14"/></div>
                <div class="footer-contact-body">
                    <span class="footer-contact-label">Telefon</span>
                    <a href="tel:+48515440623" class="footer-contact-value">+48 515 440 623</a>
                </div>
            </div>
            <div class="footer-contact-item">
                <div class="footer-contact-icon"><x-icon name="mail" size="14"/></div>
                <div class="footer-contact-body">
                    <span class="footer-contact-label">E-mail</span>
                    <a href="mailto:kontakt@certicars.pl" class="footer-contact-value">kontakt@certicars.pl</a>
                </div>
            </div>
            <div class="footer-contact-item">
                <div class="footer-contact-icon"><x-icon name="map-pin" size="14"/></div>
                <div class="footer-contact-body">
                    <span class="footer-contact-label">Adres</span>
                    <span class="footer-contact-value">Lipnik</span>
                </div>
            </div>

            {{-- Map moved OUT of the Kontakt column. It now lives in
                 its own full-width .footer-map-row below the column
                 grid so the location reads as a proper preview
                 instead of a thumbnail. --}}
        </div>

        {{-- Col 3: Nawigacja. --}}
        <div>
            <h3>Nawigacja</h3>
            <ul class="footer-nav-list">
                <li><a href="{{ route('home') }}"><x-icon name="chevron-right" size="11"/>Strona główna</a></li>
                <li><a href="{{ route('catalog') }}"><x-icon name="chevron-right" size="11"/>Oferta samochodów</a></li>
                <li><a href="{{ route('seo.szczecin') }}"><x-icon name="chevron-right" size="11"/>Auta używane pod Szczecinem</a></li>
                <li><a href="{{ route('seo.dostawcze') }}"><x-icon name="chevron-right" size="11"/>Samochody dostawcze</a></li>
                <li><a href="{{ route('certicheck.landing') }}"><x-icon name="chevron-right" size="11"/>CertiCheck</a></li>
                <li><a href="{{ route('guides') }}"><x-icon name="chevron-right" size="11"/>Poradniki</a></li>
                <li><a href="{{ route('about') }}"><x-icon name="chevron-right" size="11"/>Jak wygląda zakup</a></li>
                <li><a href="{{ route('about') }}"><x-icon name="chevron-right" size="11"/>O nas</a></li>
                <li><a href="{{ route('contact') }}"><x-icon name="chevron-right" size="11"/>Kontakt</a></li>
            </ul>
        </div>

        {{-- Col 4: Informacje. --}}
        <div>
            <h3>Informacje</h3>
            <ul class="footer-nav-list">
                <li><a href="{{ route('privacy') }}"><x-icon name="chevron-right" size="11"/>Polityka prywatności</a></li>
                <li><a href="{{ route('terms') }}"><x-icon name="chevron-right" size="11"/>Regulamin</a></li>
                <li><a href="{{ route('cookies') }}"><x-icon name="chevron-right" size="11"/>Pliki cookies</a></li>
            </ul>
        </div>
    </div>

    {{-- Wide location row. 2×2 OpenStreetMap tile mosaic centred
         on the CertiCars pin (53.3502947 N, 14.9399374 E). Tiles
         load as plain <img> tags over img-src 'https:' — no
         iframe, no API key, no CSP changes, no env vars. A bold
         blue drop-pin sits dead-centre with a "CertiCars" badge
         hanging below it like a Google-Maps label. --}}
    <div class="footer-map-row">
        <div class="footer-map-card">
            <div class="footer-map-tiles" aria-hidden="true">
                @foreach([[0,17741],[1,17742],[2,17743],[3,17744],[4,17745],[5,17746]] as [$ci,$tx])
                    <img class="footer-map-tile r0 c{{ $ci }}" src="https://tile.openstreetmap.org/15/{{ $tx }}/10620.png" alt="" loading="lazy" decoding="async" width="256" height="256" onerror="this.style.display='none'">
                    <img class="footer-map-tile r1 c{{ $ci }}" src="https://tile.openstreetmap.org/15/{{ $tx }}/10621.png" alt="" loading="lazy" decoding="async" width="256" height="256" onerror="this.style.display='none'">
                @endforeach
            </div>
            <div class="footer-map-overlay" aria-hidden="true"></div>
            <div class="footer-map-marker" aria-label="Lokalizacja: CertiCars">
                <span class="footer-map-marker-pin" aria-hidden="true">
                    <x-icon name="map-pin" size="46" :strokeWidth="2"/>
                </span>
                <span class="footer-map-marker-label">CertiCars</span>
            </div>
        </div>
    </div>

    {{-- Legal bar — 3 zones: copyright | civil-code disclaimer | verified dealer pill. --}}
    <div class="footer-btm">
        <span class="footer-btm-left">
            <x-icon name="shield-check" size="13"/>
            © {{ date('Y') }} CertiCars. Wszelkie prawa zastrzeżone.
        </span>
        <span class="footer-btm-mid">
            <x-icon name="info" size="13"/>
            Treści na stronie mają charakter informacyjny i nie stanowią oferty w rozumieniu art. 66 §1 Kodeksu cywilnego.
        </span>
        <span class="footer-btm-verified">
            <x-icon name="badge-check" size="13"/>
            Zweryfikowany dealer
        </span>
    </div>
</footer>
