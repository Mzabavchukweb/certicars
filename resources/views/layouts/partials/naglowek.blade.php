{{-- Nagłówek serwisu: pasek kontaktowy, menu i menu mobilne. Używają go layouts.public i strona ogłoszenia;
     style w public/css/naglowek.css, zachowanie w public/js/naglowek.js. --}}
<div class="topbar" role="complementary">
    <div class="topbar-in">
        <div class="topbar-left">
            <a href="tel:+48515440623">
                <x-icon name="phone" size="14" class="tb-ico"/>
                <span class="tb-strong">+48 515 440 623</span>
            </a>
            <span class="tb-sep"></span>
            <a href="mailto:kontakt@certicars.pl" class="tb-hide-lg">
                <x-icon name="mail" size="14" class="tb-ico"/>
                kontakt@certicars.pl
            </a>
        </div>
        <div class="topbar-right">
            <span class="tb-item tb-hide-lg">
                <x-icon name="clock" size="14" class="tb-ico"/>
                Pn–Pt <span class="tb-strong">9:00–18:00</span>
                <span style="opacity:.55;margin:0 4px">·</span>
                Sb–Nd <span class="tb-strong">10:00–15:00</span>
            </span>
            <span class="tb-sep tb-hide-lg"></span>
            <span class="tb-item">
                <x-icon name="map-pin" size="14" class="tb-ico"/>
                Lipnik
            </span>
        </div>
    </div>
</div>

<header class="header" id="siteHeader">
    <div class="header-in">
        <a href="{{ route('home') }}" class="header-logo" aria-label="CertiCars — strona główna">
            <svg class="header-logo-badge" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z" fill="#0066ff"/>
                <path d="M9 12l2 2 4-4" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span class="header-logo-wordmark">Certi<span>Cars</span></span>
            <span class="header-logo-sep" aria-hidden="true"></span>
            <span class="header-logo-tagline" aria-label="Sprawdzone samochody używane">
                <span>Sprawdzone</span>
                <span>samochody używane</span>
            </span>
        </a>

        <nav class="header-nav" aria-label="Główna nawigacja">
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home')?'active':'' }}">Strona główna</a>
            <a href="{{ route('catalog') }}" class="nav-link {{ request()->routeIs('catalog*')?'active':'' }}">Oferta</a>
            <a href="{{ route('certicheck.landing') }}" class="nav-link {{ request()->routeIs('certicheck.landing')?'active':'' }}">CertiCheck</a>
            <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about')?'active':'' }}">O nas</a>
            <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact')?'active':'' }}">Kontakt</a>
            <a href="{{ route('favorites') }}" class="nav-link {{ request()->routeIs('favorites')?'active':'' }}" id="navFavLink" style="display:flex;align-items:center;gap:6px">
                Obserwowane
                <span id="navFavBadge" style="display:none;background:var(--orange);color:#fff;font-size:10px;font-weight:800;min-width:18px;height:18px;border-radius:50px;padding:0 5px;align-items:center;justify-content:center">0</span>
            </a>
        </nav>

        <a href="{{ route('catalog') }}" class="header-cta"><i data-lucide="search" aria-hidden="true"></i> Znajdź auto</a>

        <button class="mmb" type="button" aria-label="Otwórz menu" aria-expanded="false" aria-controls="navMobile" onclick="cmToggle(this)">
            <span class="mmb-bars" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
    </div>

    <nav class="nav-mobile" id="navMobile" aria-label="Menu mobilne">
        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home')?'active':'' }}">
            <x-icon name="home" size="16"/>
            Strona główna
        </a>
        <a href="{{ route('catalog') }}" class="nav-link {{ request()->routeIs('catalog*')?'active':'' }}">
            <x-icon name="car" size="16"/>
            Oferta samochodów
        </a>
        <a href="{{ route('certicheck.landing') }}" class="nav-link {{ request()->routeIs('certicheck.landing')?'active':'' }}">
            <x-icon name="badge-check" size="16"/>
            CertiCheck
        </a>
        <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about')?'active':'' }}">
            <x-icon name="info" size="16"/>
            O nas
        </a>
        <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact')?'active':'' }}">
            <x-icon name="phone" size="16"/>
            Kontakt
        </a>
        <a href="{{ route('favorites') }}" class="nav-link" id="navMobFavLink" style="position:relative">
            <x-icon name="heart" size="16"/>
            Obserwowane
            <span id="navMobFavCount" style="background:#0066ff;color:#fff;font-size:11px;font-weight:700;min-width:20px;height:20px;border-radius:10px;display:none;align-items:center;justify-content:center;padding:0 6px;margin-left:auto">0</span>
        </a>
        <a href="{{ route('catalog') }}" class="nav-link nav-mobile-cta">
            <x-icon name="search" size="16"/>
            Znajdź auto
        </a>
        <div class="nav-mobile-contact">
            <a href="tel:+48515440623">
                <x-icon name="phone" size="16"/>
                +48 515 440 623
            </a>
            <a href="mailto:kontakt@certicars.pl">
                <x-icon name="mail" size="16"/>
                kontakt@certicars.pl
            </a>
        </div>
    </nav>
</header>
