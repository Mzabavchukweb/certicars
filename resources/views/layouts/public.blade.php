<!DOCTYPE html>
<html lang="pl">
<head>
    @include('layouts.partials.head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://unpkg.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Inter:wght@700;800;900&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Inter:wght@700;800;900&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Inter:wght@700;800;900&display=swap" rel="stylesheet"></noscript>
    <script src="https://unpkg.com/lucide@1.47.0/dist/umd/lucide.min.js" defer></script>
    <link rel="stylesheet" href="{{ asset('css/naglowek.css') }}?v={{ filemtime(public_path('css/naglowek.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/stopka.css') }}?v={{ filemtime(public_path('css/stopka.css')) }}">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        :root{
            --blue:#0066ff;--blue-h:#0052cc;--blue-bg:#e8f1ff;
            --orange:#ff6400;--orange-bg:rgba(255,100,0,.1);
            --text:#0f0f10;--text-2:#4b5563;--text-3:#6b7280;--text-4:#9ca3af;
            --bg:#f7f7f8;--bg-2:#f0f0f2;--white:#fff;
            --border:#e5e5e7;--border-l:#eeeef0;
            --radius:12px;--radius-lg:16px;
            --green:#10b981;--green-bg:#ecfdf5;--green-border:#a7f3d0;--green-dark:#047857;
            --yellow:#f59e0b;--yellow-bg:#fffbeb;--yellow-dark:#b45309;
            --red:#ef4444;--red-bg:#fef2f2;
            --shadow-sm:0 1px 2px rgba(0,0,0,.04);
            --shadow:0 1px 3px rgba(0,0,0,.05),0 4px 12px rgba(0,0,0,.04);
            --shadow-lg:0 8px 32px rgba(0,0,0,.08);
            --font-body:'Plus Jakarta Sans',system-ui,-apple-system,sans-serif;
            --font-heading:'Plus Jakarta Sans',system-ui,-apple-system,sans-serif;
        }
        /* overflow-x:clip zamiast samego hidden: hidden robi z html/body kontener przewijania i psuło przyklejony nagłówek (position:sticky); hidden zostaje dla starszych przeglądarek */
        html{scroll-behavior:smooth;overflow-x:hidden;overflow-x:clip}
        body{font-family:var(--font-body);color:var(--text);background:var(--white);line-height:1.55;-webkit-font-smoothing:antialiased;text-rendering:optimizeLegibility;overflow-x:hidden;overflow-x:clip;max-width:100vw}
        h1,h2,h3,h4{font-family:var(--font-heading);letter-spacing:-.02em}
        a{color:inherit;text-decoration:none}
        img{max-width:100%;display:block}
        button{font-family:inherit;cursor:pointer}
        input,select,textarea{font-family:inherit}
        :focus-visible{outline:2px solid var(--blue);outline-offset:2px;border-radius:4px}
        .skip-link{position:absolute;left:-9999px;top:0;background:var(--blue);color:#fff;padding:12px 18px;font-weight:600;font-size:13px;z-index:9999}
        .skip-link:focus{left:0}
        .container{max-width:1200px;margin:0 auto;padding:0 24px}

        /* ============ COMPONENTS ============ */
        /* Jedna skala przyciskow dla calego serwisu: promien 12 px (10 px dla malych),
           grubosc 700, rozmiary 13/14/15 px. Podstrony nie ustawiaja juz wlasnych ksztaltow. */
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 20px;border-radius:12px;font-size:14px;font-weight:700;font-family:inherit;border:none;cursor:pointer;transition:all .15s;text-decoration:none;line-height:1}
        .btn i{width:16px;height:16px;stroke-width:2.2}
        .btn svg{width:16px;height:16px;stroke-width:2.2}
        .btn-sm{padding:9px 16px;font-size:13px;border-radius:10px}
        .btn-blue{background:var(--blue);color:#fff}
        .btn-blue:hover{background:var(--blue-h);color:#fff}
        .btn-dark{background:#0a0a0a;color:#fff}
        .btn-dark:hover{background:#1a1a1a;color:#fff}
        .btn-outline{background:#fff;border:1px solid var(--border);color:var(--text)}
        .btn-outline:hover{background:var(--bg);border-color:var(--text-4)}
        .btn-ghost{background:transparent;color:var(--text)}
        .btn-ghost:hover{background:var(--bg)}
        .btn-lg{padding:15px 26px;font-size:15px;border-radius:12px}
        .btn-pill{border-radius:12px}  /* dawne „pigulki” — jeden ksztalt w calym serwisie */

        .badge{display:inline-flex;align-items:center;gap:5px;padding:5px 12px;border-radius:50px;font-size:11px;font-weight:600;line-height:1}
        .badge i{width:12px;height:12px;stroke-width:2.4}
        .badge-green{background:var(--green-bg);color:var(--green-dark);border:1px solid var(--green-border)}
        .badge-yellow{background:var(--yellow-bg);color:var(--yellow-dark);border:1px solid #fde68a}
        .badge-blue{background:var(--blue-bg);color:var(--blue);border:1px solid #bfdbfe}
        .badge-gray{background:var(--bg);color:var(--text-2);border:1px solid var(--border)}
        .badge-dark{background:#0a0a0a;color:#fff}

        /* ============ VCARD (shared vertical car card) ============
           Used by Podobne pojazdy on single-car page (resources/views/catalog/show.blade.php)
           and any other surface that imports this layout. Card hover effects
           intentionally removed — see catalog/index.blade.php for rationale.
           The vcard-link button keeps its own hover (it's a real CTA). */
        .vcard{background:#fff;border-radius:14px;overflow:hidden;border:1.5px solid var(--border-l);box-shadow:0 4px 16px rgba(0,0,0,.05),0 1px 4px rgba(0,0,0,.04);text-decoration:none;display:flex;flex-direction:column;color:inherit}
        .vcard-img{position:relative;width:100%;aspect-ratio:16/10;overflow:hidden;background:var(--bg)}
        .vcard-img img{width:100%;height:100%;object-fit:cover}
        .vcard-placeholder{width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:var(--bg)}
        .vcard-placeholder svg{width:40px;height:40px;stroke:var(--border);stroke-width:1.5;fill:none}
        .vcard-badge{position:absolute;top:12px;left:10px;background:var(--orange);color:#fff;padding:7px 16px 7px 22px;font-size:11px;font-weight:800;display:inline-flex;align-items:center;gap:5px;letter-spacing:.8px;text-transform:uppercase;box-shadow:0 4px 12px rgba(255,100,0,.4);clip-path:polygon(10px 0,100% 0,100% 100%,10px 100%,0 50%)}
        .vcard-badge::before{content:'';position:absolute;left:13px;top:50%;transform:translateY(-50%);width:6px;height:6px;border-radius:50%;background:#fff}
        .certi-check{position:absolute;bottom:10px;right:10px;background:rgba(0,0,0,.7);backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);color:#fff;padding:5px 10px;border-radius:8px;font-size:10px;font-weight:700;display:inline-flex;align-items:center;gap:5px;letter-spacing:.3px}
        .certi-check svg{width:12px;height:12px;stroke:#4ea3ff;stroke-width:2.5;fill:none}
        .vcard-body{padding:20px 22px;flex:1;display:flex;flex-direction:column}
        .vcard-title{font-size:16px;font-weight:800;color:#000;margin-bottom:8px;letter-spacing:-.2px;line-height:1.3}
        .vcard-specs{display:flex;flex-wrap:wrap;gap:5px;margin-bottom:16px}
        .vcard-specs span{background:#f0f2f5;padding:4px 10px;border-radius:8px;font-size:12px;color:#374151;display:inline-flex;align-items:center;gap:4px;font-weight:500;border:1px solid #e5e7eb}
        .vcard-specs span svg{width:12px;height:12px;stroke:#6b7280;stroke-width:1.8;fill:none}
        .vcard-bottom{margin-top:auto;display:flex;justify-content:space-between;align-items:center;padding-top:14px;border-top:1px solid var(--border-l);gap:10px;flex-wrap:wrap}
        .vcard-price{font-size:21px;font-weight:900;color:#000;letter-spacing:-.5px;line-height:1.1;white-space:nowrap}
        .vcard-price small{display:block;font-size:11px;font-weight:500;color:var(--text-3);letter-spacing:0;margin-top:1px}
        /* vcard-link is a real CTA button — keep its own hover state, but no
           longer driven by the parent .vcard:hover (which has been removed). */
        .vcard-link{font-size:12px;font-weight:700;color:#fff;background:var(--blue);padding:9px 16px;border-radius:8px;display:inline-flex;align-items:center;gap:8px;transition:background .15s;white-space:nowrap;flex-shrink:0}
        .vcard-link:hover{background:var(--blue-h)}
        .vcard-link svg{width:12px;height:12px;stroke:#fff;stroke-width:2.4;fill:none}
        /* Narrow cards (carousel on tablet, listing on mobile): if price + CTA
           don't fit side-by-side, stack them so neither has to break onto
           multiple lines. flex-wrap on .vcard-bottom + width:100% on the CTA
           below the wrap point. */
        @media(max-width:780px){
            .vcard-bottom{flex-direction:column;align-items:stretch;gap:12px}
            .vcard-link{justify-content:center;width:100%}
        }

        .section{padding:80px 0}
        .section-head{margin-bottom:32px;text-align:center}
        .section-title{font-size:32px;font-weight:800;color:var(--text);margin-bottom:8px;letter-spacing:-.6px}
        .section-sub{font-size:16px;color:var(--text-2);max-width:640px;margin:0 auto}
        @media(max-width:900px){
            .section-title{font-size:26px}
        }
        @media(max-width:768px){
            /* Footer collapses to 2-col at 900px and to 1-col at 600px —
               see the dedicated footer rules above; don't re-declare here. */
            .section{padding:48px 0}
            .section-title{font-size:24px}
            .container{padding:0 20px}
        }
        @keyframes floatPulse{0%,100%{box-shadow:0 6px 20px rgba(0,102,255,.4),0 0 0 0 rgba(0,102,255,.45)}50%{box-shadow:0 6px 20px rgba(0,102,255,.4),0 0 0 12px rgba(0,102,255,0)}}

        .float-call{position:fixed;bottom:24px;right:24px;width:56px;height:56px;background:var(--blue);color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 20px rgba(0,102,255,.4);z-index:60;animation:floatPulse 2.5s ease-in-out infinite;transition:transform .15s}
        .float-call:hover{transform:translateY(-2px) scale(1.05)}
        .float-call svg{width:22px;height:22px}
        @media(max-width:768px){.float-call{bottom:18px;right:18px;width:52px;height:52px}}
@yield('styles')
    
        /* Pelne ikony (Phosphor / Tabler filled) — wiele sekcji ustawia ikonom
           fill:none + stroke, co wymazaloby wypelnione ksztalty. */
        svg.cs-icon-solid{fill:currentColor!important;stroke:none!important}
</style>
</head>
<body>
    <a href="#main" class="skip-link">Przejdź do treści</a>

    @include('layouts.partials.naglowek')

    <main id="main">@yield('content')</main>

    <a href="tel:+48515440623" class="float-call" aria-label="Zadzwoń +48 515 440 623">
        <x-icon name="phone" size="28" :strokeWidth="2.2"/>
    </a>




    @include('layouts.partials.stopka')


    <script src="{{ asset('js/naglowek.js') }}?v={{ filemtime(public_path('js/naglowek.js')) }}"></script>
    <script>window.addEventListener('DOMContentLoaded',()=>{if(window.lucide)lucide.createIcons()});</script>
    <script>
    // ── Ulubione (localStorage) ──────────────────────────
    const FAV_KEY = 'certicars_favs';
    const getFavs = () => JSON.parse(localStorage.getItem(FAV_KEY) || '[]');
    const setFavs = v => localStorage.setItem(FAV_KEY, JSON.stringify(v));

    (function(){
        const favs = getFavs();
        document.querySelectorAll('[data-id]').forEach(btn => {
            if (favs.includes(+btn.dataset.id)) btn.classList.add('active');
        });
        const badge = document.getElementById('navFavBadge');
        if (badge) { badge.textContent = favs.length; badge.style.display = favs.length ? 'flex' : 'none'; }
        const mobBadge = document.getElementById('navMobFavCount');
        if (mobBadge) { mobBadge.textContent = favs.length; mobBadge.style.display = favs.length ? 'flex' : 'none'; }
    })();

    window.toggleFav = function(e, id) {
        e.preventDefault(); e.stopPropagation();
        let favs = getFavs();
        if (favs.includes(id)) {
            favs = favs.filter(f => f !== id);
            document.querySelectorAll(`[data-id="${id}"]`).forEach(b => b.classList.remove('active'));
            if (window.csTrack) window.csTrack('favorite_remove', {}, id);
        } else {
            favs.push(id);
            document.querySelectorAll(`[data-id="${id}"]`).forEach(b => b.classList.add('active'));
            if (window.csTrack) window.csTrack('favorite_add', {}, id);
        }
        setFavs(favs);
        const badge = document.getElementById('navFavBadge');
        if (badge) { badge.textContent = favs.length; badge.style.display = favs.length ? 'flex' : 'none'; }
        const mobBadge = document.getElementById('navMobFavCount');
        if (mobBadge) { mobBadge.textContent = favs.length; mobBadge.style.display = favs.length ? 'flex' : 'none'; }
    };
    </script>

    {{-- Lightbox --}}
    <style>
    .lb-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.92);z-index:1100;display:none;align-items:center;justify-content:center;animation:lb-fade .15s}
    .lb-backdrop.open{display:flex}
    @keyframes lb-fade{from{opacity:0}to{opacity:1}}
    .lb-stage{position:relative;width:100%;height:100%;display:flex;align-items:center;justify-content:center}
    .lb-img{max-width:92%;max-height:86%;object-fit:contain;border-radius:6px;box-shadow:0 20px 60px rgba(0,0,0,.4)}
    .lb-caption{position:absolute;bottom:18px;left:50%;transform:translateX(-50%);background:rgba(0,0,0,.7);color:#fff;padding:8px 16px;border-radius:8px;font-size:13px;max-width:80%;text-align:center}
    .lb-count{position:absolute;top:18px;left:50%;transform:translateX(-50%);background:rgba(0,0,0,.55);color:#fff;padding:5px 12px;border-radius:20px;font-size:12px;font-weight:600}
    .lb-x,.lb-nav{position:absolute;background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.15);border-radius:50%;width:44px;height:44px;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .15s}
    .lb-x:hover,.lb-nav:hover{background:rgba(255,255,255,.2)}
    .lb-x{top:18px;right:18px}
    .lb-x svg,.lb-nav svg{width:22px;height:22px}
    .lb-nav{top:50%;transform:translateY(-50%)}
    .lb-nav.prev{left:18px}.lb-nav.next{right:18px}
    .lb-thumbs{position:absolute;bottom:70px;left:0;right:0;display:flex;gap:6px;justify-content:center;padding:0 20px;overflow-x:auto;scrollbar-width:none}
    .lb-thumbs::-webkit-scrollbar{display:none}
    .lb-thumbs img{width:56px;height:38px;object-fit:cover;border-radius:5px;opacity:.45;cursor:pointer;border:2px solid transparent;flex-shrink:0}
    .lb-thumbs img.active{opacity:1;border-color:#fff}
    .lb-trigger{cursor:zoom-in}

    /* ============ VEHICLE LIST CARD (shared component) ============
       One canonical .lcard ruleset for the horizontal vehicle card used
       on both the catalog index and the homepage Wyróżnione section.
       Lives in the global layout so both pages — and any future page
       that drops in the car-list-card component — render identically
       with no CSS duplication. Markup in
       resources/views/components/car-list-card.blade.php.

       Outer wrapper is a div (NOT an a) because the CertiCheck pill
       inside is an <a download> and nested anchors are illegal HTML.
       Whole-card click target is the absolutely-positioned .lcard-link.
       .lcard-fav and .lcard-cta sit above it via z-index so they keep
       their own click handlers. */
    .cat-cards{display:flex;flex-direction:column;gap:12px}
    .home-listings{display:flex;flex-direction:column;gap:12px}

    /* Card row — fixed-height left rail + content with vertically
       centered text. Cards are deliberately compact (~180 px tall) so
       a stacked list reads dense + premium even with just one row. */
    .lcard{position:relative;display:flex;align-items:stretch;background:#fff;border:1px solid #eeeef0;border-radius:14px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.04),0 4px 16px rgba(0,0,0,.04);transition:box-shadow .18s ease,border-color .18s ease}
    .lcard:hover{border-color:#dbe3f0;box-shadow:0 2px 6px rgba(0,0,0,.05),0 8px 24px rgba(0,0,0,.06)}
    .lcard-link{position:absolute;inset:0;z-index:1;text-decoration:none;color:inherit;border-radius:inherit;cursor:pointer}
    .lcard-link:focus-visible{outline:2px solid #0066ff;outline-offset:-2px}

    /* Image rail — fixed 240×170 on desktop. align-self:stretch makes
       it match the card height so the right side never floats over an
       empty gutter, but the explicit aspect cap keeps cards compact. */
    .lcard-img{width:240px;min-width:240px;flex-shrink:0;align-self:stretch;height:170px;position:relative;overflow:hidden;background:linear-gradient(135deg,#eef4ff 0%,#e3ecfa 100%)}
    .lcard-img img{width:100%;height:100%;object-fit:cover;display:block}
    .lcard-img-placeholder{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#eef4ff 0%,#e3ecfa 100%)}
    .lcard-img-placeholder svg{width:48px;height:48px;stroke:#94a3b8;stroke-width:1.4;fill:none;opacity:.55}

    .lcard-badges{position:absolute;top:10px;left:10px;display:flex;flex-wrap:wrap;gap:6px;z-index:2}
    .lcard-badge-top{background:#f97316;color:#fff;font-size:10px;font-weight:800;padding:4px 9px;border-radius:5px;letter-spacing:.4px;text-transform:uppercase;box-shadow:0 1px 3px rgba(249,115,22,.3)}
    .lcard-badge-new{background:#0066ff;box-shadow:0 1px 3px rgba(0,102,255,.3)}

    .lcard-fav{position:absolute;top:8px;right:8px;width:34px;height:34px;background:rgba(255,255,255,.95);border:none;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .18s ease;box-shadow:0 1px 4px rgba(0,0,0,.18);z-index:2}
    .lcard-fav:hover{background:#fff;transform:scale(1.08)}
    .lcard-fav svg{width:15px;height:15px;stroke:#9ca3af;fill:none;stroke-width:2;transition:stroke .18s,fill .18s}
    .lcard-fav.active svg{stroke:#f97316;fill:#f97316}

    .lcard-photo-count{position:absolute;bottom:8px;right:8px;background:rgba(0,0,0,.65);color:#fff;font-size:10.5px;font-weight:600;padding:3px 7px;border-radius:4px;display:flex;align-items:center;gap:4px;z-index:2}
    .lcard-photo-count svg{width:11px;height:11px;stroke:#fff;fill:none;stroke-width:2}

    /* Content rail — vertically centered against the image rail so a
       compact card never leaves trailing whitespace on the right. */
    .lcard-content{flex:1;padding:16px 22px;display:flex;flex-direction:column;min-width:0;position:relative;justify-content:center}
    .lcard-main{display:flex;gap:20px;align-items:center;min-width:0}

    .lcard-info{flex:1;min-width:0;display:flex;flex-direction:column;gap:13px}
    .lcard-titlewrap{display:flex;align-items:center;gap:10px;min-width:0}
    .lcard-accent{flex-shrink:0;width:4px;height:20px;border-radius:2px;background:var(--blue)}
    .lcard-title{font-size:19px;font-weight:800;color:#0a0a0a;letter-spacing:-.3px;line-height:1.25;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin:0;min-width:0}

    /* Inline metadata row — single line, icons + label pairs separated
       by a thin vertical rule on desktop, wrap cleanly on mobile. */
    .lcard-specs{display:flex;flex-wrap:wrap;gap:4px 0;margin:0}
    @media(min-width:1300px){.lcard-specs{flex-wrap:nowrap}}
    .lcard-spec{display:inline-flex;align-items:center;gap:5px;font-size:12.5px;color:#475569;font-weight:500;padding-right:10px;margin-right:10px;border-right:1px solid #e5e7eb;white-space:nowrap;line-height:1.4}
    .lcard-spec:last-child{border-right:none;padding-right:0;margin-right:0}
    .lcard-spec:last-child{border-right:none;padding-right:0;margin-right:0}
    .lcard-spec svg{width:13px;height:13px;stroke:#64748b;fill:none;stroke-width:2;flex-shrink:0}

    .lcard-certicheck{margin-top:10px;position:relative;z-index:2}
    /* Badge CertiCheck NIE moze przesuwac tytulu i danych — kazda karta (z badge'em
       i bez) ma je w tym samym miejscu, wysrodkowane w pionie. Dlatego badge jest
       przypiety absolutnie do lewego dolnego rogu. Ponizej 721px karta sie
       stackuje, wiec tam wraca do normalnego przeplywu. */
    @media(min-width:721px){.lcard-certicheck{position:absolute;left:22px;bottom:16px;margin:0}}
    @media(min-width:721px) and (max-width:1024px){.lcard-certicheck{left:18px;bottom:14px}}

    /* Right actions column — price + CTA stacked, right-aligned, 160
       wide so the CTA fits without wrapping but doesn't dominate. */
    .lcard-actions{flex-shrink:0;min-width:160px;display:flex;flex-direction:column;align-items:flex-end;justify-content:center;gap:10px;align-self:stretch;border-left:1px solid #eef1f6;padding-left:28px}
    .lcard-price-label{font-size:11.5px;font-weight:900;color:var(--blue);text-transform:uppercase;letter-spacing:.6px;line-height:1;margin-bottom:7px}
    .lcard-price{font-size:24px;font-weight:900;color:#0a0a0a;letter-spacing:-.5px;line-height:1;white-space:nowrap}
    .lcard-cta{display:inline-flex;align-items:center;gap:6px;background:#fff;color:#0066ff;border:1.5px solid #0066ff;padding:8px 14px;border-radius:8px;font-size:12.5px;font-weight:700;text-decoration:none;transition:all .18s ease;position:relative;z-index:2;cursor:pointer;white-space:nowrap}
    .lcard-cta:hover{background:#0066ff;color:#fff;box-shadow:0 4px 12px rgba(0,102,255,.25)}
    .lcard-cta:focus-visible{outline:2px solid #0066ff;outline-offset:2px}
    .lcard-cta svg{width:13px;height:13px;stroke:currentColor;fill:none;stroke-width:2.4;flex-shrink:0;transition:transform .18s ease}
    .lcard-cta:hover svg{transform:translateX(2px)}

    /* Tablet — slightly narrower image, tighter padding. */
    @media(max-width:1024px){
        .lcard-img{width:220px;min-width:220px;height:160px}
        .lcard-content{padding:14px 18px}
        .lcard-actions{min-width:140px}
        .lcard-title{font-size:17.5px}
        .lcard-price{font-size:22px}
        .lcard-spec{font-size:12px}
    }

    /* Mobile — stack the card vertically. Image on top, content below;
       price+CTA become a horizontal footer row so they fit cleanly. */
    @media(max-width:720px){
        .lcard{flex-direction:column}
        .lcard-img{width:100%;min-width:0;height:190px}
        .lcard-content{padding:14px 16px;gap:10px}
        .lcard-main{flex-direction:column;align-items:stretch;gap:12px}
        /* flex-wrap — bez tego cena i CTA (oba white-space:nowrap) daja karcie
           min-content 340px. Grid katalogu nie moze zwezic kolumny ponizej
           min-content swojego dziecka, wiec cala strona wyjezdzala w prawo na
           waskich telefonach. Gdy brakuje miejsca, CTA schodzi pod cene. */
        .lcard-actions{min-width:0;width:100%;flex-direction:row;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;padding-top:10px;padding-left:0;border-left:none;border-top:1px solid #f1f5f9}
        .lcard-price{font-size:22px;min-width:0}
        .lcard-cta{flex-shrink:0}
        .lcard-spec{font-size:12px;padding-right:8px;margin-right:8px}
    }

    /* Very small phones — keep the CTA legible. */
    @media(max-width:380px){
        .lcard-content{padding:12px 14px}
        .lcard-title{font-size:16.5px;white-space:normal}
        .lcard-cta{padding:7px 11px;font-size:12px}
        .lcard-price{font-size:21px}
    }

    /* Bottom CTA on the homepage's featured section. Centered pill. */
    .home-listings-cta{display:flex;justify-content:center;margin-top:20px}
    .home-listings-cta-btn{display:inline-flex;align-items:center;gap:8px;background:#0066ff;color:#fff;padding:12px 20px;border-radius:12px;font-size:14px;font-weight:700;text-decoration:none;transition:all .18s ease;box-shadow:0 4px 12px rgba(0,102,255,.25)}
    .home-listings-cta-btn:hover{background:#0052cc;box-shadow:0 6px 18px rgba(0,102,255,.32);transform:translateY(-1px)}
    .home-listings-cta-btn svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2}
    @media(max-width:720px){
        .home-listings-cta{margin-top:16px}
        .home-listings-cta-btn{padding:12px 22px;font-size:13px}
    }
    </style>
    <div class="lb-backdrop" id="lbBackdrop">
        <div class="lb-stage">
            <div class="lb-count" id="lbCount"></div>
            <button type="button" class="lb-x" onclick="closeLb()" aria-label="Zamknij"><x-icon name="x" size="22"/></button>
            <button type="button" class="lb-nav prev" id="lbPrev" aria-label="Poprzednie"><x-icon name="chevron-left" size="22"/></button>
            <img class="lb-img" id="lbImg" alt="Powiększenie zdjęcia">
            <button type="button" class="lb-nav next" id="lbNext" aria-label="Następne"><x-icon name="chevron-right" size="22"/></button>
            <div class="lb-thumbs" id="lbThumbs"></div>
            <div class="lb-caption" id="lbCaption"></div>
        </div>
    </div>
    <script>
    (function(){
        const bd=document.getElementById('lbBackdrop'),img=document.getElementById('lbImg'),cap=document.getElementById('lbCaption'),count=document.getElementById('lbCount'),thumbs=document.getElementById('lbThumbs');
        let items=[],idx=0;
        function render(){
            const it=items[idx];if(!it)return;
            img.src=it.src;img.alt=it.caption||'';
            cap.textContent=it.caption||'';cap.style.display=it.caption?'block':'none';
            count.textContent=(idx+1)+' / '+items.length;count.style.display=items.length>1?'block':'none';
            document.getElementById('lbPrev').style.display=items.length>1?'flex':'none';
            document.getElementById('lbNext').style.display=items.length>1?'flex':'none';
            thumbs.style.display=items.length>1?'flex':'none';
            if(items.length>1){
                thumbs.innerHTML=items.map((x,i)=>`<img src="${x.src}" data-i="${i}" class="${i===idx?'active':''}" alt="">`).join('');
                thumbs.querySelectorAll('img').forEach(t=>t.addEventListener('click',()=>{idx=+t.dataset.i;render()}));
                thumbs.querySelector('img.active')?.scrollIntoView({inline:'center',block:'nearest',behavior:'smooth'});
            }
        }
        function next(){if(items.length<2)return;idx=(idx+1)%items.length;render()}
        function prev(){if(items.length<2)return;idx=(idx-1+items.length)%items.length;render()}
        window.closeLb=()=>bd.classList.remove('open');
        window.openLbAt=(arr,i)=>{items=arr;idx=i||0;render();bd.classList.add('open')};
        document.getElementById('lbNext').addEventListener('click',next);
        document.getElementById('lbPrev').addEventListener('click',prev);
        bd.addEventListener('click',e=>{if(e.target===bd||e.target.classList.contains('lb-stage'))closeLb()});
        document.addEventListener('keydown',e=>{
            if(!bd.classList.contains('open'))return;
            if(e.key==='Escape')closeLb();
            if(e.key==='ArrowRight')next();
            if(e.key==='ArrowLeft')prev();
        });
        window.initLightbox=()=>{
            const all=[...document.querySelectorAll('[data-lightbox]')];
            all.forEach(el=>{if(el.dataset.lbBound)return;el.dataset.lbBound='1';el.classList.add('lb-trigger');
                el.addEventListener('click',e=>{
                    e.preventDefault();
                    const g=el.dataset.gallery;
                    const group=g?all.filter(x=>x.dataset.gallery===g):[el];
                    const arr=group.map(x=>({src:x.dataset.lightbox,caption:x.dataset.caption||''}));
                    const i=group.indexOf(el);
                    openLbAt(arr,Math.max(0,i));
                });
            });
        };
        document.addEventListener('DOMContentLoaded',initLightbox);
    })();
    </script>

    @include('layouts.partials.analytics')
    @stack('scripts')
    @include('layouts.partials.cookie-banner')
</body>
</html>
