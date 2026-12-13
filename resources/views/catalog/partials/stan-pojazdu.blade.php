{{-- Stan pojazdu z panelu (CertiCheck): ślady eksploatacji, stan techniczny i nagranie silnika,
     pomiary lakieru i opony. Projekt klienta tych sekcji nie ma (wzorcowe auto ich nie miało),
     więc zostają w dotychczasowej formie i pokazują się tylko, gdy auto ma te dane. --}}
    {{-- STAN WIZUALNY I ŚLADY EKSPLOATACJI --}}
@if($car->damages->count())
@php
    // Classify each damage into one of two reference categories. Severity drives it:
    // low or empty → 'minor' (filled orange dot · "Drobne ślady eksploatacji")
    // anything else → 'scratch' (outlined orange dot · "Lekkie rysy i otarcia")
    // 'category' is stamped on every damage for the JS chip filter.
    $damagesNumbered = $car->damages->values();
    $catMinor   = collect();
    $catScratch = collect();
    foreach ($damagesNumbered as $idx => $d) {
        $sev = strtolower((string) ($d->severity ?? ''));
        $cat = ($sev === '' || $sev === 'low' || $sev === 'minor' || $sev === 'niski') ? 'minor' : 'scratch';
        $d->__cat = $cat;          // used as data attribute
        $d->__num = $idx + 1;       // 1-based marker / thumb number
        if ($cat === 'minor') $catMinor->push($d); else $catScratch->push($d);
    }
    $countAll     = $damagesNumbered->count();
    $countMinor   = $catMinor->count();
    $countScratch = $catScratch->count();
