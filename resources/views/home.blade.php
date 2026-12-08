@extends('layouts.public')
{{-- meta_title_full nadpisuje CALY <title>. Uzyte zamiast @section('title'),
     bo layout doklejalby " — CertiCars" z polpauza, a tu ma byc "|". --}}
@section('meta_title_full','Komis samochodowy Stargard: auta używane | CertiCars')
@section('title','Komis samochodowy Stargard: auta używane')
@section('description','Komis samochodowy w Lipniku koło Stargardu: sprawdzone samochody używane, osobowe i dostawcze. Przejrzysty opis, jazda próbna, przy wybranych autach CertiCheck.')
{{-- og_title / og_description zasilaja zarowno metatagi og:*, jak i twitter:*
     (patrz layout). Bez tego link wklejony na FB czy Messengera pokazywalby
     domyslne teksty z layoutu, niespojne z title i description powyzej. --}}
@section('og_title','Komis samochodowy Stargard: auta używane | CertiCars')
@section('og_description','Komis samochodowy w Lipniku koło Stargardu: sprawdzone samochody używane, osobowe i dostawcze. Przejrzysty opis, jazda próbna, przy wybranych autach CertiCheck.')

@section('extra_head')
    <link rel="preload" as="image" href="/img/hero.png" fetchpriority="high">
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => 'CertiCars',
        'url' => url('/'),
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => url('/samochody').'?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>
@endsection

