/* Strona ogłoszenia auta: zachowanie 1:1 z projektu klienta (ogloszenie.html),
   podłączone do danych auta (#car-data), formularza /zapytanie, obserwowanych
   (certicars_favs, wspólne z listą ofert) i odtwarzacza 360° z panelu. */
(() => {
  'use strict';
  const $ = id => document.getElementById(id);
  const all = (sel, root = document) => [...root.querySelectorAll(sel)];
  const money = new Intl.NumberFormat('pl-PL', {maximumFractionDigits: 0});
  const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const car = JSON.parse($('car-data').textContent);
  const sets = car.sets || {};
  const setNames = {photos: 'galeria zdjęć', damage: 'zdjęcia stanu pojazdu', documents: 'dokumenty'};
  const tabs = all('.gallery-tab');
  let set = 'photos', photos = sets.photos || [], active = 0, mode = 'photos';
  let returnFocus = null, openModal = null, toastTimer;

  function toast(message) {
    clearTimeout(toastTimer); $('toast').textContent = message; $('toast').classList.add('show');
    toastTimer = setTimeout(() => $('toast').classList.remove('show'), 3400);
  }
  function revealThumbnail(b) {
    if (!b) return;
    const list = b.parentElement;
    const start = b.getBoundingClientRect().left - list.getBoundingClientRect().left + list.scrollLeft;
    if (start < list.scrollLeft || start + b.offsetWidth > list.scrollLeft + list.clientWidth) {
      list.scrollTo({left: Math.max(0, start - list.clientWidth / 2 + b.offsetWidth / 2), behavior: reduced ? 'auto' : 'smooth'});
    }
  }
  function thumbButton(p, i, onClick, withAlt) {
    const b = document.createElement('button'); b.className = 'thumb'; b.type = 'button';
    b.setAttribute('aria-label', `Pokaż zdjęcie ${i + 1}`);
    const img = document.createElement('img'); img.loading = 'lazy'; img.decoding = 'async'; img.src = p.src; img.alt = withAlt ? p.alt || '' : '';
    b.append(img); b.addEventListener('click', onClick); return b;
  }

  /* ---------- Galeria: zdjęcia, zdjęcia stanu, dokumenty ---------- */
  const thumbsEl = $('thumbs');
  function renderThumbs() {
    thumbsEl.replaceChildren(...photos.map((p, i) => thumbButton(p, i, () => showPhoto(i), true)));
  }
  all('.thumb', thumbsEl).forEach((b, i) => b.addEventListener('click', () => showPhoto(i)));
  function selectTab(m) {
    tabs.forEach(b => {const on = b.dataset.mode === m; b.setAttribute('aria-selected', String(on)); b.tabIndex = on ? 0 : -1;});
  }
  function showPhoto(index, reveal = false) {
    if (!photos.length) return;
    stopTour();
    active = (index + photos.length) % photos.length;
    mode = 'photos';
    $('hero-img').src = photos[active].src;
    $('hero-img').alt = photos[active].alt || car.title;
    $('photo-open').setAttribute('aria-label', `Powiększ zdjęcie ${active + 1} z ${photos.length}`);
    $('gallery-counter').textContent = `${active + 1} / ${photos.length}`;
    $('gallery-mode').textContent = '';
    $('hero-photo').classList.remove('is-tour');
    $('tour-shortcut')?.setAttribute('aria-pressed', 'false');
    $('prev-pic').hidden = photos.length < 2; $('next-pic').hidden = photos.length < 2;
    selectTab(set);
    all('.thumb', thumbsEl).forEach((b, i) => {b.classList.toggle('is-active', i === active); b.setAttribute('aria-pressed', String(i === active));});
    if (reveal) revealThumbnail(thumbsEl.children[active]);
  }
  function showSet(name) {
    if (name !== set) {set = name; photos = sets[name] || []; active = 0; renderThumbs(); renderModalThumbs();}
    showPhoto(active, true);
  }

  /* ---------- 360°: klatki (arkusze) albo panorama ---------- */
  const cache = {};
  function img(url, prio) {
    let im = cache[url];
    if (!im) {im = new Image(); im.decoding = 'async'; if (prio) try {im.fetchPriority = prio;} catch (_) {} im.src = url; cache[url] = im;}
    return im;
  }
  const ready = im => !!(im && im.complete && im.naturalWidth > 0);
  function framesOf(kind) {
    const pane = document.querySelector(`.hero-360[data-tour="${kind}"]`);
    if (!pane || !pane.dataset.frames) return null;
    let urls = [], sp = null;
    try {urls = JSON.parse(pane.dataset.frames || '[]');} catch (_) {}
    try {sp = JSON.parse(pane.dataset.sprites || 'null');} catch (_) {}
    const n = sp ? sp.n : urls.length;
    return n > 1 ? {n, urls, sp} : null;
  }
  function preload(kind, full) {
    const src = framesOf(kind); if (!src) return;
    if (src.sp) {img(src.sp.preview, 'high'); img(src.sp.sheets[0], 'high'); if (full) src.sp.sheets.forEach(u => img(u, 'low'));}
    else {img(src.urls[0], 'high'); if (full) src.urls.forEach(u => img(u, 'low'));}
  }
  // Odtwarzacz klatek w podanym panelu; obraca się sam do pierwszego chwytu. Zwraca destroy().
  function frameViewer(pane, kind) {
    const src = framesOf(kind); if (!pane || !src) return null;
    const n = src.n, S = src.sp;
    let canvas = pane.querySelector('canvas.cs-360-canvas');
    if (!canvas) {canvas = document.createElement('canvas'); canvas.className = 'cs-360-canvas'; pane.prepend(canvas);}
    const legacy = pane.querySelector('.cs-interior-frames-img'); if (legacy) legacy.style.display = 'none';
    const ctx = canvas.getContext('2d'), bar = pane.querySelector('.cs-interior-frames-progress span');
    preload(kind, true);
    function frameSource(i) {
      if (S) {
        const sheet = img(S.sheets[Math.floor(i / S.per)]);
        if (ready(sheet)) return [sheet, 0, (i % S.per) * S.h, S.w, S.h, true];
        const pv = img(S.preview);
        if (ready(pv)) return [pv, (i % S.pcols) * S.pw, Math.floor(i / S.pcols) * S.ph, S.pw, S.ph, false];
        return null;
      }
      const im = img(src.urls[i]);
      if (ready(im)) return [im, 0, 0, im.naturalWidth, im.naturalHeight, true];
      for (let d = 1; d <= n / 2; d++) {
        const a = cache[src.urls[(i + d) % n]], b = cache[src.urls[(i - d + n) % n]];
        if (ready(a)) return [a, 0, 0, a.naturalWidth, a.naturalHeight, false];
        if (ready(b)) return [b, 0, 0, b.naturalWidth, b.naturalHeight, false];
      }
      return null;
    }
    let current = 0, shownHi = false;
    function draw() {
      const r = pane.getBoundingClientRect(), dpr = Math.min(2, devicePixelRatio || 1);
      const cw = Math.max(1, Math.round(r.width * dpr)), ch = Math.max(1, Math.round(r.height * dpr));
      if (canvas.width !== cw || canvas.height !== ch) {canvas.width = cw; canvas.height = ch;}
      const f = frameSource(current); if (!f) return;
      const sc = Math.max(cw / f[3], ch / f[4]), dw = f[3] * sc, dh = f[4] * sc;
      ctx.imageSmoothingQuality = 'high';
      ctx.drawImage(f[0], f[1], f[2], f[3], f[4], (cw - dw) / 2, (ch - dh) / 2, dw, dh);
      shownHi = f[5]; pane.classList.toggle('is-lowres', !f[5]);
      if (bar) bar.style.width = (current / (n - 1) * 100) + '%';
    }
    const setFrame = i => {current = ((i % n) + n) % n; draw();};
    const onLoad = () => {if (!shownHi) draw();};
    (S ? [S.preview, ...S.sheets] : src.urls).forEach(u => {const im = img(u); if (!ready(im)) im.addEventListener('load', onLoad, {once: true});});
    draw();
    const STEP = 85; let raf = null, last = 0, acc = 0;
    function tick(ts) {
      if (!raf) return;
      if (!last) last = ts;
      acc += ts - last; last = ts;
      while (acc >= STEP) {acc -= STEP; const nx = (current + 1) % n; if (frameSource(nx)) setFrame(nx); else {acc = 0; break;}}
      raf = requestAnimationFrame(tick);
    }
    const stopAuto = () => {if (raf) {cancelAnimationFrame(raf); raf = null;}};
    raf = requestAnimationFrame(tick);
    let dragging = false, lastX = 0, dx = 0;
    const px = () => Math.max(4, (pane.clientWidth || 800) / n);
    function onDown(e) {
      stopAuto(); dragging = true; pane.classList.add('is-dragging');
      lastX = e.touches ? e.touches[0].clientX : e.clientX; dx = 0;
      if (!e.touches && e.cancelable) e.preventDefault();
    }
    function onMove(e) {
      if (!dragging) return;
      const x = e.touches ? e.touches[0].clientX : e.clientX;
      dx += x - lastX; lastX = x;
      const step = px();
      while (dx >= step) {setFrame(current + 1); dx -= step;}
      while (dx <= -step) {setFrame(current - 1); dx += step;}
      if (e.cancelable) e.preventDefault();
    }
    function onUp() {dragging = false; pane.classList.remove('is-dragging');}
    pane.addEventListener('mousedown', onDown); addEventListener('mousemove', onMove); addEventListener('mouseup', onUp);
    pane.addEventListener('touchstart', onDown, {passive: true}); pane.addEventListener('touchmove', onMove, {passive: false});
    pane.addEventListener('touchend', onUp); pane.addEventListener('touchcancel', onUp);
    const ro = window.ResizeObserver ? new ResizeObserver(draw) : null; ro?.observe(pane);
    return () => {
      stopAuto(); ro?.disconnect();
      pane.removeEventListener('mousedown', onDown); removeEventListener('mousemove', onMove); removeEventListener('mouseup', onUp);
      pane.removeEventListener('touchstart', onDown); pane.removeEventListener('touchmove', onMove);
      pane.removeEventListener('touchend', onUp); pane.removeEventListener('touchcancel', onUp);
    };
  }
  // Panorama (Pannellum z CDN, ładowana dopiero przy pierwszym użyciu). Zwraca destroy().
  let pannellumLoading = null;
  function loadPannellum() {
    if (window.pannellum) return Promise.resolve();
    if (!pannellumLoading) pannellumLoading = new Promise((resolve, reject) => {
      const css = document.createElement('link'); css.rel = 'stylesheet'; css.href = 'https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css';
      const s = document.createElement('script'); s.src = 'https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js';
      s.onload = resolve; s.onerror = reject; document.head.append(css, s);
    });
    return pannellumLoading;
  }
  function panoViewer(container, url) {
    let viewer = null, gone = false;
    loadPannellum().then(() => {
      if (gone) return;
      // Bez okienka ładowania Pannellum: pokazywało surowy postęp pobierania („5 MB / 18 MB”).
      viewer = pannellum.viewer(container, {type: 'equirectangular', panorama: url, autoLoad: true, showLoadingBox: false,
        showZoomCtrl: true, showFullscreenCtrl: false, compass: false, hfov: 100, minHfov: 50, maxHfov: 120,
        autoRotate: -2, autoRotateInactivityDelay: 3000});
    }).catch(() => toast('Nie udało się wczytać widoku 360°. Odśwież stronę.'));
    return () => {gone = true; viewer?.destroy(); container.replaceChildren();};
  }
  function tourViewer(pane, kind, panoUrl) {
    return panoUrl ? panoViewer(pane, panoUrl) : frameViewer(pane, kind);
  }

  const heroPanes = all('.hero-360');
  let heroDestroy = null;
  function stopTour() {
    heroDestroy?.(); heroDestroy = null;
    heroPanes.forEach(p => {p.hidden = true;});
  }
  const pendingModal = $('cs360PendingModal');
  function showTour(type) {
    const tab = tabs.find(b => b.dataset.mode === type);
    if (tab?.dataset.status === 'processing') {openDialog(pendingModal); return;}
    const pane = heroPanes.find(p => p.dataset.tour === type); if (!pane) return;
    stopTour();
    mode = type;
    pane.hidden = false;
    heroDestroy = tourViewer(pane, type, pane.dataset.panoSrc);
    $('gallery-counter').textContent = 'Widok 360°';
    $('gallery-mode').textContent = type === 'out' ? 'Przeciągnij, aby obrócić samochód' : 'Przeciągnij, aby rozejrzeć się po wnętrzu';
    $('hero-photo').classList.add('is-tour');
    $('tour-shortcut')?.setAttribute('aria-pressed', 'true');
    $('prev-pic').hidden = true; $('next-pic').hidden = true;
    selectTab(type);
    all('.thumb', thumbsEl).forEach(b => {b.classList.remove('is-active'); b.setAttribute('aria-pressed', 'false');});
  }
  $('tour-shortcut')?.addEventListener('click', e => showTour(e.currentTarget.dataset.tour));
  tabs.forEach((b, i) => {
    b.addEventListener('click', () => {
      const m = b.dataset.mode;
      if (m === 'out' || m === 'in') showTour(m);
      else if (m === 'paint') $('pomiary-lakieru')?.scrollIntoView({behavior: reduced ? 'auto' : 'smooth', block: 'center'});
      else showSet(m);
    });
    b.addEventListener('keydown', e => {
      if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(e.key)) return;
      e.preventDefault();
      const n = e.key === 'Home' ? 0 : e.key === 'End' ? tabs.length - 1 : (i + (e.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length;
      tabs[n].focus(); tabs[n].click();
    });
  });
  $('prev-pic').addEventListener('click', () => showPhoto(active - 1, true));
  $('next-pic').addEventListener('click', () => showPhoto(active + 1, true));
  // Zamiar obejrzenia 360° (najechanie, dotknięcie, fokus): klatki pobierają się od razu.
  all('[data-panorama], .gallery-tab[data-mode="out"], .gallery-tab[data-mode="in"], #tour-shortcut').forEach(el => {
    const kind = el.dataset.panorama || el.dataset.mode || el.dataset.tour;
    const go = () => preload(kind, true);
    el.addEventListener('pointerenter', go, {once: true}); el.addEventListener('focus', go, {once: true});
  });
  addEventListener('load', () => {
    const conn = navigator.connection || {};
    if (conn.saveData || /(^|-)2g$/.test(conn.effectiveType || '')) return;
    (window.requestIdleCallback || (f => setTimeout(f, 200)))(() => {preload('out'); preload('in');});
  });

  /* ---------- Okna dialogowe ---------- */
  function closeModal() {
    if (!openModal) return;
    if (openModal === lightbox360) {lightboxDestroy?.(); lightboxDestroy = null;}
    openModal.classList.remove('open', 'is-open'); openModal.setAttribute('aria-hidden', 'true');
    all('[data-page-root]').forEach(el => {el.inert = false;});
    document.body.classList.remove('locked');
    openModal = null;
    returnFocus?.focus({preventScroll: true});
  }
  function openDialog(el) {
    if (!el) return;
    if (openModal) closeModal();
    returnFocus = document.activeElement;
    openModal = el;
    all('[data-page-root]').forEach(root => {root.inert = true;});
    document.body.classList.add('locked');
    el.classList.add(el === pendingModal ? 'is-open' : 'open'); el.setAttribute('aria-hidden', 'false');
    el.querySelector('[data-close], [data-close-360], [data-close-pending]')?.focus();
  }

  // Powiększenie zdjęć (bieżący zestaw galerii albo zdjęcia jednego śladu z sekcji stanu).
  const modalThumbs = $('modal-thumbs');
  let extra = null; // {photos, index, title} dla zdjęć spoza galerii
  function renderModalThumbs() {
    const list = extra ? extra.photos : photos;
    modalThumbs.replaceChildren(...list.map((p, i) => thumbButton(p, i, () => {
      if (extra) extra.index = i; else showPhoto(i);
      renderLightbox();
    })));
  }
  function renderLightbox() {
    const list = extra ? extra.photos : photos, idx = extra ? extra.index : active;
    $('modal-title').textContent = extra ? extra.title : `${car.short} · ${setNames[set]}`;
    $('modal-subtitle').textContent = `${idx + 1} z ${list.length} zdjęć`;
    $('modal-image').src = list[idx].src;
    $('modal-image').alt = list[idx].alt || car.title;
    $('modal-note-text').textContent = extra ? 'Zdjęcia z oględzin tego egzemplarza.' : 'Zdjęcia z galerii tego egzemplarza.';
    $('modal-prev').hidden = $('modal-next').hidden = list.length < 2;
    modalThumbs.hidden = list.length < 2;
    all('.thumb', modalThumbs).forEach((b, i) => {b.classList.toggle('is-active', i === idx); b.setAttribute('aria-pressed', String(i === idx));});
    if (openModal) revealThumbnail(modalThumbs.children[idx]);
  }
  function stepLightbox(d) {
    if (extra) extra.index = (extra.index + d + extra.photos.length) % extra.photos.length; else showPhoto(active + d);
    renderLightbox();
  }
  function openLightbox() {
    if (mode !== 'photos') {open360(mode); return;}
    if (!photos.length) return;
    extra = null; renderModalThumbs(); renderLightbox(); openDialog($('photo-modal'));
    revealThumbnail(modalThumbs.children[active]);
  }
  window.ccOpenPhotos = (list, index, title) => {
    if (!list.length) return;
    extra = {photos: list, index, title}; renderModalThumbs(); renderLightbox(); openDialog($('photo-modal'));
  };
  $('photo-open').addEventListener('click', openLightbox);
  $('expand-gallery').addEventListener('click', openLightbox);
  $('modal-prev').addEventListener('click', () => stepLightbox(-1));
  $('modal-next').addEventListener('click', () => stepLightbox(1));

  // Pełny ekran 360° z kafelków sekcji „Widok 360°” i z galerii.
  const lightbox360 = $('cs360Lightbox');
  let lightboxDestroy = null;
  function open360(kind) {
    const tab = tabs.find(b => b.dataset.mode === kind);
    if (tab?.dataset.status === 'processing' || !lightbox360) {openDialog(pendingModal); return;}
    const source = heroPanes.find(p => p.dataset.tour === kind); if (!source) return;
    const framesPane = $('cs360LightboxPane'), panoPane = $('cs360LightboxPannellum');
    const panoUrl = source.dataset.panoSrc;
    framesPane.hidden = !!panoUrl; panoPane.hidden = !panoUrl;
    framesPane.dataset.frames = source.dataset.frames || ''; framesPane.dataset.sprites = source.dataset.sprites || '';
    $('cs360LightboxTitle').querySelector('span').textContent = kind === 'out' ? 'Widok 360° · z zewnątrz' : 'Widok 360° · wnętrze';
    openDialog(lightbox360);
    lightboxDestroy = panoUrl ? panoViewer(panoPane, panoUrl) : frameViewer(framesPane, kind);
  }
  all('[data-panorama]').forEach(b => b.addEventListener('click', () => open360(b.dataset.panorama)));
  all('[data-close], [data-close-360], [data-close-pending]').forEach(b => b.addEventListener('click', closeModal));
  all('.modal, .cs-360-modal').forEach(m => m.addEventListener('click', e => {if (e.target === m) closeModal();}));
  document.addEventListener('keydown', e => {
    if (!openModal) return;
    if (e.key === 'Escape') {e.preventDefault(); closeModal(); return;}
    if (openModal.id === 'photo-modal' && ['ArrowLeft', 'ArrowRight'].includes(e.key)) {e.preventDefault(); stepLightbox(e.key === 'ArrowRight' ? 1 : -1);}
    if (e.key === 'Tab') {
      const focusable = all('a[href],button,input,select,textarea,[tabindex="0"]', openModal).filter(el => !el.disabled && !el.hidden && el.getClientRects().length);
      const first = focusable[0], last = focusable.at(-1);
      if (!focusable.includes(document.activeElement)) {e.preventDefault(); (e.shiftKey ? last : first)?.focus(); return;}
      if (e.shiftKey && document.activeElement === first) {e.preventDefault(); last.focus();}
      if (!e.shiftKey && document.activeElement === last) {e.preventDefault(); first.focus();}
    }
  });
  // Gest przewijania zdjęć; pionowe przewijanie strony pozostaje dostępne.
  function addSwipe(el, onSwipe) {
    let x = 0, y = 0, moved = false;
    el.addEventListener('touchstart', e => {x = e.touches[0].clientX; y = e.touches[0].clientY; moved = false;}, {passive: true});
    el.addEventListener('touchend', e => {
      const dx = e.changedTouches[0].clientX - x, dy = e.changedTouches[0].clientY - y;
      if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy) * 1.4) {moved = true; onSwipe(dx < 0 ? 1 : -1);}
    }, {passive: true});
    el.addEventListener('click', e => {if (moved) {e.preventDefault(); e.stopImmediatePropagation(); moved = false;}}, true);
  }
  addSwipe($('photo-open'), d => {if (mode === 'photos') showPhoto(active + d, true);});
  addSwipe($('modal-media'), stepLightbox);
  showPhoto(0);

  /* ---------- Obserwowane (lista wspólna z ofertą) ---------- */
  const favKey = 'certicars_favs';
  const readFavs = () => {try {return JSON.parse(localStorage.getItem(favKey) || '[]').map(Number);} catch (_) {return [];}};
  function setFav(id, on) {
    const favs = readFavs().filter(x => x !== id);
    if (on) favs.push(id);
    try {localStorage.setItem(favKey, JSON.stringify(favs));} catch (_) {}
    toast(on ? 'Samochód dodany do obserwowanych.' : 'Samochód usunięty z obserwowanych.');
  }
  function renderFavorite() {
    const saved = readFavs().includes(car.id);
    $('favorite').classList.toggle('is-favorite', saved); $('favorite').setAttribute('aria-pressed', String(saved));
    $('favorite-label').textContent = saved ? 'Obserwujesz' : 'Obserwuj';
    $('nav-faves').classList.toggle('is-saved', saved); $('nav-faves').setAttribute('aria-pressed', String(saved));
    $('nav-faves').setAttribute('aria-label', saved ? 'Usuń samochód z obserwowanych' : 'Obserwuj ten samochód');
  }
  const toggleFavorite = () => {setFav(car.id, !readFavs().includes(car.id)); renderFavorite();};
  $('favorite').addEventListener('click', toggleFavorite); $('nav-faves').addEventListener('click', toggleFavorite); renderFavorite();
  all('.related-favorite').forEach(button => {
    const id = Number(button.dataset.related);
    const render = () => {const on = readFavs().includes(id); button.classList.toggle('is-saved', on); button.setAttribute('aria-pressed', String(on));};
    render();
    button.addEventListener('click', e => {e.preventDefault(); setFav(id, !readFavs().includes(id)); render();});
  });

  /* ---------- Menu mobilne, dymki informacyjne, wyposażenie ---------- */
  const menu = $('menu-toggle'), mobileNav = $('mobile-nav');
  function closeMenu() {mobileNav.classList.remove('open'); menu.setAttribute('aria-expanded', 'false'); menu.setAttribute('aria-label', 'Otwórz menu');}
  menu.addEventListener('click', () => {const open = mobileNav.classList.toggle('open'); menu.setAttribute('aria-expanded', String(open)); menu.setAttribute('aria-label', open ? 'Zamknij menu' : 'Otwórz menu');});
  mobileNav.addEventListener('click', e => {if (e.target.closest('a')) closeMenu();});
  document.addEventListener('keydown', e => {if (e.key === 'Escape' && mobileNav.classList.contains('open')) {closeMenu(); menu.focus();}});
  document.addEventListener('click', e => {all('.benefit-info[open]').forEach(info => {if (!info.contains(e.target)) info.open = false;});});
  document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    all('.benefit-info[open]').forEach(info => {info.open = false; if (info.contains(document.activeElement)) info.querySelector('summary').focus();});
  });
  const eqToggle = $('equip-toggle');
  eqToggle?.addEventListener('click', () => {
    const expanded = $('wyposazenie').classList.toggle('open');
    eqToggle.setAttribute('aria-expanded', String(expanded));
    $('equip-label').textContent = expanded ? 'Pokaż mniej wyposażenia' : 'Pokaż pełne wyposażenie';
    if (!expanded) eqToggle.scrollIntoView({block: 'nearest', behavior: reduced ? 'auto' : 'smooth'});
  });

  /* ---------- Finansowanie: symulacja przy założonym RRSO 13%, bez opłat ---------- */
  function monthlyPayment(principal, months, apr) {
    if (principal <= 0) return 0;
    const r = Math.pow(1 + apr, 1 / 12) - 1;
    return r === 0 ? principal / months : principal * r / (1 - Math.pow(1 + r, -months));
  }
  const deposit = $('fin-deposit');
  function updateFinanceInquiry() {
    const price = car.price;
    const dep = Math.max(0, Math.min(price, Number(deposit.value) || 0)), months = Number($('fin-months').value), principal = price - dep;
    $('fin-result-value').textContent = money.format(Math.round(monthlyPayment(principal, months, 0.13)));
    $('finance-amount').textContent = money.format(principal) + ' zł';
    const body = `Dzień dobry, proszę o ofertę finansowania: ${car.title} (cena ${money.format(price)} zł).\nWpłata własna: ${money.format(dep)} zł.\nOkres: ${months} miesięcy.\nProszę o informację o racie, wszystkich kosztach i warunkach.`;
    $('finance-inquiry').href = 'mailto:kontakt@certicars.pl?subject=' + encodeURIComponent('Finansowanie: ' + car.title) + '&body=' + encodeURIComponent(body);
  }
  if (deposit) {
    deposit.addEventListener('input', updateFinanceInquiry);
    deposit.addEventListener('change', () => {deposit.value = Math.max(0, Math.min(car.price, Number(deposit.value) || 0)); updateFinanceInquiry();});
    $('fin-months').addEventListener('change', updateFinanceInquiry); updateFinanceInquiry();
  }

  /* ---------- Formularz kontaktowy: wysyłka do /zapytanie ---------- */
  const form = $('contact-form');
  const contactMessages = {
    vehicle: ['Napisz do nas', 'Zapytaj o samochód lub umów oględziny.', `Dzień dobry, interesuje mnie ${car.title}. Czy samochód jest dostępny i kiedy mogę go obejrzeć?`],
    vin: ['Zapytaj o numer VIN', 'Prześlemy dane potrzebne do sprawdzenia auta.', `Dzień dobry, proszę o numer VIN: ${car.title}.`],
    finance: ['Zapytaj o finansowanie', 'Przekażemy zapytanie z wybranymi parametrami.', ''],
    warranty: ['Zapytaj o gwarancję', 'Sprawdź dostępny pakiet dla tego samochodu.', `Dzień dobry, proszę o informacje o pakietach GetHelp dla auta ${car.title}: zakresie ochrony, cenach i warunkach.`],
    delivery: ['Zapytaj o dostawę', 'Podaj miejscowość w treści wiadomości.', `Dzień dobry, interesuje mnie dostawa auta ${car.title}. Proszę o informację o koszcie i możliwym terminie. Miejscowość: `],
    registration: ['Pomoc w rejestracji', 'Zapytaj o formalności przy zakupie tego auta.', `Dzień dobry, proszę o informacje o pomocy w rejestracji auta ${car.title}.`],
    insurance: ['Zapytaj o ubezpieczenie', 'Ustalimy szczegóły potrzebne do przygotowania oferty.', `Dzień dobry, proszę o kontakt w sprawie ubezpieczenia OC / AC dla auta ${car.title}.`],
  };
  const params = new URLSearchParams(location.search);
  all('[data-utm]', form).forEach(input => {input.value = params.get(input.name) || '';});
  $('contact-page').value = location.href.split('#')[0];
  $('contact-referrer').value = document.referrer;
  let activeContext = '', generated = '';
  const feedback = $('contact-feedback'), submit = $('contact-submit');
  function clearErrors() {
    all('.contact-error', form).forEach(el => el.remove());
    all('[aria-invalid]', form).forEach(el => el.removeAttribute('aria-invalid'));
    feedback.hidden = true; feedback.classList.remove('is-error', 'is-success');
  }
  function fieldError(name, message) {
    const input = form.elements[name]; if (!input) return;
    input.setAttribute('aria-invalid', 'true');
    const err = document.createElement('span'); err.className = 'contact-error'; err.textContent = message;
    (input.type === 'checkbox' ? input.closest('label') : input).after(err);
  }
  function showFeedback(text, ok) {
    feedback.textContent = text; feedback.hidden = false; feedback.classList.add(ok ? 'is-success' : 'is-error');
    feedback.focus({preventScroll: true}); feedback.scrollIntoView({block: 'nearest', behavior: reduced ? 'auto' : 'smooth'});
  }
  all('[data-contact]').forEach(link => link.addEventListener('click', e => {
    if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    e.preventDefault();
    const context = link.dataset.contact;
    const [title, subtitle, fallback] = contactMessages[context] || contactMessages.vehicle;
    const message = context === 'finance' ? new URL(link.href).searchParams.get('body') || fallback : fallback;
    const field = $('contact-message');
    if (context !== activeContext || !field.value.trim() || field.value === generated) field.value = message;
    activeContext = context; generated = message;
    $('contact-title').textContent = title;
    $('contact-subtitle').textContent = subtitle;
    $('contact-type').value = context === 'finance' ? 'financing' : 'general';
    $('contact-source').value = link.dataset.source || context;
    form.hidden = false; clearErrors();
    openDialog($('contact-modal'));
  }));
  form.addEventListener('input', e => {
    e.target.removeAttribute('aria-invalid');
    e.target.closest('.contact-field, .contact-consent')?.querySelector('.contact-error')?.remove();
  });
  form.addEventListener('submit', async e => {
    e.preventDefault();
    clearErrors();
    const name = form.elements.name.value.trim(), phone = form.elements.phone.value.trim(), digits = phone.replace(/\D/g, '');
    if (!name) fieldError('name', 'Podaj imię.');
    if (!/^\+?[\d\s()\-./]+$/.test(phone) || digits.length < 9 || digits.length > 15) fieldError('phone', 'Podaj poprawny numer telefonu (9–15 cyfr).');
    if (!form.elements.consent.checked) fieldError('consent', 'Aby wysłać zapytanie, musisz wyrazić zgodę na przetwarzanie danych osobowych.');
    const firstBad = form.querySelector('[aria-invalid="true"]');
    if (firstBad) {firstBad.focus(); return;}
    submit.disabled = true; $('contact-submit-label').textContent = 'Wysyłanie…';
    try {
      const res = await fetch(car.inquiry, {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': car.csrf, 'Accept': 'application/json'},
        body: JSON.stringify(Object.fromEntries(new FormData(form))),
      });
      const data = await res.json().catch(() => ({}));
      if (res.ok && data.success) {
        showFeedback(data.message || 'Dziękujemy! Odezwiemy się jak najszybciej.', true);
        form.reset(); generated = ''; activeContext = '';
        window.turnstile?.reset();
      } else if (data.errors) {
        Object.entries(data.errors).forEach(([field, messages]) => fieldError(field, messages[0]));
        form.querySelector('[aria-invalid="true"]')?.focus();
        if (!form.querySelector('[aria-invalid="true"]')) showFeedback(Object.values(data.errors)[0][0], false);
      } else {
        showFeedback(data.message || 'Nie udało się wysłać wiadomości. Spróbuj ponownie albo zadzwoń: +48 515 440 623.', false);
      }
    } catch (_) {
      showFeedback('Brak połączenia. Spróbuj ponownie albo zadzwoń: +48 515 440 623.', false);
    } finally {
      submit.disabled = false; $('contact-submit-label').textContent = 'Wyślij wiadomość';
    }
  });

  /* ---------- Udostępnianie ---------- */
  const shareUrl = () => location.href.split('#')[0];
  $('share').addEventListener('click', async () => {
    if (navigator.share && matchMedia('(max-width:760px)').matches) {
      try {await navigator.share({title: car.title + ' — CertiCars', url: shareUrl()}); return;} catch (e) {if (e.name === 'AbortError') return;}
    }
    $('share-url').value = shareUrl(); $('share-feedback').textContent = ''; openDialog($('share-modal'));
  });
  $('share-copy').addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText($('share-url').value);
      $('share-feedback').textContent = 'Link skopiowany.'; toast('Link do ogłoszenia został skopiowany.');
    } catch (_) {
      $('share-url').focus(); $('share-url').select();
      $('share-feedback').textContent = 'Link jest zaznaczony — skopiuj go skrótem ⌘C lub Ctrl+C.';
    }
  });

  /* ---------- Nawigacja sekcji i szybki kontakt po przewinięciu karty ceny ---------- */
  const navLinks = all('.section-nav-links a'), targets = navLinks.map(a => document.querySelector(a.getAttribute('href')));
  let scheduled = false, currentSection = -1;
  function updateSection() {
    scheduled = false;
    const limit = matchMedia('(max-width:760px)').matches ? 95 : 165;
    let index = 0;
    targets.forEach((el, i) => {if (el && el.getBoundingClientRect().top <= limit) index = i;});
    navLinks.forEach((a, i) => {a.classList.toggle('is-active', i === index); if (i === index) a.setAttribute('aria-current', 'location'); else a.removeAttribute('aria-current');});
    if (index !== currentSection) {currentSection = index; revealThumbnail(navLinks[index]);}
  }
  addEventListener('scroll', () => {if (!scheduled) {scheduled = true; requestAnimationFrame(updateSection);}}, {passive: true});
  addEventListener('resize', updateSection);
  new IntersectionObserver(entries => {$('nav-contact').classList.toggle('is-visible', !entries[0].isIntersecting && entries[0].boundingClientRect.top < 0);}, {rootMargin: '-80px 0px 0px'}).observe($('price-card'));
  updateSection();

  /* ---------- Sekcja stanu pojazdu (ślady eksploatacji) ---------- */
  function setDamageSlide(g, idx) {
    all('.cs-dmg-gallery-slide', g).forEach((s, i) => s.classList.toggle('active', i === idx));
    all('.cs-dmg-gallery-thumb', g).forEach((t, i) => t.classList.toggle('active', i === idx));
    const cur = g.querySelector('.cs-dmg-gallery-cur'); if (cur) cur.textContent = idx + 1;
    g.querySelector('.cs-dmg-gallery-thumb.active')?.scrollIntoView({behavior: 'smooth', block: 'nearest', inline: 'center'});
  }
  const slideIndex = g => Math.max(0, all('.cs-dmg-gallery-slide', g).findIndex(s => s.classList.contains('active')));
  function stepDamage(g, dir) {const n = all('.cs-dmg-gallery-slide', g).length; setDamageSlide(g, (slideIndex(g) + dir + n) % n);}
  window.csSelDamage = id => {
    all('.cs-damage-item').forEach(d => d.classList.remove('active'));
    const it = $('csDamage-' + id); it?.classList.add('active');
    all('[data-damage-marker]').forEach(m => m.classList.toggle('active', m.dataset.damageMarker == id));
    const empty = $('csDamageEmptyCat'); if (empty) empty.style.display = 'none';
    const g = it?.querySelector('.cs-dmg-gallery');
    if (g) {setDamageSlide(g, 0); const first = g.querySelector('.cs-dmg-gallery-slide img'); if (first?.loading === 'lazy') first.loading = 'eager';}
  };
  window.csFilterDamageCat = (btn, cat) => {
    all('.cs-damage-tab').forEach(t => {const on = t.dataset.damageCat === cat; t.classList.toggle('active', on); t.setAttribute('aria-selected', String(on));});
    let firstId = null;
    all('[data-damage-marker]').forEach(m => {const match = cat === 'all' || m.dataset.damageCat === cat; m.hidden = !match; if (match && firstId === null) firstId = m.dataset.damageMarker;});
    all('.cs-damage-item').forEach(it => {if (cat !== 'all' && it.dataset.damageCat !== cat) it.classList.remove('active');});
    const empty = $('csDamageEmptyCat');
    if (firstId) window.csSelDamage(firstId); else if (empty) empty.style.display = 'block';
  };
  window.csDmgSlide = (btn, dir) => stepDamage(btn.closest('.cs-dmg-gallery'), dir);
  window.csDmgGoSlide = (thumb, idx) => setDamageSlide(thumb.closest('.cs-dmg-gallery'), idx);
  window.csDmgScrollThumbs = (btn, dir) => btn.closest('.cs-dmg-gallery-thumbs-wrap').querySelector('.cs-dmg-gallery-thumbs').scrollBy({left: dir * 220, behavior: 'smooth'});
  window.csDmgLightbox = imgEl => {
    const g = imgEl?.closest('.cs-dmg-gallery'); if (!g) return;
    const slides = all('.cs-dmg-gallery-slide img', g);
    window.ccOpenPhotos(slides.map(i => ({src: i.src, alt: i.alt})), Math.max(0, slides.indexOf(imgEl)), `${car.short} · ślady eksploatacji`);
  };
  all('.cs-dmg-gallery-stage').forEach(stage => addSwipe(stage, d => stepDamage(stage.closest('.cs-dmg-gallery'), d)));
  addEventListener('load', () => window.lucide?.createIcons());
})();