@endphp
<div class="cs-data-section">
    <div class="cs-data-header open" onclick="this.classList.toggle('open');this.nextElementSibling.classList.toggle('open')">
        <h2><i data-lucide="map-pin" aria-hidden="true" style="color:#0066ff"></i> Stan wizualny i ślady eksploatacji</h2>
        <i data-lucide="chevron-up" class="chev" aria-hidden="true"></i>
    </div>
    <div class="cs-data-body open">
        <p class="cs-damage-subtitle">Delikatnie oznaczone miejsca pokazują elementy, na które warto zwrócić uwagę podczas oględzin pojazdu.</p>

        {{-- Category chips: Wszystkie / Drobne ślady eksploatacji / Lekkie rysy i otarcia --}}
        <div class="cs-damages-tabs" role="tablist">
            <button type="button" class="cs-damage-tab active" data-damage-cat="all" onclick="csFilterDamageCat(this,'all')" role="tab" aria-selected="true">
                <span class="cs-damage-tab-grid" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg></span>
                Wszystkie
                <span class="cs-damage-tab-count">{{ $countAll }}</span>
            </button>
            @if($countMinor > 0)
            <button type="button" class="cs-damage-tab" data-damage-cat="minor" onclick="csFilterDamageCat(this,'minor')" role="tab" aria-selected="false">
                <span class="cs-damage-tab-dot" aria-hidden="true"></span>
                Drobne ślady eksploatacji
                <span class="cs-damage-tab-count">{{ $countMinor }}</span>
            </button>
            @endif
            @if($countScratch > 0)
            <button type="button" class="cs-damage-tab" data-damage-cat="scratch" onclick="csFilterDamageCat(this,'scratch')" role="tab" aria-selected="false">
                <span class="cs-damage-tab-dot outline" aria-hidden="true"></span>
                Lekkie rysy i otarcia
                <span class="cs-damage-tab-count">{{ $countScratch }}</span>
            </button>
            @endif
        </div>

        <div class="cs-damage-grid">
            {{-- Left: car top-view diagram with numbered markers + legend --}}
            <div class="cs-damage-diagram">
                <div class="cs-damage-diagram-canvas">
                    @php
                        $bodyTypeMap = [
                            'sedan' => 'sedan', 'suv' => 'suv', 'coupé' => 'coupe', 'coupe' => 'coupe',
                            'bus' => 'van', 'van' => 'van', 'kombi' => 'kombi', 'hatchback' => 'hatchback',
                            'kabriolet' => 'sedan', 'cabriolet' => 'sedan', 'pickup' => 'suv',
                        ];
                        $btKey = strtolower($car->body_type ?? $car->category ?? 'sedan');
                        $topImg = $bodyTypeMap[$btKey] ?? 'sedan';
                    @endphp
                    <img class="cs-damage-diagram-img" src="/img/body-types-top/{{ $topImg }}.png" alt="" aria-hidden="true" draggable="false">
                    @foreach($damagesNumbered as $d)
                    <button type="button"
                            class="cs-damage-marker{{ $loop->first ? ' active' : '' }}{{ $d->__cat === 'scratch' ? ' outline' : '' }}"
                            data-damage-marker="{{ $d->id }}"
                            data-damage-cat="{{ $d->__cat }}"
                            onclick="csSelDamage({{ $d->id }})"
                            aria-label="{{ $d->area }}"
                            style="left:{{ $d->position_x ?? 50 }}%;top:{{ $d->position_y ?? 50 }}%">
                        <span class="cs-damage-marker-dot">{{ $d->__num }}</span>
                    </button>
                    @endforeach
                </div>
                <div class="cs-damage-diagram-legend">
                    @if($countMinor > 0)
                    <div class="cs-damage-diagram-legend-item"><span class="dot"></span>Drobne ślady eksploatacji</div>
                    @endif
                    @if($countScratch > 0)
                    <div class="cs-damage-diagram-legend-item"><span class="dot outline"></span>Lekkie rysy i otarcia</div>
                    @endif
                </div>
            </div>

            {{-- Right: selected damage photo + thumbnails + bottom CTA --}}
            <div class="cs-damage-detail" id="csDamageDetail">
                @foreach($damagesNumbered as $d)
                @php
                    // R2-aware photo URLs (PR #7). Damage main image first, then per-damage photos.
                    $dmgPhotos = [];
                    if ($d->image_url) {
                        $dmgPhotos[] = $d->image_url;
                    }
                    foreach ($d->photos ?? [] as $dp) {
                        $url = $dp->path ? $dp->url : null;
                        if ($url && !in_array($url, $dmgPhotos)) $dmgPhotos[] = $url;
                    }
                    $catLabel = $d->__cat === 'scratch' ? 'Lekkie rysy i otarcia' : 'Drobne ślady eksploatacji';
                @endphp
                <div class="cs-damage-item{{ $loop->first ? ' active' : '' }}" id="csDamage-{{ $d->id }}" data-damage-cat="{{ $d->__cat }}">
                    @if(count($dmgPhotos))
                    <div class="cs-dmg-gallery" data-dmg-id="{{ $d->id }}">
                        {{-- Main image stage --}}
                        <div class="cs-dmg-gallery-stage">
                            @foreach($dmgPhotos as $pi => $pUrl)
                            <div class="cs-dmg-gallery-slide{{ $pi === 0 ? ' active' : '' }}" data-slide="{{ $pi }}">
                                <img src="{{ $pUrl }}" alt="{{ $d->area }}" {{ $pi === 0 ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"' }} decoding="async" onclick="csDmgLightbox(this)" onerror="this.onerror=null;this.src='/images/placeholder-car.svg'">
                            </div>
                            @endforeach
                            {{-- Bottom-left overlay card: category + area --}}
                            <div class="cs-dmg-overlay">
                                <div class="cs-dmg-overlay-type"><span class="dot{{ $d->__cat === 'scratch' ? ' outline' : '' }}"></span>{{ $catLabel }}</div>
                                <div class="cs-dmg-overlay-area">{{ $d->area }}</div>
                            </div>
                            {{-- Top-right counter + fullscreen --}}
                            <div class="cs-dmg-gallery-meta">
                                <span class="cs-dmg-gallery-counter"><span class="cs-dmg-gallery-cur">1</span>/{{ count($dmgPhotos) }}</span>
                                <button type="button" class="cs-dmg-gallery-fs" onclick="csDmgLightbox(this.closest('.cs-dmg-gallery-stage').querySelector('.cs-dmg-gallery-slide.active img'))" title="Pełny ekran"><i data-lucide="maximize-2" style="width:16px;height:16px"></i></button>
                            </div>
                            @if(count($dmgPhotos) > 1)
                            <button type="button" class="cs-dmg-gallery-arrow left" onclick="csDmgSlide(this,-1)"><i data-lucide="chevron-left" style="width:22px;height:22px"></i></button>
                            <button type="button" class="cs-dmg-gallery-arrow right" onclick="csDmgSlide(this,1)"><i data-lucide="chevron-right" style="width:22px;height:22px"></i></button>
                            @endif
                        </div>

                        {{-- Numbered thumbnails — only when >1 photo --}}
                        @if(count($dmgPhotos) > 1)
                        <div class="cs-dmg-gallery-thumbs-wrap">
                            <button type="button" class="cs-dmg-thumb-arrow left" onclick="csDmgScrollThumbs(this,-1)"><i data-lucide="chevron-left" style="width:14px;height:14px"></i></button>
                            <div class="cs-dmg-gallery-thumbs">
                                @foreach($dmgPhotos as $pi => $pUrl)
                                <div class="cs-dmg-gallery-thumb{{ $pi === 0 ? ' active' : '' }}" data-slide="{{ $pi }}" onclick="csDmgGoSlide(this,{{ $pi }})">
                                    <span class="cs-dmg-thumb-num">{{ $pi + 1 }}</span>
                                    <img src="{{ $pUrl }}" alt="" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='/images/placeholder-car.svg'">
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="cs-dmg-thumb-arrow right" onclick="csDmgScrollThumbs(this,1)"><i data-lucide="chevron-right" style="width:14px;height:14px"></i></button>
                        </div>
                        @endif

                        {{-- Bottom CTA: "Zobacz wszystkie zdjęcia stanu pojazdu" — opens lightbox at this damage's first photo --}}
                        <button type="button" class="cs-dmg-all-cta" onclick="csDmgLightbox(this.closest('.cs-dmg-gallery').querySelector('.cs-dmg-gallery-slide.active img'))">
                            <span class="lead"><svg viewBox="0 0 24 24"><path d="M3 7h18M3 12h18M3 17h18"/></svg></span>
                            Zobacz wszystkie zdjęcia stanu pojazdu
                            <svg viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </button>
                    </div>
                    @else
                    <div style="padding:40px;text-align:center;color:var(--text-3);background:#fff;border:1px dashed #e5e7eb;border-radius:14px">
                        <i data-lucide="image-off" style="width:32px;height:32px;margin-bottom:8px"></i>
                        <div style="font-size:13px">Brak zdjęć dla tego elementu</div>
                    </div>
                    @endif

                    @if($d->description || ($d->tags && count($d->tags)))
                    <div class="cs-damage-item-meta">
                        @if($d->tags && count($d->tags))
                        <div class="cs-damage-tags">@foreach($d->tags as $t)<span>{{ $t }}</span>@endforeach</div>
                        @endif
                        @if($d->description)<p>{{ $d->description }}</p>@endif
                    </div>
                    @endif
                </div>
                @endforeach

                {{-- Empty state when no damages match the active category chip --}}
                <div class="cs-damage-empty-cat" id="csDamageEmptyCat" style="display:none">
                    Brak zdjęć dla wybranej kategorii.
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- STAN TECHNICZNY PODCZAS OGLĘDZIN + NAGRANIE PRACY SILNIKA — two-column row --}}
@php
    // Build the reference 8-item ordered list. Map admin-stored statuses onto
    // the three visual buckets (ok / warn / fail) so the same card structure
    // can carry real per-car data later without re-tagging icons.
    $techRows = [
        ['key' => 'engine',        'label' => 'Silnik',             'icon' => 'engine'],
        ['key' => 'transmission',  'label' => 'Skrzynia biegów',    'icon' => 'gear'],
        ['key' => 'suspension',    'label' => 'Zawieszenie',        'icon' => 'suspension'],
        ['key' => 'brakes',        'label' => 'Hamulce',            'icon' => 'brakes'],
        ['key' => 'steering',      'label' => 'Układ kierowniczy',  'icon' => 'steering'],
        ['key' => 'ac',            'label' => 'Klimatyzacja',       'icon' => 'ac'],
        ['key' => 'electronics',   'label' => 'Elektronika',        'icon' => 'electronics'],
        ['key' => 'lights',        'label' => 'Oświetlenie',        'icon' => 'lights'],
    ];
    // Legacy admin keys (air_conditioning, braking) map to the canonical bucket
    // so old saves still surface against the right item without admin re-save.
    $techLegacyAliases = ['ac' => 'air_conditioning', 'brakes' => 'braking'];
    $techStatusFor = function (string $key) use ($car, $techLegacyAliases): array {
        $raw = $car->technical_conditions[$key] ?? null;
        if ($raw === null && isset($techLegacyAliases[$key])) {
            $raw = $car->technical_conditions[$techLegacyAliases[$key]] ?? null;
        }
        // Single source of truth — same helper the admin form pre-resolves with.
        $resolved = \App\Helpers\CarLabels::techStatus($raw);
        $clsMap = ['ok' => 'ok', 'attention' => 'warn', 'bad' => 'fail'];
        return [
            'cls'   => $clsMap[$resolved['status']],
            'label' => $resolved['label'],
            'note'  => $resolved['note'],
        ];
    };

    // Hide the tech row when admin hasn't filled any per-item status entries.
    $hasAnyTechStatus = !empty(array_filter((array) ($car->technical_conditions ?? []), function ($v) {
        if (is_array($v)) {
            $s = $v['status'] ?? null;
            $n = trim((string) ($v['note'] ?? ''));
            return ($s && $s !== 'ok') || $n !== '';
        }
        return is_string($v) && trim($v) !== '';
    }));
    $showTechEngineRow = $hasAnyTechStatus;
@endphp
@if($showTechEngineRow)
<div class="cs-tech-engine-row">
    {{-- LEFT — Stan techniczny podczas oględzin --}}
    <div class="cs-tech-engine-card">
        <div class="cs-tech-engine-card-head">
            <div class="cs-tech-engine-card-ico">
                <x-icon name="stethoscope" size="22"/>
            </div>
            <div class="cs-tech-engine-card-titlewrap">
                <h3 class="cs-tech-engine-card-title">Stan techniczny podczas oględzin</h3>
                <p class="cs-tech-engine-card-sub">Sprawdziliśmy kluczowe elementy techniczne pojazdu podczas oględzin i jazdy próbnej.</p>
                <p class="cs-tech-engine-card-sub">Poniżej znajdziesz ich stan.</p>
            </div>
        </div>
        <div class="cs-tech-list-panel">
            @foreach($techRows as $row)
            @php $status = $techStatusFor($row['key']); @endphp
            @php
                // Map our internal part keys → Lucide icon names. Keeps one
                // consistent visual family for all 8 tech-status rows.
                $techIconMap = [
                    'engine'      => 'ph-fill:engine',
                    'gear'        => 'tabler:manual-gearbox',
                    'suspension'  => 'activity',
                    'brakes'      => 'disc-3',
                    'steering'    => 'tabler:steering-wheel',
                    'ac'          => 'snowflake',
                    'electronics' => 'cpu',
                    'lights'      => 'lightbulb',
                ];
                $statusIconMap = ['ok' => 'check', 'warn' => 'alert-triangle', 'fail' => 'x'];
            @endphp
            <div class="cs-tech-list-row">
                <span class="cs-tech-list-ico" aria-hidden="true">
                    <x-icon :name="$techIconMap[$row['icon']] ?? 'circle'" size="20"/>
                </span>
                <span class="cs-tech-list-name">{{ $row['label'] }}</span>
                <span class="cs-tech-list-status {{ $status['cls'] === 'ok' ? '' : $status['cls'] }}">
                    <span class="check">
                        <x-icon :name="$statusIconMap[$status['cls']] ?? 'check'" size="11"/>
                    </span>
                    {{ $status['label'] }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif



{{-- POMIARY LAKIERU + KOŁA I OPONY — two-card row directly below the 360 section.
     Both cards use the same .cs-pt-card system (matches PR #25 tech+engine row).
     Each card stays graceful with a "Brak danych" empty state. --}}
@php
    $paintMeasurements = collect($car->paint_measurements ?? [])->filter(function ($v) {
        $val = is_array($v) ? ($v['value'] ?? $v[0] ?? null) : $v;
        return (int) preg_replace('/[^0-9]/', '', (string) $val) > 0;
    });
    $hasPaintData = $paintMeasurements->isNotEmpty();
    $hasTireData  = $car->tireSets && $car->tireSets->count() > 0;
@endphp
@if($car->has_certicheck && ($hasPaintData || $hasTireData))
<div class="cs-pt-row">

    {{-- LEFT — Pomiary grubości lakieru --}}
    <div class="cs-pt-card" id="pomiary-lakieru">
        <div class="cs-pt-card-head">
            <div class="cs-pt-card-ico" aria-hidden="true">
                <x-icon name="scan-line" size="22"/>
            </div>
            <div>
                <h3 class="cs-pt-card-title">Pomiary grubości lakieru</h3>
                <p class="cs-pt-card-sub">Pomiary wykonane profesjonalnym czujnikiem podczas oględzin.</p>
            </div>
        </div>
        @if($hasPaintData)
            @php
                $paintPanelNames = [
                    0 => 'Dach', 1 => 'Maska', 2 => 'Błotnik P-L', 3 => 'Błotnik P-P',
                    4 => 'Drzwi P-L', 5 => 'Drzwi P-P', 6 => 'Błotnik T-L', 7 => 'Błotnik T-P',
                    8 => 'Drzwi T-L', 9 => 'Drzwi T-P', 10 => 'Klapa bagażnika',
                    11 => 'Zderzak P', 12 => 'Zderzak T', 13 => 'Próg lewy', 14 => 'Próg prawy',
                ];
            @endphp
            <div class="cs-pt-paint-grid">
                @foreach($paintMeasurements as $panel => $value)
                @php
                    $val = is_array($value) ? ($value['value'] ?? $value[0] ?? '') : $value;
                    $numVal = (int) preg_replace('/[^0-9]/', '', (string) $val);
                    $panelLabel = is_array($value) && isset($value['area'])
                        ? $value['area']
                        : (is_numeric($panel) ? ($paintPanelNames[$panel] ?? 'Panel '.($panel + 1)) : $panel);
                    // Reference thresholds:
                    //   90–150  µm → green  (fabryczna powłoka)
                    //   150–300 µm → orange (ponownie lakierowany)
                    //   >300    µm → red    (szpachla / naprawa)
                    // Values below 90 µm are not in the reference colour map; treat
                    // them as factory-range (green) since they represent an unusually
                    // thin original coat rather than damage.
                    $cls = $numVal > 300 ? 'bad' : ($numVal > 150 ? 'warn' : 'ok');
                @endphp
                <div class="cs-pt-paint-cell {{ $cls }}">
                    <span class="cs-pt-paint-cell-label">{{ $panelLabel }}</span>
                    <span class="cs-pt-paint-cell-value">
                        <span class="dot" aria-hidden="true"></span>
                        <span class="num">{{ $numVal }}<span class="unit">µm</span></span>
                    </span>
                </div>
                @endforeach
            </div>
            <div class="cs-pt-paint-legend">
                <span class="cs-pt-paint-legend-item"><span class="sw" style="background:#16a34a"></span>Lakier fabryczny (90–150 µm)</span>
                <span class="cs-pt-paint-legend-item"><span class="sw" style="background:#f59e0b"></span>Ponownie lakierowany (150–300 µm)</span>
                <span class="cs-pt-paint-legend-item"><span class="sw" style="background:#dc2626"></span>Naprawa / szpachla (powyżej 300 µm)</span>
            </div>
            @if($car->has_certicheck)
            <a href="{{ route('catalog.certicheck', $car->slug) }}" class="cs-pt-paint-cta">
                Zobacz szczegółowy raport
                <x-icon name="arrow-right" size="14"/>
            </a>
            @endif
        @else
            <div class="cs-pt-empty">Brak danych o pomiarach lakieru.</div>
        @endif
    </div>

    {{-- RIGHT — Koła i opony --}}
    <div class="cs-pt-card">
        <div class="cs-pt-card-head">
            <div class="cs-pt-card-ico" aria-hidden="true">
                <x-icon name="tabler:wheel" size="22"/>
            </div>
            <div>
                <h3 class="cs-pt-card-title">Koła i opony</h3>
                <p class="cs-pt-card-sub">Informacje o stanie opon i felg.</p>
            </div>
        </div>
        @if($hasTireData)
            @php
                // Mounted set first, fall back to the first set otherwise.
                $primarySet = $car->tireSets->firstWhere('is_mounted', true) ?? $car->tireSets->first();
                $tiresByPos = $primarySet->tires->keyBy('position');
                $positions  = [
                    'front_left'  => 'Przód lewy',
                    'front_right' => 'Przód prawy',
                    'rear_left'   => 'Tył lewy',
                    'rear_right'  => 'Tył prawy',
                ];
                // Per-tire status from condition[] → ok / warn / bad enum.
                $resolveWheelStatus = function ($t) {
                    if (!$t) return 'empty';
                    $cond = is_array($t->condition) ? $t->condition : [];
                    if (count($cond) === 0) return 'ok';
                    $joined = mb_strtolower(implode(' ', $cond));
                    if (str_contains($joined, 'zużyt') || str_contains($joined, 'uszkodz') || str_contains($joined, 'wymian') || str_contains($joined, 'pęknięt')) return 'bad';
                    return 'warn';
                };
                $anyIssue = false;
                foreach ($tiresByPos as $t) {
                    $s = $resolveWheelStatus($t);
                    if ($s === 'warn' || $s === 'bad') { $anyIssue = true; break; }
                }
            @endphp
            <div class="cs-pt-tire-set">
                <div class="cs-pt-tire-set-head">
                    <span>{{ $primarySet->set_number ?? 1 }}. Komplet</span>
                    @if($primarySet->is_mounted)<span class="mount">(zamontowane)</span>@endif
                    <span class="info" aria-hidden="true" title="Dane pomiarowe z inspekcji pojazdu">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    </span>
                </div>

                {{-- Four stacked rows — one per wheel position. No tire/wheel image. --}}
                @foreach($positions as $key => $label)
                @php
                    $t = $tiresByPos->get($key);
                    $statusKey = $resolveWheelStatus($t);
                    // tread_depth is stored as a single numeric value; render with the
                    // Polish decimal separator (6,0 mm) when there's a fractional part.
                    $treadDisplay = null;
                    if ($t && $t->tread_depth !== null) {
                        $td = (float) $t->tread_depth;
                        $treadDisplay = (floor($td) == $td)
                            ? number_format($td, 1, ',', ' ') . ' mm'
                            : number_format($td, 1, ',', ' ') . ' mm';
                    }
                @endphp
                <div class="cs-pt-tire-row">
                    <div class="cs-pt-tire-row-info">
                        <div class="cs-pt-tire-row-pos">{{ $label }}</div>
                        @if($t)
                            @if($primarySet->tire_type)
                                <div class="cs-pt-tire-row-spec">{{ $primarySet->tire_type }}</div>
                            @endif
                            @if($t->condition && is_array($t->condition) && count($t->condition))
                                <div class="cs-pt-tire-row-model">{{ implode(', ', $t->condition) }}</div>
                            @endif
                        @else
                            <div class="cs-pt-tire-row-empty">Brak danych</div>
                        @endif
                    </div>
                    @if($treadDisplay !== null)
                        <span class="cs-pt-tire-tread-pill {{ $statusKey === 'ok' || $statusKey === 'empty' ? '' : $statusKey }}">{{ $treadDisplay }}</span>
                    @else
                        <span class="cs-pt-tire-tread-pill empty">— mm</span>
                    @endif
                </div>
                @endforeach

                {{-- Bottom summary: rim/felga left, overall status right --}}
                <div class="cs-pt-tire-summary">
                    <span class="cs-pt-tire-summary-left">
                        <span class="ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/></svg>
                        </span>
                        {{ $primarySet->rimLabel() ?? 'Brak informacji o felgach' }}
                    </span>
                    <span class="cs-pt-tire-summary-right {{ $anyIssue ? 'warn' : '' }}">
                        <span class="ico" aria-hidden="true">
                            @if($anyIssue)
                                <svg viewBox="0 0 24 24"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                            @else
                                <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                            @endif
                        </span>
                        {{ $anyIssue ? 'Wymaga uwagi' : 'Stan bardzo dobry' }}
                    </span>
                </div>

                @if($primarySet->notes)
                <div style="margin-top:8px;padding:9px 12px;background:#fef3c7;border:1px solid #fde68a;color:#92400e;border-radius:8px;font-size:12px;line-height:1.5">{{ $primarySet->notes }}</div>
                @endif
            </div>
        @else
            <div class="cs-pt-empty">Brak danych o stanie opon.</div>
        @endif
    </div>

</div>
@endif