@section('styles')
/* HERO — full-bleed illustration background, text overlay on left */
.hero-wrap{background:#0a1838;padding:0}
.hero{position:relative;color:#fff;overflow:hidden;margin-bottom:0;min-height:620px;background:#0a1838}
.hero::before{content:'';position:absolute;inset:0;background-image:url('/img/hero.png');background-size:cover;background-position:center right;background-repeat:no-repeat;z-index:1}
.hero::after{content:'';position:absolute;inset:0;background:linear-gradient(90deg,#0a1838 0%,rgba(10,24,56,.92) 28%,rgba(10,24,56,.55) 48%,rgba(10,24,56,.1) 68%,rgba(10,24,56,0) 100%);z-index:2}
.hero-in{position:relative;z-index:3;padding:100px 24px 120px;max-width:1200px;margin:0 auto;min-height:620px;display:flex;flex-direction:column;justify-content:center}
.hero-text{max-width:560px;position:relative;z-index:2}
.hero-text h1{font-size:64px;font-weight:900;line-height:1;letter-spacing:-2px;margin-bottom:24px}
.hero-text h1 .line1{color:#fff;display:block}
.hero-text h1 .line2{color:var(--blue);display:block}
.hero-text .lead{font-size:16px;color:rgba(255,255,255,.78);max-width:460px;margin-bottom:36px;line-height:1.65;font-weight:400}
.hero-text .lead a{color:#4ea3ff;font-weight:600;text-decoration:none;border-bottom:1px dotted rgba(78,163,255,.5)}
.hero-text .lead a:hover{border-bottom-color:#4ea3ff}
.hero-text .hero-ctas{display:flex;align-items:center;gap:20px;flex-wrap:wrap}
.hero-text .btn{padding:15px 26px;font-size:15px;border-radius:12px;box-shadow:0 8px 24px rgba(0,102,255,.4);font-weight:700;letter-spacing:.1px;display:inline-flex;align-items:center;gap:8px}
.hero-text .btn:hover{transform:translateY(-2px);box-shadow:0 12px 32px rgba(0,102,255,.5)}
.hero-text .btn svg{width:16px;height:16px;stroke-width:2.4}
.hero-secondary-link{color:rgba(255,255,255,.75);font-size:14px;font-weight:500;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:color .15s}
.hero-secondary-link:hover{color:#fff}
.hero-secondary-link svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2.2}
.hero-trust{display:flex;gap:28px;margin-top:28px;padding-top:28px;border-top:1px solid rgba(255,255,255,.12)}
.hero-trust-item{display:flex;flex-direction:column;gap:2px}
.hero-trust-item strong{font-size:22px;font-weight:800;color:#fff;letter-spacing:-.5px;line-height:1}
.hero-trust-item span{font-size:12px;color:rgba(255,255,255,.55);font-weight:400}




/* SEARCH FORM */
.hero-search-wrap{position:relative;margin-top:-90px;z-index:4;padding-bottom:0}
.hero-search{background:#fff;border-radius:22px;box-shadow:0 24px 64px rgba(0,0,0,.16),0 4px 16px rgba(0,0,0,.06);padding:32px 40px 32px;max-width:1200px;margin:0 auto}

/* Header row */
.hero-search-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px}
.hero-search-title{font-family:var(--font-body);font-size:20px;font-weight:800;color:#000;letter-spacing:-.3px;display:flex;align-items:center;gap:10px}
.hero-search-badge{background:var(--blue);color:#fff;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;letter-spacing:.2px}
.hero-search-nav{display:flex;gap:4px}
.hero-search-nav a,.hero-search-nav button{font-family:var(--font-body);font-size:13px;font-weight:600;color:var(--text-3);background:none;border:none;cursor:pointer;padding:6px 14px;border-radius:8px;text-decoration:none;transition:all .15s}
.hero-search-nav a:hover,.hero-search-nav button:hover{color:var(--text);background:var(--bg)}
.hero-search-nav a.active,.hero-search-nav button.active{color:var(--blue);background:var(--blue-bg)}

/* Fields row */
.hero-search-fields{display:grid;grid-template-columns:repeat(4,1fr);border:1.5px solid var(--border-l);border-radius:14px;overflow:hidden;margin-bottom:16px}
.hero-search-field{padding:14px 20px;border-right:1.5px solid var(--border-l);position:relative}
.hero-search-field:last-child{border-right:none}
.hero-search-field:focus-within{background:var(--bg)}
.hero-search-field label{display:block;font-family:var(--font-body);font-size:10px;font-weight:700;color:var(--text-3);text-transform:uppercase;letter-spacing:.6px;margin-bottom:5px}
.hero-search-field select,.hero-search-field input{width:100%;border:none;outline:none;font-family:var(--font-body);font-size:14px;font-weight:600;color:var(--text);background:transparent;padding:0;appearance:none;line-height:1.3}
.hero-search-field select{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23aaa' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 0 center;padding-right:18px}
.hero-search-field input::placeholder{color:#9CA3AF;font-weight:400}

/* Bottom row */
.hero-search-bottom{display:flex;align-items:center;justify-content:space-between;padding-top:4px}
.hero-search-reset{font-family:var(--font-body);font-size:13px;color:var(--text-3);font-weight:500;text-decoration:none;transition:color .15s;background:none;border:none;cursor:pointer;padding:0}
.hero-search-reset:hover{color:var(--text)}
.hero-search-submit{height:48px;padding:0 32px;border-radius:50px;background:var(--blue);color:#fff;border:none;display:inline-flex;align-items:center;gap:9px;cursor:pointer;transition:all .2s;font-family:var(--font-body);font-size:14px;font-weight:700;white-space:nowrap;letter-spacing:.1px}
.hero-search-submit:hover{background:var(--blue-h);box-shadow:0 8px 24px rgba(0,102,255,.35);transform:translateY(-1px)}
.hero-search-submit svg{width:16px;height:16px;stroke:#fff;fill:none;stroke-width:2.5}

/* ============ JAK WYGLĄDA ZAKUP — purchase process section ============
   Dark premium block. Five step-cards in one row on desktop, a benefits
   strip below, and a primary CTA at the bottom. Real component. */
.cs-jwz{position:relative;background:linear-gradient(180deg,#0a1a3c 0%,#11264f 100%);color:#fff;padding:76px 0;overflow:hidden;isolation:isolate}
.cs-jwz::before{content:'';position:absolute;top:-30%;right:-8%;width:55%;height:120%;background:radial-gradient(ellipse 50% 50% at 50% 50%,rgba(0,102,255,.28) 0%,rgba(0,102,255,.08) 40%,rgba(0,102,255,0) 70%);pointer-events:none;z-index:0}
.cs-jwz::after{content:'';position:absolute;bottom:-25%;left:-6%;width:50%;height:90%;background:radial-gradient(ellipse 50% 50% at 50% 50%,rgba(78,163,255,.18) 0%,rgba(78,163,255,.06) 45%,rgba(78,163,255,0) 70%);pointer-events:none;z-index:0}
.cs-jwz > .container{position:relative;z-index:1}
.cs-jwz-inner{max-width:1320px;margin:0 auto}
.cs-jwz-head{text-align:center;margin-bottom:44px}
.cs-jwz-kicker{display:inline-flex;align-items:center;gap:8px;font-size:11px;font-weight:800;color:#7eb3ff;text-transform:uppercase;letter-spacing:1.6px;margin-bottom:14px}
.cs-jwz-kicker::before,.cs-jwz-kicker::after{content:'';width:24px;height:1.5px;background:#7eb3ff;border-radius:1px}
.cs-jwz-head h2{font-size:40px;font-weight:900;color:#fff;letter-spacing:-.9px;line-height:1.1;margin:0 0 14px;max-width:760px;margin-left:auto;margin-right:auto}
.cs-jwz-head p{font-size:15px;color:rgba(255,255,255,.7);line-height:1.6;margin:0;max-width:620px;margin-left:auto;margin-right:auto}

/* Timeline: 5 numerowanych wezlow na wspolnej linii, pod nimi ikona, tytul
   i opis. Bez kart — rozna dlugosc opisow nie psuje ukladu, a linia daje
   plynny przeplyw 01 -> 05. Ponizej 1024px os zmienia sie w pionowa. */
.cs-jwz-steps{position:relative;display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:28px;margin-bottom:44px;align-items:start}
.cs-jwz-steps::before{content:'';position:absolute;top:26px;left:10%;right:10%;height:2px;background:linear-gradient(90deg,rgba(126,179,255,0),rgba(126,179,255,.5) 12%,rgba(126,179,255,.5) 88%,rgba(126,179,255,0));z-index:0}
.cs-jwz-step{position:relative;display:flex;flex-direction:column;align-items:center;text-align:center}
.cs-jwz-node{position:relative;z-index:1;flex-shrink:0;width:52px;height:52px;border-radius:50%;background:#0066ff;color:#fff;font-size:16px;font-weight:800;letter-spacing:.3px;display:flex;align-items:center;justify-content:center;box-shadow:0 0 0 6px rgba(0,102,255,.16),0 10px 26px rgba(0,102,255,.45);margin-bottom:26px}
.cs-jwz-step-ico{width:46px;height:46px;border-radius:13px;background:rgba(255,255,255,.07);border:1px solid rgba(126,179,255,.24);color:#7eb3ff;display:flex;align-items:center;justify-content:center;margin:0 auto 14px}
.cs-jwz-step-ico svg,.cs-jwz-step-ico i[data-lucide]{width:22px;height:22px;stroke:currentColor;fill:none;stroke-width:1.8}
.cs-jwz-step h3{font-size:17px;font-weight:800;color:#fff;letter-spacing:-.3px;margin:0 0 9px;line-height:1.25}
.cs-jwz-step p{font-size:13.5px;color:rgba(255,255,255,.66);line-height:1.62;margin:0;max-width:240px}

.cs-jwz-benefits{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:28px}
.cs-jwz-benefit{display:flex;align-items:center;gap:10px;background:rgba(255,255,255,.06);border:1px solid rgba(126,179,255,.18);border-radius:12px;padding:12px 16px;color:#fff;font-size:13px;font-weight:600}
.cs-jwz-benefit-ico{flex-shrink:0;width:30px;height:30px;border-radius:8px;background:rgba(78,163,255,.15);border:1px solid rgba(78,163,255,.3);color:#7eb3ff;display:flex;align-items:center;justify-content:center}
.cs-jwz-benefit-ico svg,.cs-jwz-benefit-ico i[data-lucide]{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2}

.cs-jwz-cta-wrap{text-align:center}
.cs-jwz-cta{display:inline-flex;align-items:center;gap:9px;background:#0066ff;color:#fff;padding:15px 26px;border-radius:12px;font-size:15px;font-weight:700;text-decoration:none;transition:all .18s ease;box-shadow:0 6px 20px rgba(0,102,255,.4)}
.cs-jwz-cta:hover{background:#0052cc;box-shadow:0 8px 26px rgba(0,102,255,.5);transform:translateY(-1px);color:#fff}
.cs-jwz-cta svg,.cs-jwz-cta i[data-lucide]{width:17px;height:17px;stroke:currentColor;fill:none;stroke-width:2.2}

/* ============ CERTICHECK SECTION (homepage, redesigned) ============ */
/* Tło sekcji — jednolity, delikatny niebieski light. Bez agresywnego
   diagonalnego gradientu. Radial „spotlight" za bohaterem tworzy
   naturalną poświatę która płynnie łączy PNG z tłem sekcji (patrz
   .cs-cc::after). */
.cs-cc{position:relative;background:#eef2fa;padding:0;overflow:hidden;isolation:isolate}
.cs-cc::before{content:'';position:absolute;inset:0;background:linear-gradient(180deg,#f4f6fc 0%,#eef2fa 40%,#e8edf7 100%);pointer-events:none;z-index:0}
/* Spotlight za bohaterem — duża soft radial która wypełnia się dokładnie
   za PNG bohatera po prawej. Kolory dopasowane do PNG (samples: outer
   #c1d1f7, inner #e0e4f9). Efekt „aureola" która wciąga PNG w sekcję. */
.cs-cc::after{content:'';position:absolute;top:50%;right:-4%;transform:translateY(-50%);width:52%;height:110%;background:radial-gradient(ellipse 55% 60% at 50% 50%,rgba(202,215,246,.6) 0%,rgba(202,215,246,.35) 35%,rgba(202,215,246,.12) 60%,rgba(202,215,246,0) 85%);pointer-events:none;z-index:0}
/* Full-bleed layout - .container jest nadpisany, sekcja rozciaga sie
   od lewej do prawej krawedzi viewportu jak w reference screenshot.
   Content i cards maja padding-left od krawedzi, bohater siega do
   prawej krawedzi bez padding-right. */
.cs-cc > .container{position:relative;z-index:1;max-width:none;width:100%;padding:0}
/* Grid jest FULL-BLEED (bez max-width) i to jest celowe: PNG bohatera ma
   wlasne, prostokatne tlo. Gdy grid konczyl sie na 1800px, prawy brzeg zdjecia
   wypadal na srodku ekranu i bylo widac pionowe odciecie blekitu. Przy pelnej
   szerokosci brzeg wychodzi poza viewport i szew znika.
   Ultrawide zabezpieczaja SUFITY na kolumnach: bohater nigdy szerszy niz 720px
   (przy 1.25fr na 2560px dostawal ~1000px i cover scinal mu glowe), tekst i
   karty tez maja gorne ograniczenia, zeby linie nie robily sie nieczytelne.
   NIE wstawiac sztywnego px na kolumne bohatera bez minmax: przy 1380px
   (typowe okno Chrome na 15" Retina) 560px zjadalo polowe i sciskalo karty.
   Proporcje wg reference: tekst ~23%, karty ~39%, bohater ~29%. */
.cs-cc-grid{width:100%;max-width:1560px;margin:0 auto;padding-left:clamp(24px,4vw,72px);display:grid;grid-template-columns:minmax(0,.78fr) minmax(0,1.3fr) minmax(0,1fr);grid-template-areas:"content cards hero";gap:12px 28px;align-items:center;
    /* align-content:center — bez tego nadmiar wysokosci sekcji (bohater ma
       min-height:700px) rozpycha wiersze i ramka z disclaimerem zjezdza na
       stopke. Teraz tekst + ramka trzymaja sie razem, wysrodkowane. */
    grid-template-rows:auto;align-content:center}
/* align-self:end — wiersz jest wyzszy od tekstu (wysokosc dyktuja karty), a
   align-items:center zostawialo pod tekstem duza dziure przed ramka
   disclaimera. Dosuniety do dolu wiersza tekst styka sie z ramka. */
.cs-cc-left{grid-area:content;align-self:center;padding:56px 0}
/* Srodkowa kolumna: etykieta nad kafelkami, disclaimer pod nimi. */
.cs-cc-mid{grid-area:cards;align-self:center;padding:56px 0;display:flex;flex-direction:column;gap:18px;min-width:0}
.cs-cc-mid-label{display:flex;align-items:center;gap:10px;font-size:12.5px;font-weight:800;color:#0066ff;text-transform:uppercase;letter-spacing:1.4px;line-height:1}
.cs-cc-mid-label::before{content:'';flex-shrink:0;width:4px;height:17px;border-radius:2px;background:#0066ff}
.cs-cc-hero{grid-area:hero;align-self:stretch}
/* Bohater wypełnia CAŁĄ prawą kolumnę (align-self:stretch + absolutny img
   z object-fit:cover). Sekcja przycina PNG: góra tuż nad głową, dół na
   wysokości kolan — dokładnie jak w reference. Bohater dochodzi do prawej
   krawedzi viewportu (bez margin-left / padding-right). */
/* max-width + justify-self:end — bohater ma sufit szerokosci (inaczej na
   3840px cover scinalby mu glowe), ale zostaje PRZYKLEJONY do prawej krawedzi
   viewportu. Dzieki temu prawy brzeg PNG zawsze wypada poza ekranem i nie
   widac pionowego odciecia jego tla.
   Maska siedzi na KONTENERZE, nie na <img>, bo obrazek jest od niego szerszy
   (patrz nizej) — na img lewy fade wypadlby poza widocznym obszarem. */
/* Grid jest wycentrowany i ograniczony do 1560px, wiec na szerokich ekranach
   konczy sie przed krawedzia viewportu. Ujemny margines wypycha bohatera z
   powrotem NA te krawedz — inaczej prawy brzeg PNG (ktory ma wlasne,
   prostokatne tlo) wypadalby w srodku ekranu i widac byloby odciecie blekitu.
   min() zeruje efekt ponizej 1560px, gdzie grid i tak siega krawedzi. */
/* Bohater to WYCINKA z prawdziwa alfa (certicheck-hero.webp) — wyciagnieta
   przez roznice dwoch plansz od projektanta (postac na tle + samo tlo).
   Dlatego NIE ma juz zadnych masek ani hackow z width:112%: nie ma
   prostokatnego tla, ktore trzeba bylo chowac. Sylwetka po prostu stoi na
   gradiencie sekcji. object-fit:contain + dolna kotwica = stoi na dolnej
   krawedzi i nigdy nie jest znieksztalcona. */
.cs-cc-hero{position:relative;min-height:520px;width:100%;max-width:520px;justify-self:end;display:flex;align-items:flex-end;justify-content:center;padding-top:38px}
/* Tlo od projektanta (ta sama plansza co bohater: poswiata + tarcze).
   Krawedzie wygaszone maska radialna, zeby nie bylo widac prostokata na
   gradiencie sekcji. Lezy POD postacia (z-index). */
.cs-cc-hero::before{content:'';position:absolute;top:0;bottom:0;left:-16%;right:-12vw;z-index:0;pointer-events:none;
    background:url('/images/certicheck-hero-bg.webp') 30% 20%/cover no-repeat;
    /* Tlo w CALOSCI (luki, poswiata, tarcze) — wygaszamy tylko waski pas od
       strony kart, zeby nie bylo pionowej krawedzi. */
    -webkit-mask-image:linear-gradient(90deg,transparent 0,rgba(0,0,0,.5) 9%,#000 20%);
            mask-image:linear-gradient(90deg,transparent 0,rgba(0,0,0,.5) 9%,#000 20%)}
.cs-cc-hero img{position:relative;z-index:1;width:100%;height:100%;object-fit:contain;object-position:50% 100%;display:block;
    filter:drop-shadow(0 26px 40px rgba(15,32,80,.18))}
.cs-cc-kicker{display:inline-flex;align-items:center;gap:8px;font-size:11px;font-weight:800;color:#0066ff;text-transform:uppercase;letter-spacing:1.6px;margin-bottom:12px}
.cs-cc-kicker::before{content:'';width:22px;height:1.5px;background:#0066ff;border-radius:1px}
.cs-cc-left h2{font-size:44px;font-weight:900;color:#0a0a0a;letter-spacing:-1px;line-height:1.05;margin:0 0 18px}
.cs-cc-left p{font-size:16.5px;color:#475569;line-height:1.65;margin:0 0 22px;max-width:440px}
.cs-cc-ctas{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:14px}
.cs-cc-cta-primary{display:inline-flex;align-items:center;gap:8px;background:#0066ff;color:#fff;padding:12px 20px;border-radius:12px;font-size:14px;font-weight:700;text-decoration:none;transition:all .18s ease;box-shadow:0 4px 16px rgba(0,102,255,.3)}
.cs-cc-cta-primary:hover{background:#0052cc;box-shadow:0 6px 20px rgba(0,102,255,.42);transform:translateY(-1px);color:#fff}
.cs-cc-cta-secondary{display:inline-flex;align-items:center;gap:6px;color:#0066ff;padding:10px 4px;border-radius:12px;font-size:14px;font-weight:700;text-decoration:none;border:1.5px solid transparent;transition:color .15s,border-color .15s}
.cs-cc-cta-secondary:hover{color:#0052cc;border-color:#dbeafe}
.cs-cc-ctas svg,.cs-cc-ctas i[data-lucide]{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2.2}
.cs-cc-info{display:flex;align-items:flex-start;gap:10px;background:rgba(255,255,255,.7);border:1px solid rgba(219,234,254,.7);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px);border-radius:10px;padding:12px 14px;font-size:12.5px;color:#475569;line-height:1.55;max-width:none}
.cs-cc-info-ico{flex-shrink:0;width:24px;height:24px;border-radius:6px;background:#eff6ff;color:#0066ff;display:flex;align-items:center;justify-content:center}
.cs-cc-info-ico svg,.cs-cc-info-ico i[data-lucide]{width:13px;height:13px;stroke:currentColor;fill:none;stroke-width:2}

/* 4 karty w środkowej kolumnie 2×2. Bez aspect-ratio bo tekst 3-4
   linii z tytułem NIE mieści się w małym kwadracie — min-height 200px
   daje kartom stałą wysokość, szerokość wynika z kolumny 1.2fr. */
/* grid-auto-rows:1fr - wszystkie 2 wiersze RÓWNE wysokości niezależnie
   od dlugosci tekstu w kartach. Bez tego karty z krotszym opisem sa
   nizsze niz z dluzszym w innym wierszu (patrz screenshot ref: wszystkie
   4 karty maja identyczna wysokosc). */
.cs-cc-cards{display:grid;grid-template-columns:1fr 1fr;grid-auto-rows:1fr;gap:16px}
.cs-cc-card{position:relative;background:#fff;border:1px solid #eaf0fc;border-radius:18px;padding:20px 20px 22px;min-height:0;height:100%;display:flex;flex-direction:column;box-shadow:0 1px 3px rgba(0,0,0,.04),0 8px 24px rgba(15,32,80,.06);transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease}
.cs-cc-card:hover{transform:translateY(-2px);box-shadow:0 4px 8px rgba(0,0,0,.04),0 14px 36px rgba(15,32,80,.1);border-color:#cfdcf5}
/* Bez margin-bottom:auto — to on wypychal tytul i opis na sam dol karty,
   zostawiajac dziure pod ikona. Teraz blok trzyma sie razem od gory. */
.cs-cc-card-ico{width:44px;height:44px;border-radius:12px;background:#eff6ff;color:#0066ff;display:flex;align-items:center;justify-content:center;margin-bottom:14px;flex-shrink:0}
.cs-cc-card-ico svg,.cs-cc-card-ico i[data-lucide]{width:22px;height:22px;stroke:currentColor;fill:none;stroke-width:1.9}
.cs-cc-card h3{font-size:16px;font-weight:800;color:#0a0a0a;letter-spacing:-.2px;margin:0 0 6px;line-height:1.25}
.cs-cc-card p{font-size:14.5px;color:#4b5563;line-height:1.6;margin:0}
.cs-cc-card-arrow{position:absolute;top:22px;right:22px;width:32px;height:32px;border-radius:50%;background:#fff;border:1px solid #dbeafe;color:#0066ff;display:flex;align-items:center;justify-content:center;opacity:.65;transition:opacity .18s ease,transform .18s ease}
.cs-cc-card-arrow svg,.cs-cc-card-arrow i[data-lucide]{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2.4}
.cs-cc-card:hover .cs-cc-card-arrow{opacity:1;transform:translateX(2px) translateY(-2px)}

/* ---- Desktop (>=1025px) ----------------------------------------------
   Jedna skala dla CALEGO desktopu. Wczesniej ten blok konczyl sie na 1600px i
   powyzej wracaly wieksze wartosci bazowe (h2 44px, karty bez min-height,
   bohater 800px) — sekcja puchla w pionie, naglowek i karty rosly, a caly uklad
   przestawal wygladac jak przy ~1400-1500px. Siatka i tak ma sufit 1560px, wiec
   ta sama skala na 1920/2560px daje identyczna kompozycje jak na 15" Retina. */
@media(min-width:1025px){
    .cs-cc-grid{gap:14px 24px}
    .cs-cc-left{padding-top:48px}
    .cs-cc-mid{padding:48px 0}
    .cs-cc-cards{gap:12px}
    .cs-cc-left h2{font-size:36px;letter-spacing:-.8px;margin-bottom:14px}
    .cs-cc-left p{font-size:16.5px;line-height:1.65;margin-bottom:20px;max-width:430px}
    .cs-cc-info{font-size:11.5px;padding:10px 12px}
    .cs-cc-card{min-height:190px;padding:18px 18px 20px;border-radius:16px}
    .cs-cc-card-ico{width:42px;height:42px;border-radius:11px}
    .cs-cc-card-ico svg,.cs-cc-card-ico i[data-lucide]{width:19px;height:19px}
    .cs-cc-card h3{font-size:17px;margin:12px 0 6px}
    .cs-cc-card p{font-size:14.5px;line-height:1.6}
    .cs-cc-card-arrow{top:18px;right:18px;width:28px;height:28px}
    .cs-cc-card-arrow svg,.cs-cc-card-arrow i[data-lucide]{width:13px;height:13px}
    .cs-cc-hero{min-height:480px}
}

@media(max-width:1024px){
    .cs-jwz{padding:48px 0}
    .cs-jwz-steps{grid-template-columns:1fr;gap:26px}
    .cs-jwz-steps::before{top:0;bottom:0;left:25px;right:auto;width:2px;height:auto;background:linear-gradient(180deg,rgba(126,179,255,0),rgba(126,179,255,.5) 8%,rgba(126,179,255,.5) 92%,rgba(126,179,255,0))}
    .cs-jwz-step{flex-direction:row;align-items:flex-start;text-align:left;gap:20px}
    .cs-jwz-node{margin-bottom:0}
    .cs-jwz-step-ico{margin:0 0 10px}
    .cs-jwz-step p{max-width:none}
    .cs-jwz-benefits{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
    .cs-jwz-head h2{font-size:28px}
    .cs-cc{padding:48px 0}
    /* Tablet 1024px: content full width top, potem karty | hero, info full
       width przed hero. Grid-areas explicit żeby info nie utknęło w
       lewej kolumnie. */
    .cs-cc-grid{padding-left:24px;padding-right:24px;grid-template-columns:1fr 1fr;grid-template-areas:"content content" "cards hero";gap:24px 32px}
    .cs-cc-left,.cs-cc-mid{padding-bottom:0}
    /* Tablet/mobile: ten sam kadr co desktop (cover + przyciecie), tylko w
       nizszym pudelku. Wczesniej lecial pelny PNG w normalnym flow — na tle
       sekcji widac bylo prostokat zdjecia z jego wlasnym tlem. Maska-winieta
       wygasza wszystkie cztery krawedzie, wiec PNG wtapia sie w sekcje. */
    /* Pudelko WASKIE i WYSOKIE — proporcja bliska portretowi 941x1672. Kwadrat
       + cover skalowalby zdjecie po szerokosci i ucinal bohatera w pasie. */
    /* Wycinka ma alfe, wiec zadnych masek — tylko mniejsze pudelko. */
    .cs-cc-hero{min-height:0;height:460px;width:100%;max-width:330px;margin:0 auto;justify-self:center;padding-top:24px}
    .cs-cc-hero img{max-height:460px;object-position:50% 100%}
    /* Tu bohater jest WYSRODKOWANY, wiec desktopowa maska (wygaszenie tylko
       lewej krawedzi) zostawiala twarde ciecie po prawej. Symetryczna elipsa
       wygasza wszystkie krawedzie. */
    .cs-cc-hero::before{top:-3%;bottom:0;left:-12%;right:-12%;background-position:center 20%;
        -webkit-mask-image:linear-gradient(90deg,transparent 0,#000 12%,#000 88%,transparent 100%),linear-gradient(180deg,transparent 0,#000 8%,#000 84%,transparent 100%);
        -webkit-mask-composite:source-in;
                mask-image:linear-gradient(90deg,transparent 0,#000 12%,#000 88%,transparent 100%),linear-gradient(180deg,transparent 0,#000 8%,#000 84%,transparent 100%);
                mask-composite:intersect}
    /* Miekki cien pod sylwetka — bez niego postac wisi w powietrzu. */
    .cs-cc-hero::after{content:'';position:absolute;left:50%;bottom:6px;transform:translateX(-50%);
        width:70%;height:26px;z-index:0;pointer-events:none;
        background:radial-gradient(ellipse at center,rgba(15,32,80,.20),rgba(15,32,80,0) 72%)}
    .cs-cc-left h2{font-size:32px}
    .cs-cc-card{min-height:170px}
}
@media(max-width:768px){
    /* Mobile: pełny stack z grid-areas w kolejności:
       content → cards → info → hero (bohater ostatni).
       User feedback: „info idzie jako ostatni ten tekst, a potem bohater". */
    .cs-cc{padding:40px 0}
    .cs-cc-grid{grid-template-columns:1fr;grid-template-areas:"content" "cards" "hero";gap:20px}
    .cs-cc-left h2{font-size:28px;margin-bottom:14px}
    .cs-cc-left p{font-size:15.5px;margin-bottom:20px}
    .cs-cc-ctas{margin-bottom:16px}
    .cs-cc-info{margin-bottom:0}
    .cs-cc-cards{grid-template-columns:1fr 1fr;gap:10px}
    .cs-cc-card{min-height:auto;padding:14px 13px 16px}
    .cs-cc-card-ico{width:34px;height:34px;margin-bottom:10px}
    .cs-cc-card-ico svg,.cs-cc-card-ico i[data-lucide]{width:16px;height:16px}
    .cs-cc-card h3{font-size:12.5px;margin:6px 0 4px}
    .cs-cc-card p{font-size:13px;line-height:1.55}
    .cs-cc-card-arrow{top:14px;right:14px;width:22px;height:22px}
    .cs-cc-card-arrow svg,.cs-cc-card-arrow i[data-lucide]{width:11px;height:11px}
    /* Bohater full-bleed: pudelko rozpycha sie na cala szerokosc (ujemne
       marginesy kasuja padding gridu), a sekcja traci dolny padding — dzieki
       temu sylwetka jest przycieta krawedzia sekcji i styka sie ze stopka,
       tak jak na desktopie. */
    .cs-cc{padding-bottom:0}
    .cs-cc-grid{row-gap:20px}
    .cs-cc-hero{height:430px;max-width:none;width:auto;margin:0 -24px;padding-top:8px;justify-self:stretch}  /* stretch, nie center — inaczej grid liczy szerokosc
       z tresci i ujemne marginesy nie dochodza do krawedzi ekranu */
    .cs-cc-hero img{max-height:430px;object-position:50% 100%}
    /* Tlo idzie pelna szerokoscia do PRAWEJ krawedzi ekranu (bez wygaszania po
       tej stronie); wygaszamy tylko gore i lewa strone. */
    .cs-cc-hero::before{inset:0;
        /* Prawa strona byla plaska — cover przycina TLO tak, ze trafia tam jego
           najjasniejszy fragment. Gradient w najglebszym odcieniu tla (#AEC7F8)
           dokłada cien przy prawej krawedzi, zeby miala taka sama glebie jak lewa. */
        background:linear-gradient(to left,rgba(174,199,248,.62) 0,rgba(174,199,248,.30) 18%,rgba(174,199,248,0) 52%),url('/images/certicheck-hero-bg.webp') center/cover no-repeat;
        -webkit-mask-image:linear-gradient(to bottom,transparent 0,#000 12%);
                mask-image:linear-gradient(to bottom,transparent 0,#000 12%)}
    /* Sylwetka jest teraz ucieta krawedzia sekcji, wiec cien pod nia znika. */
    .cs-cc-hero::after{display:none}
}
@media(max-width:768px){
    /* Spotlight tła — reposition dla mobile żeby aureola była pod bohaterem */
    .cs-cc::after{top:auto;bottom:-5%;right:50%;transform:translateX(50%);width:80%;height:40%}
}
@media(max-width:480px){
    /* Small mobile 480px: dalej 2×2 karty ale jeszcze tighter. Bohater nizszy
       zeby nie zajmowal polowy viewportu. Skalujemy PUDELKO, nie <img> —
       obrazek jest absolutny (cover), wiec max-width na nim nic nie robi. */
    .cs-cc-left h2{font-size:24px}
    .cs-cc-cards{gap:8px}
    .cs-cc-card{padding:12px 11px 14px}
    .cs-cc-hero{height:420px;max-width:none}
    .cs-cc-hero img{max-height:420px}
}
@media(max-width:390px){
    /* Very small — karty stack 1-col żeby tekst był czytelny. */
    .cs-cc-cards{grid-template-columns:1fr}
    .cs-cc-hero{height:400px;max-width:none}
    .cs-cc-hero img{max-height:400px}
}
@media(max-width:600px){
    .cs-jwz{padding:36px 0}
    .cs-jwz-steps{grid-template-columns:1fr;gap:12px}
    .cs-jwz-benefits{grid-template-columns:1fr;gap:8px}
    .cs-jwz-head{margin-bottom:26px}
    .cs-jwz-head h2{font-size:24px}
    .cs-jwz-head p{font-size:13.5px}
    .cs-jwz-cta{padding:12px 26px;font-size:14px}
    .cs-cc{padding:36px 0 0}
    .cs-cc-left h2{font-size:26px}
    .cs-cc-left p{font-size:15.5px}
    .cs-cc-cards{grid-template-columns:1fr}
    .cs-cc-ctas{flex-direction:column;align-items:stretch}
    .cs-cc-cta-primary,.cs-cc-cta-secondary{justify-content:center}
}

.featured-section{padding:60px 0 20px}
.featured-section .section-inner{max-width:1200px;margin:0 auto;padding:0 24px}
.featured-section .body-types-head{margin-bottom:18px;align-items:flex-end}
.featured-section .body-types-head h2{font-size:30px;font-weight:900;letter-spacing:-.6px;color:#0a0a0a;line-height:1.1;margin:0 0 4px}
.featured-section .body-types-head p{font-size:13.5px;color:#6b7280;line-height:1.5;margin:0;max-width:520px}
.featured-section .body-types-head-link{font-size:13px;font-weight:700;color:#0066ff;display:inline-flex;align-items:center;gap:4px;text-decoration:none;flex-shrink:0;white-space:nowrap}
.featured-section .body-types-head-link:hover{color:#0052cc}
.featured-section .body-types-head-link svg{width:13px;height:13px;stroke:currentColor;fill:none;stroke-width:2.4}
@media(max-width:720px){
    .featured-section{padding:40px 0 16px}
    .featured-section .body-types-head h2{font-size:24px}
    .featured-section .body-types-head{margin-bottom:14px}
}
.section{padding:80px 0}
.section-inner{max-width:1200px;margin:0 auto;padding:0 24px}
.section-head{display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:24px;gap:20px;flex-wrap:wrap}
.section-head h2{font-size:32px;font-weight:900;letter-spacing:-.6px;color:#000;margin-bottom:4px;line-height:1.1}
.section-head p{font-size:14px;color:var(--text-3)}
.section-head-link{color:var(--blue);font-weight:700;font-size:13px;display:inline-flex;align-items:center;gap:5px}
.section-head-link svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2.4}
/* .lcard / .home-listings / .home-listings-cta rules live in
   resources/views/layouts/public.blade.php as the single source of truth
   for the shared car-list-card component. */

.body-types{background:#fff;border:none;padding:32px 0 48px;margin-top:0}
/* position+z-index nad .hero-search-wrap (z-index:4): inaczej cien karty
   wyszukiwarki kladl sie na gorze tej karty i ja przyciemnial. Podnosimy
   TYLKO karte — sekcja ma biale tlo, ktore ucieloby cien w polowie. */
.body-types-card{position:relative;z-index:5;background:#fff;border-radius:22px;box-shadow:0 2px 10px rgba(15,32,80,.06),0 1px 2px rgba(15,32,80,.04);padding:32px 40px 36px;max-width:1200px;margin:0 auto}
.body-types-inner{max-width:1200px;margin:0 auto;padding:0}
.body-types-head{display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:24px;gap:20px}
.body-types-eyebrow{display:inline-flex;align-items:center;gap:6px;font-size:11px;font-weight:800;color:var(--blue);text-transform:uppercase;letter-spacing:1.4px;margin-bottom:8px}
.body-types-eyebrow::before{content:'';width:18px;height:1.5px;background:var(--blue);display:inline-block;border-radius:1px}
.body-types-head h2{font-size:32px;font-weight:900;color:#000;letter-spacing:-.6px;line-height:1.1;margin:0}
.body-types-head p{font-size:14px;color:var(--text-3);margin-top:6px}
.body-types-head-link{font-size:13px;font-weight:700;color:var(--blue);display:inline-flex;align-items:center;gap:5px;white-space:nowrap;text-decoration:none;flex-shrink:0}
.body-types-head-link svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2.4}
.body-types-grid{display:grid;grid-auto-flow:column;grid-auto-columns:minmax(0,1fr);gap:8px}
.body-type-card{display:flex;flex-direction:column;align-items:center;gap:10px;padding:16px 8px 12px;border-radius:12px;background:transparent;border:none;cursor:pointer;transition:all .2s;text-decoration:none}
.body-type-card:hover{background:rgba(0,0,0,.03)}
.body-type-card:active{transform:scale(.96)}
.body-type-card .bt-icon{width:100%;height:96px;display:flex;align-items:flex-end;justify-content:center;position:relative;padding-bottom:8px}
.body-type-card .bt-icon::before{content:'';position:absolute;bottom:0;left:50%;transform:translateX(-50%) scaleX(1);width:85%;height:10px;background:rgba(0,0,0,.06);border-radius:50%;filter:blur(4px);transition:all .2s;opacity:.7}
.body-type-card:hover .bt-icon::before{width:95%;opacity:1;filter:blur(5px)}
.body-type-card .bt-icon img{max-width:100%;max-height:84px;width:auto;height:auto;object-fit:contain;mix-blend-mode:multiply;transition:transform .2s;display:block}
.body-type-card:hover .bt-icon img{transform:translateY(-3px)}
.body-type-card .bt-icon img.flip{transform:scaleX(-1)}
.body-type-card:hover .bt-icon img.flip{transform:scaleX(-1) translateY(-3px)}
.body-type-card .bt-label{font-size:14.5px;font-weight:700;color:#1a1a1a;letter-spacing:-.15px}
.body-type-card .bt-count{font-size:11.5px;font-weight:600;color:var(--blue);letter-spacing:.1px;margin-top:-4px}

@media(max-width:1024px){
    .hero-text h1{font-size:56px}
    .hero-in{padding:80px 24px 100px;min-height:520px}
    .hero{min-height:520px}
    .hero::before{background-position:right center;background-size:auto 100%}
    .hero::after{background:linear-gradient(90deg,#0a1838 0%,rgba(10,24,56,.95) 35%,rgba(10,24,56,.6) 55%,rgba(10,24,56,.15) 75%,rgba(10,24,56,0) 100%)}
}
@media(max-width:900px){
    .hero-wrap{padding:0}
    .hero{border-radius:0;min-height:560px}
    .hero::before{background-position:center top;background-size:cover;opacity:.55}
    .hero::after{background:linear-gradient(180deg,rgba(10,24,56,.4) 0%,rgba(10,24,56,.85) 55%,#0a1838 100%)}
    .hero-in{padding:64px 24px 80px;min-height:560px;text-align:center}
    .hero-text{max-width:none;margin:0 auto}
    .hero-text h1{font-size:44px}
    .hero-text .lead{margin-left:auto;margin-right:auto}
    .hero-text .hero-ctas{justify-content:center}
    .hero-trust{justify-content:center;gap:24px}
    .hero-search-wrap{margin-top:-50px}
    .hero-search-header{flex-direction:column;align-items:flex-start;gap:12px}
    .hero-search-fields{grid-template-columns:1fr 1fr}
    .body-types-grid{grid-auto-flow:row;grid-template-columns:repeat(4,1fr)}
    .body-types-card{padding:24px 24px 20px;border-radius:16px}
    .body-types-head{flex-direction:column;align-items:flex-start;gap:8px}
    .lcard-img{width:180px;min-width:180px;height:160px}
    .lcard-price{font-size:20px}
    .lcard-price-col{min-width:130px}
    /* CertiCheck + Jak wygląda zakup responsive rules live in the
       main rule block above (cs-cc / cs-jwz @media queries). */
    .feature-strip-in{grid-template-columns:1fr 1fr;gap:20px}
    .section{padding:56px 0}
    .section-head h2{font-size:24px}
    .body-type-card .bt-icon{height:76px}
    .body-type-card .bt-icon img{max-height:66px}
}
@media(max-width:600px){
    .lcard{flex-direction:column;align-items:stretch}
    .lcard-img{width:100%;min-width:0;height:200px;min-height:200px}
    .lcard-content{padding:16px 18px;gap:10px}
    .lcard-main{flex-direction:column;align-items:stretch;gap:10px}
    .lcard-info{gap:4px}
    .lcard-title{font-size:17px}
    .lcard-subtitle{font-size:12px}
    .lcard-specs{gap:2px 0;margin-top:4px}
    .lcard-spec{font-size:12px;padding-right:10px;margin-right:8px}
    .lcard-price-col{min-width:0;text-align:left;flex-direction:row;align-items:baseline;gap:8px}
    .lcard-price{font-size:24px}
    .lcard-footer{margin-top:4px}
}
@media(max-width:560px){
    .hero-wrap{padding:0}
    .hero{border-radius:0;min-height:400px}
    .hero-in{padding:48px 18px 70px;min-height:400px}
    .hero-text h1{font-size:36px;letter-spacing:-1.2px}
    .hero-text .lead{font-size:15px}
    .hero-text .hero-ctas{flex-direction:column;align-items:stretch;gap:12px}
    .hero-text .btn{justify-content:center;padding:13px 22px;font-size:14px}
    .hero-secondary-link{justify-content:center}
    .hero-search{padding:16px 16px 18px}
    .hero-search-title{font-size:16px}
    .hero-search-badge{font-size:10px;padding:2px 8px}
    .hero-search-fields{grid-template-columns:1fr}
    .hero-search-field{border-right:none;border-bottom:1.5px solid var(--border-l);padding:12px 16px}
    .hero-search-field:last-child{border-bottom:none}
    .hero-search-field label{font-size:9px;letter-spacing:.5px;margin-bottom:3px}
    .hero-search-field select,.hero-search-field input{font-size:13px}
    .hero-search-bottom{flex-direction:column;gap:10px}
    .hero-search-submit{width:100%;justify-content:center;height:44px;font-size:13px}
    .hero-search-reset{font-size:12px}
    .body-types-grid{grid-auto-flow:row;grid-template-columns:repeat(2,1fr);gap:6px}
    .body-types-card{padding:18px 16px 14px;border-radius:14px}
    .body-types h3{font-size:16px}
    .body-types-head h2{font-size:24px}
    .body-types-head p{font-size:13px}
    .body-type-card .bt-icon{height:62px}
    .body-type-card .bt-icon img{max-height:54px}
    /* CertiCheck + Jak wygląda zakup mobile rules already covered by
       the cs-cc / cs-jwz @media(max-width:600px) block above. */
    .feature-strip-in{grid-template-columns:1fr}
    .cat-cards{grid-template-columns:1fr}
    /* Price — even MORE prominent on small mobile */
    .lcard-price{font-size:28px;letter-spacing:-.8px}
    .lcard-img{height:180px}
    /* Sections tighter */
    .section{padding:40px 0}
    .section-head h2{font-size:22px}
    .section-head p{font-size:13px}
    .home-listings{gap:10px}
    .home-listings-cta{margin-top:14px}
    .home-listings-cta-btn{padding:12px 20px;font-size:14px}
}

/* ============ ZAUFANIE: wydania aut i opinie Google (projekt klienta „Strona główna V3”, 8.12.2026) ============ */
.hero-rating{display:inline-flex;align-items:center;gap:10px;margin-top:26px;color:rgba(255,255,255,.82);font-size:14px;text-decoration:none;transition:color .15s}
.hero-rating:hover{color:#fff}
.hero-rating strong{color:#fff;font-weight:800}
.hero-rating-stars{color:#fbbc05;letter-spacing:1px;font-size:15px}
.cs-eyebrow{display:flex;align-items:center;gap:8px;letter-spacing:1.5px;font-size:10px;line-height:1.4;color:#0066ec;font-weight:750;text-transform:uppercase;margin-bottom:8px}
.cs-eyebrow::before{content:"";width:16px;height:2px;background:currentColor}
.cs-wyd{background:#fff;padding:76px 0 0}
.cs-wyd-head{margin:0 0 26px}
.cs-wyd-head h2{max-width:920px;font-size:clamp(25px,3vw,36px);font-weight:800;letter-spacing:-1.4px;line-height:1.13;color:#111d31}
.cs-wyd-head p{margin-top:9px;color:var(--text-3);font-size:14px}
.cs-wyd-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
.cs-wyd-card{margin:0}
.cs-wyd-photo{display:block;width:100%;padding:0;border:0;border-radius:12px;overflow:hidden;aspect-ratio:4/5;background:#eef2f6;cursor:zoom-in}
.cs-wyd-photo img{display:block;width:100%;height:100%;object-fit:cover;object-position:center top;transition:filter .2s}
.cs-wyd-photo:hover img{filter:brightness(.94)}
.cs-wyd-card figcaption{margin-top:8px;font-size:13.5px;font-weight:700;color:#253652}
.cs-wyd-social{display:flex;justify-content:center;margin-top:18px}
.cs-wyd-social a{display:inline-flex;align-items:center;gap:9px;padding:10px 0;color:#0762dd;font-size:13px;font-weight:650;text-decoration:none}
.cs-fb{display:grid;place-items:center;width:23px;height:23px;border-radius:50%;background:#0866ff;color:#fff;font:700 17px/1 Arial,sans-serif}
.cs-wyd-lightbox{margin:auto;padding:0;border:0;background:transparent;max-width:min(92vw,720px);overflow:visible}
.cs-wyd-lightbox::backdrop{background:rgba(6,14,32,.86)}
.cs-wyd-lightbox img{display:block;max-width:100%;max-height:88vh;border-radius:12px}
.cs-wyd-close{position:absolute;top:10px;right:10px;width:42px;height:42px;border:0;border-radius:50%;background:rgba(255,255,255,.94);color:#111d31;font-size:26px;line-height:1;cursor:pointer}
.cs-op{background:#fff;padding:35px 0 70px}
.cs-op>.container{border-top:1px solid #e6ebf2;padding-top:36px}
.cs-op-head{display:flex;justify-content:space-between;align-items:center;gap:24px;margin-bottom:20px}
.cs-op-head h2{font-size:clamp(25px,2.7vw,32px);font-weight:800;letter-spacing:-1px;line-height:1.2;color:#111d31}
.cs-op-head p{margin-top:7px;color:var(--text-3);font-size:13px}
.cs-op-summary{display:flex;align-items:center;gap:15px;white-space:nowrap;color:inherit;text-decoration:none}
.cs-google{font-size:24px;font-weight:650;letter-spacing:-1px}
.cs-google span:nth-child(1),.cs-google span:nth-child(4){color:#4285f4}
.cs-google span:nth-child(2),.cs-google span:nth-child(6){color:#ea4335}
.cs-google span:nth-child(3){color:#fbbc05}
.cs-google span:nth-child(5){color:#34a853}
.cs-op-summary-copy{display:grid;gap:2px;padding-left:15px;border-left:1px solid #e0e6ef}
.cs-op-summary-copy strong{display:flex;align-items:center;gap:9px;font-size:20px;color:#2d3b52}
.cs-op-summary-copy small{font-size:11px;color:#7a8799}
.cs-stars{color:#e8a21b;font-size:16px;letter-spacing:1px}
.cs-op-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
.cs-op-card{display:flex;flex-direction:column;margin:0;padding:22px;border:1px solid #e2e8f0;border-radius:12px;background:#f8fafc}
.cs-op-top{display:flex;align-items:center;justify-content:space-between}
.cs-google-g{font-size:19px;font-weight:800;color:#4285f4}
.cs-op-card blockquote{flex:1;margin:14px 0 0}
.cs-op-card p{display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:6;overflow:hidden;font-size:15px;line-height:1.65;color:#26354a}
.cs-op-card.rozwiniete p{display:block}
.cs-op-more{align-self:flex-start;padding:6px 0 0;border:0;background:none;color:#0762dd;font:inherit;font-size:13px;font-weight:650;cursor:pointer}
.cs-op-card figcaption{margin-top:14px;font-size:13px;font-weight:700;color:#253652}
.cs-op-card figcaption span{font-weight:500;color:#7a8799}
.cs-op-cta{margin-top:22px;text-align:center}
.cs-op-cta a{color:#0866ff;font-size:14px;font-weight:650;text-decoration:none}
@media(max-width:1024px){
    .cs-wyd-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
    .cs-op-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media(max-width:640px){
    .cs-wyd{padding-top:48px}
    .cs-wyd-head h2{font-size:26px;letter-spacing:-1px}
    .cs-wyd-grid{gap:9px}
    .cs-wyd-photo{border-radius:8px}
    .cs-op{padding:25px 0 48px}
    .cs-op>.container{padding-top:28px}
    .cs-op-head{display:grid;gap:15px}
    .cs-op-grid{grid-template-columns:1fr;gap:12px}
    .cs-op-card{padding:18px}
}
@endsection

@section('content')
@php
    // Ocena Google z panelu (Admin → Opinie i wydania); bez oceny albo liczby opinii pasek się nie pokazuje.
    $ts = $trust['settings'];
    $googleRating = isset($ts['google_rating']) && $ts['google_rating'] !== '' ? (float) $ts['google_rating'] : null;
    $googleCount = (int) ($ts['google_count'] ?? 0);
    $googleStars = $googleRating ? str_repeat('★', (int) round($googleRating)) . str_repeat('☆', 5 - (int) round($googleRating)) : '';
    $googleUrl = $ts['google_url'] ?? null;
    $facebookUrl = $ts['facebook_url'] ?? null;
@endphp
<div class="hero-wrap">
    <section class="hero">
        <div class="hero-in">
            <div class="hero-text">
                <h1>
                    <span class="line1">Pewne auta.</span>
                    <span class="line2">Przejrzyste opisy.</span>
                </h1>
                <p class="lead">Znajdź samochód z jasnym opisem stanu, pochodzenia i wyposażenia. Wybrane auta opisujemy dodatkowo w ramach <a href="#certicheck">CertiCheck</a>.</p>
                <div class="hero-ctas">
                    <a href="{{ route('catalog') }}" class="btn btn-blue">
                        <x-icon name="search" size="16" :strokeWidth="2.2"/>
                        Przeglądaj ofertę
                    </a>
                    <a href="#certicheck" class="hero-secondary-link">
                        Jak sprawdzamy auta?
                        <x-icon name="arrow-right" size="16"/>
                    </a>
                </div>
                @if($googleRating && $googleCount)
                    <a href="#opinie" class="hero-rating">
                        <span class="hero-rating-stars" aria-hidden="true">{{ $googleStars }}</span>
                        <span><strong>{{ number_format($googleRating, 1, ',', '') }}</strong> w Google, na podstawie {{ $googleCount }} opinii</span>
                    </a>
                @endif
            </div>
        </div>
    </section>
</div>

<div class="hero-search-wrap">
    <div class="container">
        <form class="hero-search" method="GET" action="{{ route('catalog') }}">

            <div class="hero-search-header">
                <div class="hero-search-title">
                    Znajdź sprawdzony samochód
                    <span class="hero-search-badge">{{ $totalCars }} ofert</span>
                </div>

            </div>

            <div class="hero-search-fields">
                <div class="hero-search-field">
                    <label>Marka</label>
                    <select name="brand">
                        <option value="">Wszystkie marki</option>
                        @foreach($brands as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach
                    </select>
                </div>
                <div class="hero-search-field">
                    <label>Rok od</label>
                    <select name="year_min">
                        <option value="">Dowolny</option>
                        @for($y = date('Y'); $y >= 2000; $y--)
                        <option value="{{ $y }}">{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="hero-search-field">
                    <label>Cena do</label>
                    <input type="number" name="price_max" placeholder="50 000 zł" min="0">
                </div>
                <div class="hero-search-field">
                    <label>Przebieg do</label>
                    <input type="number" name="mileage_max" placeholder="150 000 km" min="0">
                </div>
            </div>

            <div class="hero-search-bottom">
                <a href="{{ route('catalog') }}" class="hero-search-reset">Wyczyść filtry</a>
                <button type="submit" class="hero-search-submit">
                    <x-icon name="search" size="18"/>
                    Szukaj samochodów
                </button>
            </div>

        </form>
    </div>
</div>

<!-- Body type selector -->
<div class="body-types">
    <div class="container">
        <div class="body-types-card">
            <div class="body-types-head">
                <div>
                    <div class="body-types-eyebrow">Szukaj samochodów</div>
                    <h2>Przeglądaj auta według nadwozia</h2>
                    <p>Wybierz typ samochodu, który najlepiej pasuje do Twoich potrzeb</p>
                </div>
                <a href="{{ route('catalog') }}" class="body-types-head-link">Pokaż wszystkie <x-icon name="arrow-right" size="14"/></a>
            </div>
            @php
                $plCars = function ($n) {
                    $n = (int) $n;
                    if ($n === 1) return 'samochód';
                    $mod10 = $n % 10;
                    $mod100 = $n % 100;
                    if ($mod10 >= 2 && $mod10 <= 4 && ($mod100 < 12 || $mod100 > 14)) return 'samochody';
                    return 'samochodów';
                };
                $bodyTypes = [
                    ['Sedan',     'sedan.png'],
                    ['SUV',       'suv.png'],
                    ['Coupé',     'coupe.png'],
                    ['Minivan',   'minivan.png'],
                    ['Bus',       'van.png'],
                    ['Kombi',     'kombi.png'],
                    ['Hatchback', 'hatchback.png'],
                ];
            @endphp
            <div class="body-types-grid">
                @foreach($bodyTypes as [$cat, $img])
                    @php $count = (int) ($bodyTypeCounts[$cat] ?? 0); @endphp
                    @continue($count === 0)
                    <a href="{{ route('catalog', ['category' => $cat]) }}" class="body-type-card">
                        <div class="bt-icon"><img src="/img/body-types/{{ $img }}" alt="" aria-hidden="true" loading="lazy"></div>
                        <span class="bt-label">{{ $cat }}</span>
                        <span class="bt-count">{{ $count }} {{ $plCars($count) }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>




@if($featuredCars->count())
<section class="featured-section">
    <div class="section-inner">
        <div class="body-types-head">
            <div>
                <h2>Wyróżnione pojazdy</h2>
                <p>Sprawdź aktualnie dostępne auta z naszej oferty.</p>
            </div>
            <a href="{{ route('catalog') }}" class="body-types-head-link">Pełna oferta ({{ $totalCars }}) <x-icon name="arrow-right" size="14"/></a>
        </div>

        <div class="home-listings">
            @foreach($featuredCars as $car)
                <x-car-list-card :car="$car"/>
            @endforeach
        </div>

        <div class="home-listings-cta">
            <a href="{{ route('catalog') }}" class="home-listings-cta-btn">
                <x-icon name="search" size="16"/>
                Zobacz wszystkie {{ $totalCars }} oferty
            </a>
        </div>
    </div>
</section>
@endif

<!-- ============ JAK WYGLĄDA ZAKUP — purchase process section ============ -->
<section class="cs-jwz" id="jak-wyglada-zakup">
    <div class="container">
    <div class="cs-jwz-inner">
        <div class="cs-jwz-head">
            <div class="cs-jwz-kicker">Jak wygląda zakup</div>
            <h2>Prosty proces. Więcej spokoju przed zakupem.</h2>
            <p>Od wyboru samochodu do odbioru auta prowadzimy Cię krok po kroku — jasno, konkretnie i bez zbędnych komplikacji.</p>
        </div>

        <div class="cs-jwz-steps">
            @php
                $jwzSteps = [
                    ['car',            '01', 'Wybierasz samochód',           'Przeglądasz ofertę, zdjęcia, dane techniczne, wyposażenie oraz opis stanu auta. Przy wybranych pojazdach dostępny jest dodatkowy raport CertiCheck.'],
                    ['message-square', '02', 'Kontaktujesz się z nami',      'Potwierdzamy dostępność auta, odpowiadamy na pytania i umawiamy dogodny termin oględzin.'],
                    ['clipboard-check','03', 'Oglądasz samochód',   'Na miejscu możesz dokładnie obejrzeć samochód, odbyć jazdę próbną oraz sprawdzić auto przed zakupem — na stacji diagnostycznej lub w wybranym serwisie.'],
                    ['handshake',      '04', 'Finalizujesz zakup',           'Wyjaśniamy formalności, dokumenty oraz koszty. Wiesz, co jest w cenie auta i co pozostaje po stronie kupującego.'],
                    ['truck',          '05', 'Możliwy transport auta',       'Po wcześniejszym ustaleniu warunków i kosztów możemy przywieźć samochód pod wskazany adres.'],
                ];
            @endphp
            @foreach($jwzSteps as [$ico, $num, $title, $desc])
                <div class="cs-jwz-step">
                    <div class="cs-jwz-node" aria-hidden="true">{{ $num }}</div>
                    <div class="cs-jwz-body">
                        <span class="cs-jwz-step-ico" aria-hidden="true"><x-icon :name="$ico" size="22" :strokeWidth="1.8"/></span>
                        <h3>{{ $title }}</h3>
                        <p>{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="cs-jwz-benefits">
            @php
                $jwzBenefits = [
                    ['scale',        'Jasne zasady'],
                    ['wallet',       'Jasne koszty zakupu'],
                    ['scan-search',  'Możliwość sprawdzenia auta'],
                    ['phone-call',   'Jesteśmy do Twojej dyspozycji'],
                ];
            @endphp
            @foreach($jwzBenefits as [$ico, $label])
                <div class="cs-jwz-benefit">
                    <span class="cs-jwz-benefit-ico" aria-hidden="true"><x-icon :name="$ico" size="15" :strokeWidth="2"/></span>
                    {{ $label }}
                </div>
            @endforeach
        </div>

        <div class="cs-jwz-cta-wrap">
            <a class="cs-jwz-cta" href="tel:+48515440623">
                <x-icon name="phone" size="17" :strokeWidth="2.2"/>
                Zadzwoń i zapytaj o auto
            </a>
        </div>
    </div>
    </div>
</section>

<!-- ============ CERTICHECK SECTION (redesigned) ============ -->
<section class="cs-cc" id="certicheck">
    <div class="container">
    <div class="cs-cc-grid">
        <div class="cs-cc-left">
            <div class="cs-cc-kicker">CertiCheck — dla wybranych aut</div>
            <h2>Wiesz więcej<br>przed przyjazdem</h2>
            <p>Przy wybranych autach przygotowujemy rozszerzony opis CertiCheck z dodatkowymi informacjami o stanie pojazdu, lakierze, śladach użytkowania i dokumentach. Dzięki temu łatwiej ocenisz auto jeszcze przed wizytą.</p>
            <div class="cs-cc-ctas">
                <a class="cs-cc-cta-primary" href="{{ route('catalog') }}">
                    <x-icon name="search" size="15" :strokeWidth="2.2"/>
                    Zobacz auta z CertiCheck
                </a>
                <a class="cs-cc-cta-secondary" href="{{ route('certicheck.landing') }}">
                    Jak działa CertiCheck?
                    <x-icon name="arrow-right" size="14" :strokeWidth="2.2"/>
                </a>
            </div>
        </div>

        <div class="cs-cc-mid">
            <div class="cs-cc-mid-label">Co zawiera CertiCheck</div>
            <div class="cs-cc-cards">
            @php
                $ccCards = [
                    ['scan-line',     'Pomiary lakieru',   'Wskazujemy pomiary i ewentualne różnice grubości powłoki w punktach kontrolnych.'],
                    ['wrench',        'Stan techniczny',   'Opisujemy widoczne elementy techniczne i podstawowe obserwacje z oględzin pojazdu.'],
                    ['map-pin',       'Ślady użytkowania', 'Pokazujemy widoczne ślady eksploatacji i ich lokalizację.'],
                    ['file-text',     'Raport PDF',        'Czytelne podsumowanie ze zdjęciami i danymi do pobrania.'],
                ];
            @endphp
            @foreach($ccCards as [$ico, $title, $desc])
                <div class="cs-cc-card">
                    <div class="cs-cc-card-ico" aria-hidden="true"><x-icon :name="$ico" size="20" :strokeWidth="1.8"/></div>
                    <h3>{{ $title }}</h3>
                    <p>{{ $desc }}</p>
                    <span class="cs-cc-card-arrow" aria-hidden="true"><x-icon name="arrow-up-right" size="13" :strokeWidth="2.4"/></span>
                </div>
            @endforeach
            </div>

            <div class="cs-cc-info">
                <span class="cs-cc-info-ico" aria-hidden="true"><x-icon name="shield-check" size="13" :strokeWidth="2"/></span>
                CertiCheck to wewnętrzny standard kontroli jakości CertiCars, a nie opinia rzeczoznawcy. Opis dotyczy stanu pojazdu na dzień oględzin i obejmuje elementy możliwe do oceny bez specjalistycznego demontażu podzespołów.
            </div>
        </div>

        <div class="cs-cc-hero" aria-hidden="true">
            <img src="/images/certicheck-hero.webp" alt="Konsultant CertiCars prezentujacy raport CertiCheck na tablecie" width="911" height="1272" loading="lazy" decoding="async">
        </div>
    </div>
    </div>
</section>

@if($trust['handovers']->isNotEmpty())
<!-- ============ ZAUFANIE: zdjęcia z wydań aut (Admin → Opinie i wydania) ============ -->
<section class="cs-wyd" id="klienci" aria-labelledby="cs-wyd-tytul">
    <div class="container">
        <div class="cs-wyd-head">
            <div class="cs-eyebrow">Zaufali CertiCars</div>
            <h2 id="cs-wyd-tytul">Zadowoleni klienci. Kolejne wydane auta.</h2>
            <p>Dziękujemy za zaufanie i życzymy szerokiej drogi!</p>
        </div>
        <div class="cs-wyd-grid">
            @foreach($trust['handovers'] as $h)
                <figure class="cs-wyd-card">
                    <button type="button" class="cs-wyd-photo" data-wydanie="{{ $h->url }}" aria-label="Powiększ zdjęcie z wydania auta{{ $h->caption ? ': ' . $h->caption : '' }}">
                        <img src="{{ $h->url }}" alt="{{ $h->caption ? 'Wydanie auta klientowi: ' . $h->caption : 'Klient CertiCars przy odebranym samochodzie' }}" loading="lazy" decoding="async">
                    </button>
                    @if($h->caption)<figcaption>{{ $h->caption }}</figcaption>@endif
                </figure>
            @endforeach
        </div>
        @if($facebookUrl)
            <div class="cs-wyd-social">
                <a href="{{ $facebookUrl }}" target="_blank" rel="noopener"><span class="cs-fb" aria-hidden="true">f</span> Zobacz więcej na Facebooku <span aria-hidden="true">↗</span></a>
            </div>
        @endif
    </div>
    <dialog class="cs-wyd-lightbox" aria-label="Zdjęcie z wydania auta">
        <form method="dialog"><button class="cs-wyd-close" aria-label="Zamknij">×</button></form>
        <img src="" alt="">
    </dialog>
</section>
@endif

@if($trust['reviews']->isNotEmpty())
<!-- ============ ZAUFANIE: opinie z Google (Admin → Opinie i wydania) ============ -->
<section class="cs-op" id="opinie" aria-labelledby="cs-op-tytul">
    <div class="container">
        <div class="cs-op-head">
            <div>
                <div class="cs-eyebrow">Opinie Google</div>
                <h2 id="cs-op-tytul">Co mówią o nas klienci?</h2>
                <p>Przeczytaj, jak klienci oceniają zakup i obsługę w CertiCars.</p>
            </div>
            @if($googleRating && $googleCount)
                <a class="cs-op-summary" href="{{ $googleUrl ?: '#opinie' }}" @if($googleUrl) target="_blank" rel="noopener" @endif>
                    <span class="cs-google" aria-hidden="true"><span>G</span><span>o</span><span>o</span><span>g</span><span>l</span><span>e</span></span>
                    <span class="cs-op-summary-copy">
                        <strong>{{ number_format($googleRating, 1, ',', '') }} <span class="cs-stars" aria-hidden="true">{{ $googleStars }}</span></strong>
                        <small>Na podstawie {{ $googleCount }} opinii w Google</small>
                    </span>
                </a>
            @endif
        </div>
        <div class="cs-op-grid">
            @foreach($trust['reviews'] as $r)
                <figure class="cs-op-card">
                    <div class="cs-op-top">
                        <span class="cs-stars" role="img" aria-label="Ocena {{ $r->rating }} na 5">{{ str_repeat('★', $r->rating) . str_repeat('☆', 5 - $r->rating) }}</span>
                        <span class="cs-google-g" aria-hidden="true">G</span>
                    </div>
                    <blockquote><p>„{{ $r->body }}”</p></blockquote>
                    <figcaption>{{ $r->author }} <span>· opinia w Google</span></figcaption>
                </figure>
            @endforeach
        </div>
        @if($googleUrl)
            <div class="cs-op-cta"><a href="{{ $googleUrl }}" target="_blank" rel="noopener">Zobacz wszystkie opinie w Google →</a></div>
        @endif
    </div>
</section>
@endif

<script>
// Wydania aut: powiększenie zdjęcia. Opinie: długie skrócone do 6 linii z przyciskiem „Czytaj całość”.
(() => {
    const okno = document.querySelector('.cs-wyd-lightbox');
    if (okno) {
        const duze = okno.querySelector('img');
        document.querySelectorAll('[data-wydanie]').forEach(przycisk => przycisk.addEventListener('click', () => {
            duze.src = przycisk.dataset.wydanie;
            duze.alt = przycisk.querySelector('img').alt;
            okno.showModal();
        }));
        okno.addEventListener('click', e => { if (e.target === okno) okno.close(); });
    }
    document.querySelectorAll('.cs-op-card').forEach(karta => {
        const tekst = karta.querySelector('p');
        if (tekst.scrollHeight <= tekst.clientHeight + 2) return;
        const wiecej = document.createElement('button');
        wiecej.type = 'button';
        wiecej.className = 'cs-op-more';
        wiecej.textContent = 'Czytaj całość';
        wiecej.setAttribute('aria-expanded', 'false');
        wiecej.addEventListener('click', () => {
            const otwarte = karta.classList.toggle('rozwiniete');
            wiecej.textContent = otwarte ? 'Zwiń' : 'Czytaj całość';
            wiecej.setAttribute('aria-expanded', String(otwarte));
        });
        karta.querySelector('blockquote').after(wiecej);
    });
})();
</script>

@endsection
