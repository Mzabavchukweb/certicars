{{--
|--------------------------------------------------------------------------
| Wizard Form — Steps 1-11 (included from create.blade.php / edit.blade.php)
|--------------------------------------------------------------------------
| $car      — Car model instance (null on create)
| $brands   — Collection of Brand models
|--------------------------------------------------------------------------
--}}

@php
    $existingDamages   = $car?->damages ?? collect();
    $existingTireSets  = $car?->tireSets ?? collect();
    // Jedno źródło prawdy dla panelu, ogłoszenia i broszury PDF.
    $eqCategories = collect(\App\Helpers\EquipmentCatalog::CATEGORIES)->map(fn($c) => $c['label'])->all();
    // 8 canonical technical inspection items — same keys consumed by the public
    // show.blade.php and PDF brochure. Order matches the inspection report layout.
    $techCategories = [
        'engine'       => 'Silnik',
        'transmission' => 'Skrzynia biegów',
        'suspension'   => 'Zawieszenie',
        'brakes'       => 'Hamulce',
        'steering'     => 'Układ kierowniczy',
        'ac'           => 'Klimatyzacja',
        'electronics'  => 'Elektronika',
        'lights'       => 'Oświetlenie',
    ];
    // Legacy key aliases so old saves (air_conditioning, braking, body) preload
    // into the corresponding new canonical bucket when re-editing.
    $techAliases = [
        'air_conditioning' => 'ac',
        'braking'          => 'brakes',
    ];
    $equipment          = old('equipment', $car?->equipment ?? []);
    $rawTechConditions  = old('technical_conditions', $car?->technical_conditions ?? []);
    $technicalConditions = is_array($rawTechConditions) ? $rawTechConditions : [];
    foreach ($techAliases as $oldKey => $newKey) {
        if (isset($technicalConditions[$oldKey]) && !isset($technicalConditions[$newKey])) {
            $technicalConditions[$newKey] = $technicalConditions[$oldKey];
        }
    }
    $paintMeasurements  = old('paint_measurements', $car?->paint_measurements ?? []);
    $eqToText = fn($items) => is_array($items) ? implode("\n", $items) : ($items ?? '');
    // P1 bugfix: historical data has nested array shapes (e.g. {"engine":{"status":"OK"}})
    // — the public view tolerates them but the wizard echoed them directly into
    // <textarea> via {{ }}, crashing with htmlspecialchars(array given).
    // Reduce any shape to a single scalar string for safe echoing.
    $techToString = function ($v) {
        if (is_array($v)) {
            foreach (['status', 'notes', 'value', 'text', 'description', 0] as $k) {
                if (array_key_exists($k, $v) && is_scalar($v[$k])) return (string) $v[$k];
            }
            // Last-resort fallback: flatten scalar leaves into a single line.
            $flat = array_filter($v, 'is_scalar');
            return $flat ? implode(' · ', array_map('strval', $flat)) : '';
        }
        return $v === null ? '' : (string) $v;
    };
    // Paint measurements have two historical shapes: {area, value} OR a plain scalar µm.
    $pmValue = function ($v) {
        if (is_array($v)) return is_scalar($v['value'] ?? null) ? (string) $v['value'] : '';
        return $v === null ? '' : (string) $v;
    };
    $pmArea = function ($v, $fallback) {
        if (is_array($v) && isset($v['area']) && is_scalar($v['area'])) return (string) $v['area'];
        return $fallback;
    };
@endphp

{{-- ============================================================
     CSS — Wizard layout, steps, toggles, preview card
     ============================================================ --}}
<style>
/* ── Wizard layout ── */
.wz-layout {
    max-width: 900px;
}
@media (max-width: 1100px) {
    .wz-layout { max-width: 100%; }
}

/* ── Step panels ── */
.wz-step { display: none; animation: wzFadeIn .2s ease; }
.wz-step.active { display: block; }
@keyframes wzFadeIn {
    from { opacity: 0; transform: translateY(6px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ── Section card ── */
.wz-section {
    background: #fff;
    border: 1px solid var(--border-l, #e5e7eb);
    border-radius: 14px;
    padding: 24px;
    margin-bottom: 18px;
}
.wz-section-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}
.wz-section-badge {
    width: 32px; height: 32px;
    border-radius: 50%;
    background: var(--blue, #0066ff);
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-weight: 800; font-size: 14px;
    flex-shrink: 0;
}
.wz-section-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--text, #111);
    margin: 0;
}
.wz-section-subtitle {
    font-size: 12px;
    color: var(--text-3, #888);
    margin: 2px 0 0;
}

/* ── 2-column field grid ── */
.wz-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}
.wz-grid-3 {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 14px;
}
.wz-grid-4 {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr 1fr;
    gap: 14px;
}
/* Step-1 4-column grid keeps a slightly wider gap so each column reads as
   its own labelled group, matching the reference. */
.wz-cols-4 { column-gap: 22px; }
.wz-col { display: flex; flex-direction: column; gap: 12px; min-width: 0 }
.wz-col .wz-field { margin-bottom: 0 }
.wz-col-label {
    font-size: 12px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: var(--text-3, #6b7280);
    padding-bottom: 8px;
    margin-bottom: 4px;
    border-bottom: 1px solid var(--border-l, #eeeef0);
}
@media (max-width: 1100px) {
    .wz-cols-4 { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 700px) {
    .wz-grid-2, .wz-grid-3, .wz-grid-4 { grid-template-columns: 1fr; }
}

/* ── Field styles ── */
.wz-field { margin-bottom: 0; }
.wz-field label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: var(--text-2, #444);
    margin-bottom: 5px;
    text-transform: uppercase;
    letter-spacing: .3px;
}
.wz-field input,
.wz-field select,
.wz-field textarea {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid var(--border, #d1d5db);
    border-radius: 10px;
    font-size: 13.5px;
    background: #fff;
    color: var(--text, #111);
    transition: border-color .15s, box-shadow .15s;
}
.wz-field input:focus,
.wz-field select:focus,
.wz-field textarea:focus {
    outline: none;
    border-color: var(--blue, #0066ff);
    box-shadow: 0 0 0 3px rgba(0,102,255,.1);
}
.wz-field input:read-only {
    background: var(--bg, #f7f7f8);
    color: var(--text-3, #888);
}
.wz-field .field-hint {
    font-size: 11.5px;
    color: var(--text-3, #888);
    margin-top: 4px;
}
.wz-field-full { grid-column: 1 / -1; }

/* ── Title preview bar ── */
.wz-title-preview {
    background: linear-gradient(135deg, #f8faff 0%, #eef2ff 100%);
    border: 1.5px solid #e0e7ff;
    border-radius: 12px;
    padding: 14px 18px;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 12px;
}
.wz-title-preview .tp-icon {
    width: 36px; height: 36px;
    background: #4f46e5;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.wz-title-preview .tp-icon i { color: #fff; width: 18px; height: 18px; }
.wz-title-preview .tp-text {
    font-size: 15px;
    font-weight: 700;
    color: #1e1b4b;
    line-height: 1.3;
}
.wz-title-preview .tp-sub {
    font-size: 11.5px;
    color: #6366f1;
    margin-top: 2px;
}

/* ── Toggle switch ── */
.wz-toggle {
    position: relative;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 16px;
    background: #fff;
    border: 1px solid var(--border-l, #e5e7eb);
    border-radius: 12px;
    cursor: pointer;
    transition: border-color .15s, background .15s;
    user-select: none;
}
.wz-toggle:hover { border-color: var(--blue, #0066ff); background: #fafbff; }
.wz-toggle.active { border-color: var(--blue, #0066ff); background: rgba(0,102,255,.04); }
.wz-toggle input[type="checkbox"] { display: none; }
.wz-toggle-track {
    width: 42px; height: 24px;
    background: #d1d5db;
    border-radius: 12px;
    position: relative;
    flex-shrink: 0;
    transition: background .2s;
}
.wz-toggle.active .wz-toggle-track { background: var(--blue, #0066ff); }
.wz-toggle-thumb {
    position: absolute;
    top: 3px; left: 3px;
    width: 18px; height: 18px;
    background: #fff;
    border-radius: 50%;
    box-shadow: 0 1px 3px rgba(0,0,0,.15);
    transition: transform .2s;
}
.wz-toggle.active .wz-toggle-thumb { transform: translateX(18px); }

/* ── Standard ogłoszenia picker ─────────────────────────────────────────
   Two-card radio selector at the top of Step 1 that gates the visibility
   of CertiCheck-only sub-sections later in the wizard. */
.wz-std-picker { background: #fff; border: 1px solid var(--border-l, #eeeef0); border-radius: 14px; padding: 18px 20px; margin-bottom: 18px; }
.wz-std-picker-head { margin-bottom: 14px; }
.wz-std-picker-title { font-size: 14px; font-weight: 800; color: var(--text, #0a0a0a); letter-spacing: -.2px; margin-bottom: 4px; }
.wz-std-picker-sub { font-size: 12.5px; color: var(--text-3, #6b7280); line-height: 1.5; }
.wz-std-picker-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.wz-std-card { position: relative; display: flex; flex-direction: column; gap: 10px; padding: 14px 16px 16px; border: 1.5px solid #e5e7eb; border-radius: 12px; cursor: pointer; transition: border-color .15s, background .15s; background: #fff; }
.wz-std-card:hover { border-color: #cbd5e1; background: #fafbff; }
.wz-std-card.active { border-color: var(--blue, #0066ff); background: rgba(0,102,255,.04); }
.wz-std-card input[type="radio"] { display: none; }
.wz-std-card-tick { position: absolute; top: 12px; right: 12px; width: 22px; height: 22px; border-radius: 50%; border: 1.5px solid #d1d5db; display: flex; align-items: center; justify-content: center; background: #fff; transition: all .15s; }
.wz-std-card-tick i { width: 12px; height: 12px; stroke: #fff; opacity: 0; transition: opacity .15s; }
.wz-std-card.active .wz-std-card-tick { background: var(--blue, #0066ff); border-color: var(--blue, #0066ff); }
.wz-std-card.active .wz-std-card-tick i { opacity: 1; }
.wz-std-card-head { display: flex; gap: 10px; align-items: flex-start; padding-right: 32px; }
.wz-std-card-ico { width: 18px; height: 18px; color: var(--blue, #0066ff); flex-shrink: 0; margin-top: 2px; }
.wz-std-card-name { font-size: 14px; font-weight: 700; color: var(--text, #0a0a0a); letter-spacing: -.2px; }
.wz-std-card-tag { font-size: 11.5px; font-weight: 600; color: var(--text-3, #6b7280); letter-spacing: .1px; }
.wz-std-card-list { list-style: none; padding: 0; margin: 0; }
.wz-std-card-list li { font-size: 12.5px; color: var(--text-2, #4b5563); padding: 3px 0 3px 16px; position: relative; line-height: 1.5; }
.wz-std-card-list li::before { content: ''; position: absolute; left: 0; top: 8px; width: 6px; height: 6px; border-radius: 50%; background: var(--blue, #0066ff); }
@media (max-width: 700px) { .wz-std-picker-grid { grid-template-columns: 1fr; } }

/* When the document is in "no-certicheck" mode (the "Zwykłe" standard
   is picked), any element flagged data-certicheck-only="1" is collapsed.
   The class is applied to <html> so the sidebar stepper (which lives
   outside the form) is also gated. */
html.wz-no-certicheck [data-certicheck-only="1"] { display: none !important; }

/* ── Icon-led row pattern (steps 3, 4, 5) ──────────────────────────────
   Each row is a 3-column grid: [icon-circle] [label + info-(i)] [input].
   Hairlines separate rows inside one card. Matches the reference design. */
.wz-icon-rows { background: #fff; border: 1px solid var(--border-l, #eeeef0); border-radius: 14px; padding: 8px 22px; }
.wz-icon-row { display: grid; grid-template-columns: 36px 1fr 1fr; align-items: center; gap: 18px; padding: 16px 0; border-top: 1px solid #f3f4f6; }
.wz-icon-row:first-child { border-top: none; }
.wz-icon-row-ico { width: 36px; height: 36px; border-radius: 50%; background: #eff6ff; color: var(--blue, #0066ff); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.wz-icon-row-ico i, .wz-icon-row-ico svg { width: 18px; height: 18px; stroke: currentColor; fill: none; stroke-width: 2; }
.wz-icon-row-ico svg.cs-icon-solid { fill: currentColor; stroke: none; }
.wz-icon-row-static { font-size: 14px; font-weight: 600; color: var(--text-2, #4b5563); padding: 9px 0; }
.wz-icon-row-label { display: flex; align-items: center; gap: 6px; font-size: 14px; font-weight: 600; color: var(--text, #0a0a0a); min-width: 0; }
.wz-icon-row-label-info { width: 16px; height: 16px; color: var(--text-4, #9ca3af); cursor: help; flex-shrink: 0; }
.wz-icon-row-label-info svg, .wz-icon-row-label-info i { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2; }
.wz-icon-row > select,
.wz-icon-row > input,
.wz-icon-row > .wz-icon-row-input { min-width: 0; width: 100%; padding: 11px 14px; border: 1px solid #e5e7eb; border-radius: 10px; background: #fff; font-size: 14px; color: var(--text, #0a0a0a); transition: border-color .15s, box-shadow .15s; }
.wz-icon-row > select:focus,
.wz-icon-row > input:focus { outline: none; border-color: var(--blue, #0066ff); box-shadow: 0 0 0 3px rgba(0,102,255,.08); }
.wz-icon-row-input { display: flex; align-items: stretch; padding: 0 !important; overflow: hidden; }
.wz-icon-row-input input { border: none; flex: 1; padding: 11px 14px; outline: none; min-width: 0; }
.wz-icon-row-input .wz-icon-row-input-suffix { display: flex; align-items: center; padding: 0 14px; background: #f9fafb; color: var(--text-3, #6b7280); font-size: 13px; font-weight: 600; border-left: 1px solid #e5e7eb; }
@media (max-width: 700px) {
    .wz-icon-row { grid-template-columns: 36px 1fr; row-gap: 8px; }
    .wz-icon-row > select,
    .wz-icon-row > input,
    .wz-icon-row > .wz-icon-row-input { grid-column: 1 / -1; }
}

/* ── Stan wizualny — 3-chip selector + 2-col diagram/list layout ───── */
.wz-dmg-chip-row { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px; }
.wz-dmg-chip { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border: 1.5px solid #e5e7eb; background: #fff; border-radius: 999px; font-size: 13px; font-weight: 600; color: var(--text-2, #4b5563); cursor: pointer; transition: border-color .15s, background .15s; }
.wz-dmg-chip:hover { border-color: #cbd5e1; }
.wz-dmg-chip.active { border-color: var(--blue, #0066ff); background: rgba(0,102,255,.05); color: var(--text, #0a0a0a); }
.wz-dmg-chip-glyph { width: 18px; height: 18px; display: inline-flex; align-items: center; justify-content: center; }
.wz-dmg-chip-glyph.dot { border-radius: 50%; }
.wz-dmg-chip-glyph svg { display: block; }

.wz-dmg-grid { display: grid; grid-template-columns: 1.1fr .9fr; gap: 18px; align-items: stretch; }
.wz-car-diagram { position: relative; background: #fff; border: 1px solid var(--border-l, #eeeef0); border-radius: 14px; padding: 20px; cursor: crosshair; user-select: none; min-height: 360px; display: flex; align-items: center; justify-content: center; }
#wzSvgStage { width: 100%; max-width: 460px; position: relative; }
.wz-svg-view { width: 100%; }
.wz-svg-view img { width: 100%; height: auto; display: block; pointer-events: none; }
#wzDiagramMarkers { position: absolute; inset: 20px; pointer-events: none; }
.wz-car-diagram-hint { position: absolute; left: 20px; bottom: 20px; display: flex; align-items: center; gap: 8px; font-size: 12px; color: var(--text-3, #6b7280); pointer-events: none; line-height: 1.4; }
.wz-car-diagram-hint i { flex-shrink: 0; color: var(--text-3, #6b7280); }

.wz-dmg-side { background: #fff; border: 1px solid var(--border-l, #eeeef0); border-radius: 14px; padding: 18px 18px 14px; display: flex; flex-direction: column; min-height: 360px; }
.wz-dmg-side-head { display: flex; align-items: baseline; gap: 8px; margin-bottom: 14px; }
.wz-dmg-side-title { font-size: 14px; font-weight: 700; color: var(--text, #0a0a0a); }
.wz-dmg-side-count { font-size: 13px; font-weight: 600; color: var(--text-3, #6b7280); }
.wz-dmg-side-count::before { content: '('; }
.wz-dmg-side-count::after { content: ')'; }
.wz-dmg-list { display: flex; flex-direction: column; gap: 10px; }
.wz-dmg-empty { font-size: 12.5px; color: var(--text-3, #6b7280); margin: auto 0; text-align: center; padding: 14px 0; line-height: 1.5; }
.wz-dmg-list:not(:empty) + .wz-dmg-empty { display: none; }

.wz-dmg-item { position: relative; background: #fff; border: 1px solid var(--border-l, #eeeef0); border-radius: 10px; padding: 12px 14px; border-left-width: 4px; }
.wz-dmg-item[data-dtype="damage"] { border-left-color: #facc15; }
.wz-dmg-item[data-dtype="accident"] { border-left-color: #f97316; }
.wz-dmg-item[data-dtype="repaired"] { border-left-color: #94a3b8; }
.wz-dmg-item-head { display: flex; align-items: center; gap: 10px; }
.wz-dmg-item-glyph { width: 22px; height: 22px; flex-shrink: 0; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; }
.wz-dmg-item-glyph.type-damage { background: #facc15; }
.wz-dmg-item-glyph.type-accident::before { content: ''; width: 14px; height: 14px; display: block; background: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23f97316'><path d='M12 2L2 22h20L12 2z'/></svg>") center/contain no-repeat; }
.wz-dmg-item-glyph.type-repaired::before { content: ''; width: 14px; height: 14px; display: block; background: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'><path d='M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.77 3.77z'/></svg>") center/contain no-repeat; }
.wz-dmg-item-label { flex: 1; font-size: 13.5px; font-weight: 600; color: var(--text, #0a0a0a); line-height: 1.3; }
.wz-dmg-item-x { background: none; border: none; color: #b91c1c; cursor: pointer; padding: 4px; opacity: .5; transition: opacity .15s; flex-shrink: 0; }
.wz-dmg-item-x:hover { opacity: 1; }
.wz-dmg-item-x i, .wz-dmg-item-x svg { width: 16px; height: 16px; }
.wz-dmg-item-photo { display: flex; align-items: center; gap: 8px; margin-top: 10px; }
.wz-dmg-item-thumb { position: relative; width: 56px; height: 56px; border-radius: 8px; overflow: hidden; border: 1px solid var(--border-l, #eeeef0); }
.wz-dmg-item-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
.wz-dmg-item-thumb-x { position: absolute; top: 2px; right: 2px; width: 18px; height: 18px; background: #ef4444; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 10px; line-height: 1; border: 2px solid #fff; }
.wz-dmg-photo-btn { width: 56px; height: 56px; border-radius: 8px; border: 1.5px dashed #d1d5db; background: #f9fafb; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: border-color .15s, color .15s; color: var(--text-3, #6b7280); flex-shrink: 0; }
.wz-dmg-photo-btn:hover { border-color: var(--blue, #0066ff); color: var(--blue, #0066ff); }
.wz-dmg-photo-btn i, .wz-dmg-photo-btn svg { width: 20px; height: 20px; }

@media (max-width: 900px) {
    .wz-dmg-grid { grid-template-columns: 1fr; }
}

/* Info banner shown below each card. Same blue tint everywhere. */
.wz-info-banner { display: flex; gap: 12px; align-items: flex-start; background: #eff6ff; border: 1px solid #dbeafe; border-radius: 12px; padding: 13px 16px; margin-top: 14px; }
.wz-info-banner-ico { width: 22px; height: 22px; color: var(--blue, #0066ff); flex-shrink: 0; margin-top: 1px; }
.wz-info-banner-ico i, .wz-info-banner-ico svg { width: 22px; height: 22px; stroke: currentColor; fill: none; stroke-width: 2; }
.wz-info-banner p { margin: 0; font-size: 13px; color: var(--text-2, #4b5563); line-height: 1.5; }
.wz-info-banner p b { font-weight: 700; color: var(--text, #0a0a0a); }
.wz-toggle-label {
    font-size: 13px;
    font-weight: 600;
    color: var(--text, #111);
    display: flex;
    align-items: center;
    gap: 6px;
}
.wz-toggle-desc {
    font-size: 11.5px;
    color: var(--text-3, #888);
    margin-top: 2px;
    line-height: 1.4;
}

/* ── Placeholder step ── */
.wz-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 260px;
    background: #fff;
    border: 1px solid var(--border-l, #e5e7eb);
    border-radius: 14px;
    color: var(--text-3, #888);
    font-size: 15px;
    font-weight: 600;
}
.wz-placeholder i { width: 28px; height: 28px; margin-bottom: 8px; color: var(--text-4, #bbb); }

/* ── Sidebar preview card ── */
.wz-sidebar {
    position: sticky;
    top: 80px;
}
.wz-preview-card {
    background: #fff;
    border: 1px solid var(--border-l, #e5e7eb);
    border-radius: 14px;
    overflow: hidden;
}
.wz-preview-img {
    width: 100%;
    aspect-ratio: 16/10;
    object-fit: cover;
    display: block;
    background: linear-gradient(135deg, #e5e5e7, #c7c7cc);
}
.wz-preview-body { padding: 16px 18px; }
.wz-preview-title {
    font-size: 16px;
    font-weight: 700;
    color: var(--text, #111);
    margin: 0 0 8px;
    line-height: 1.3;
    min-height: 22px;
}
.wz-preview-specs {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 10px;
}
.wz-preview-spec {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 10px;
    background: var(--bg, #f7f7f8);
    border-radius: 6px;
    font-size: 11.5px;
    font-weight: 600;
    color: var(--text-2, #444);
}
.wz-preview-spec i { width: 12px; height: 12px; }
.wz-preview-price {
    font-size: 22px;
    font-weight: 800;
    color: var(--blue, #0066ff);
    letter-spacing: -.5px;
    margin: 12px 0 10px;
}
.wz-preview-price .currency {
    font-size: 14px;
    font-weight: 600;
    color: var(--text-3, #888);
    margin-left: 4px;
}
.wz-preview-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px solid var(--border-l, #e5e7eb);
}
.wz-preview-badge {
    display: none;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    gap: 4px;
    align-items: center;
}
.wz-preview-badge.visible { display: inline-flex; }
.wz-preview-badge i { width: 12px; height: 12px; }
.wz-preview-badge.badge-certicheck { background: rgba(0,102,255,.08); color: var(--blue, #0066ff); }
.wz-preview-badge.badge-available  { background: rgba(16,185,129,.08); color: #10b981; }
.wz-preview-badge.badge-delivery   { background: rgba(99,102,241,.08); color: #6366f1; }
.wz-preview-badge.badge-gethelp    { background: rgba(245,158,11,.08); color: #f59e0b; }

/* ── Completion tracker ── */
.wz-completion { padding: 14px 18px; border-top: 1px solid var(--border-l, #e5e7eb); }
.wz-completion-title {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .4px;
    color: var(--text-3, #888);
    margin-bottom: 10px;
}
.wz-completion-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 5px 0;
    font-size: 12.5px;
    font-weight: 500;
    color: var(--text-3, #888);
    cursor: pointer;
    transition: color .12s;
}
.wz-completion-item:hover { color: var(--text, #111); }
.wz-completion-item .ci-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: #d1d5db;
    flex-shrink: 0;
    transition: background .2s;
}
.wz-completion-item.done .ci-dot { background: #10b981; }
.wz-completion-item.active { color: var(--blue, #0066ff); font-weight: 700; }
.wz-completion-item.active .ci-dot { background: var(--blue, #0066ff); box-shadow: 0 0 0 3px rgba(0,102,255,.15); }

/* ── Otomoto import card ── */
.wz-otomoto-card {
    border: 1.5px solid #e0e7ff;
    background: linear-gradient(135deg, #f8faff 0%, #eef2ff 100%);
    border-radius: 14px;
    padding: 20px 22px;
    margin-bottom: 20px;
}

/* ── File drop zones (carried from main form) ── */
.wz-file-drop {
    border: 1.5px dashed var(--border, #d1d5db);
    border-radius: 12px;
    padding: 28px 22px;
    text-align: center;
    color: var(--text-3, #888);
    font-size: 13px;
    cursor: pointer;
    transition: all .15s;
    background: #fff;
}
.wz-file-drop:hover, .wz-file-drop.over {
    border-color: var(--blue, #0066ff);
    color: var(--blue, #0066ff);
    background: rgba(0,102,255,.03);
}
.wz-file-drop input[type="file"] { display: none; }
.wz-file-drop i { width: 28px; height: 28px; margin-bottom: 8px; color: var(--text-4, #bbb); }
.wz-file-drop:hover i, .wz-file-drop.over i { color: var(--blue, #0066ff); }
.wz-file-drop .drop-title { font-weight: 600; margin-bottom: 4px; }
.wz-file-drop .drop-hint { font-size: 11.5px; color: var(--text-4, #bbb); }

/* ── Upload progress ── */
.wz-upload-progress {
    display: none;
    margin-top: 12px;
}
.wz-progress-bar-wrap {
    background: #e5e7eb;
    border-radius: 6px;
    height: 8px;
    overflow: hidden;
}
.wz-progress-bar {
    height: 100%;
    background: var(--blue, #0066ff);
    border-radius: 6px;
    width: 0%;
    transition: width .2s;
}

/* ── Image grid ── */
.wz-img-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 12px;
    margin-bottom: 14px;
}
.wz-img-tile {
    position: relative;
    border: 1px solid var(--border-l, #e5e7eb);
    border-radius: 10px;
    overflow: hidden;
    background: #fff;
    cursor: grab;
    container-type: inline-size;
    transition: transform .15s, opacity .15s, box-shadow .15s;
}
.wz-img-tile:active { cursor: grabbing; }
.wz-img-tile img { -webkit-user-drag: none; user-select: none; }
.wz-img-tile.sort-ghost { opacity: .35; outline: 2px dashed var(--blue, #0066ff); outline-offset: -2px; }
.wz-img-tile.sort-chosen { box-shadow: 0 10px 28px rgba(15,32,80,.22); }
.wz-img-tile.sort-drag { transform: rotate(1.5deg); }
.wz-order-saved { font-size: 12px; font-weight: 600; color: #10b981; min-height: 16px; margin: 8px 0 10px; opacity: 0; transition: opacity .2s; }
.wz-order-saved.show { opacity: 1; }
.wz-order-saved.err { color: #ef4444; }
.wz-file-preview-grid.is-sortable .wz-fp-item { cursor: grab; position: relative; }
.wz-fp-item .fp-pos { position: absolute; top: 6px; left: 6px; background: rgba(0,0,0,.65); color: #fff; font-size: 11px; font-weight: 700; border-radius: 6px; padding: 2px 7px; }
#wzUploadOverlay { position: fixed; inset: 0; z-index: 9999; background: rgba(15,23,42,.55); display: flex; align-items: center; justify-content: center; padding: 16px; }
#wzUploadOverlay .wzu-box { background: #fff; border-radius: 16px; padding: 24px 26px; width: 100%; max-width: 440px; box-shadow: 0 20px 60px rgba(0,0,0,.25); }
#wzUploadOverlay .wzu-title { font-size: 17px; font-weight: 800; color: #0a0a0a; margin-bottom: 10px; }
#wzUploadOverlay .wzu-step { font-size: 13px; color: #475569; min-height: 18px; margin-bottom: 12px; word-break: break-all; }
#wzUploadOverlay .wzu-bar { height: 8px; background: #eef2f7; border-radius: 99px; overflow: hidden; }
#wzUploadOverlay .wzu-fill { height: 100%; width: 0; background: var(--blue, #0066ff); border-radius: 99px; transition: width .2s; }
#wzUploadOverlay .wzu-note { font-size: 12px; color: #94a3b8; margin-top: 12px; }
.wz-up { position: relative; overflow: hidden; }
.wz-up .up-thumb { width: 100%; aspect-ratio: 4/3; object-fit: cover; display: block; background: #eef2f7; }
.wz-up .up-thumb-text { display: flex; align-items: center; justify-content: center; color: var(--blue, #0066ff); font-weight: 800; font-size: 14px; letter-spacing: .5px; background: #eff6ff; }
.wz-up .up-status { display: flex; flex-direction: column; gap: 2px; padding: 7px 9px 9px; font-size: 11.5px; line-height: 1.3; min-height: 44px; }
.wz-up .up-name { color: var(--text-2, #4b5563); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.wz-up .up-msg { color: var(--text-3, #9ca3af); font-weight: 600; }
.wz-up .up-bar { position: absolute; left: 0; right: 0; top: 0; height: 4px; background: rgba(0,0,0,.06); }
.wz-up .up-bar i { display: block; height: 100%; width: 0; background: var(--blue, #0066ff); transition: width .15s; }
.wz-up.up-queued .up-thumb, .wz-up.up-uploading .up-thumb { opacity: .6; }
.wz-up.up-done .up-bar i { width: 100% !important; background: #10b981; }
.wz-up.up-done .up-msg { color: #059669; }
.wz-up.up-failed { outline: 2px solid #ef4444; outline-offset: -2px; }
.wz-up.up-failed .up-bar i { width: 100% !important; background: #ef4444; }
.wz-up.up-failed .up-msg { color: #dc2626; white-space: normal; }
.wz-up .up-retry { display: none; position: absolute; left: 50%; top: 34%; transform: translate(-50%,-50%); background: #fff; color: #dc2626; border: 1.5px solid #fca5a5; border-radius: 99px; padding: 6px 16px; font-size: 12.5px; font-weight: 700; cursor: pointer; box-shadow: 0 4px 14px rgba(0,0,0,.12); }
.wz-up.up-failed .up-retry { display: block; }
.wz-up .up-del { position: absolute; top: 8px; right: 6px; width: 24px; height: 24px; border: none; border-radius: 6px; background: rgba(239,68,68,.92); color: #fff; font-size: 16px; font-weight: 700; line-height: 1; cursor: pointer; display: flex; align-items: center; justify-content: center; }
.wz-fp-item.wz-up .fp-pos { top: 8px; }
.wz-file-drop.wz-drop-busy { border-color: var(--blue, #0066ff); background: #f5f9ff; }
.wz-file-drop.wz-drop-ok { border-color: #10b981; background: #f0fdf6; }
.wz-file-drop.wz-drop-err { border-color: #ef4444; background: #fef2f2; }
#wzSaveError { position: relative; margin: 0 0 18px; padding: 16px 44px 16px 18px; border: 1.5px solid #fca5a5; border-left-width: 5px; border-left-color: #ef4444; background: #fef2f2; border-radius: 12px; }
#wzSaveError .wse-title { font-size: 15px; font-weight: 800; color: #b91c1c; margin-bottom: 6px; }
#wzSaveError .wse-list { margin: 0 0 8px; padding-left: 18px; font-size: 13.5px; color: #7f1d1d; line-height: 1.5; }
#wzSaveError .wse-note { font-size: 12.5px; color: #991b1b; }
#wzSaveError .wse-note a { color: #b91c1c; font-weight: 700; }
#wzSaveError .wse-close { position: absolute; top: 10px; right: 10px; width: 28px; height: 28px; border: none; background: transparent; color: #b91c1c; font-size: 20px; cursor: pointer; }
.wz-form .is-invalid { border-color: #ef4444 !important; box-shadow: 0 0 0 3px rgba(239,68,68,.12) !important; }
.wz-dmg-item-thumb.is-uploading img { opacity: .5; }
.wz-dmg-item-thumb .dmg-up-state { position: absolute; left: 4px; bottom: 4px; background: rgba(0,0,0,.65); color: #fff; font-size: 10px; font-weight: 700; padding: 1px 5px; border-radius: 4px; }
.wz-dmg-item-thumb.is-done .dmg-up-state { background: #10b981; }
.wz-dmg-item-thumb.is-failed { outline: 2px solid #ef4444; cursor: pointer; }
.wz-dmg-item-thumb.is-failed .dmg-up-state { background: #ef4444; }
.wz-drop-retry { margin-left: 6px; background: #fff; color: #dc2626; border: 1.5px solid #fca5a5; border-radius: 99px; padding: 3px 12px; font-size: 12px; font-weight: 700; cursor: pointer; }
.wz-img-tile img {
    width: 100%;
    aspect-ratio: 4/3;
    object-fit: cover;
    display: block;
}
.wz-img-tile .tile-actions {
    position: absolute;
    top: 6px; right: 6px;
    display: flex; gap: 4px;
}
.wz-img-tile .tile-del {
    width: 26px; height: 26px;
    background: rgba(239,68,68,.92);
    color: #fff;
    border: none;
    border-radius: 6px;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
}
.wz-img-tile .tile-del i { width: 13px; height: 13px; }
.wz-img-tile .tile-primary {
    position: absolute;
    top: 6px; left: 6px;
    background: rgba(255,255,255,.95);
    border-radius: 6px;
    padding: 4px 8px;
    font-size: 10px;
    display: flex; align-items: center; gap: 4px;
    cursor: pointer;
    font-weight: 600;
}
.wz-img-tile .tile-drag {
    position: absolute;
    top: calc(75cqw - 30px); left: 6px;
    background: rgba(0,0,0,.65);
    color: #fff;
    border-radius: 6px;
    height: 24px; padding: 0 7px 0 4px; gap: 2px;
    display: flex; align-items: center; justify-content: center;
    cursor: grab;
    touch-action: none;
}
.wz-img-tile .tile-drag i, .wz-img-tile .tile-drag svg { width: 14px; height: 14px; }
.wz-img-tile .tile-pos { font-size: 11px; font-weight: 700; line-height: 1; }
.wz-img-tile.to-delete { opacity: .4; outline: 2px solid var(--red, #ef4444); }
.wz-img-tile .tile-alt {
    padding: 8px 10px;
}
.wz-img-tile .tile-alt input {
    width: 100%;
    padding: 6px 9px;
    border: 1px solid var(--border, #d1d5db);
    border-radius: 6px;
    font-size: 11.5px;
}

/* ── File preview items ── */
.wz-file-preview-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: 10px;
    margin-top: 12px;
}
.wz-fp-item {
    position: relative;
    border: 1px solid var(--border-l, #e5e7eb);
    border-radius: 8px;
    overflow: hidden;
    background: #fff;
}
.wz-fp-item img { width: 100%; aspect-ratio: 4/3; object-fit: cover; display: block; }
.wz-fp-item .fp-name {
    padding: 4px 8px;
    font-size: 10px;
    color: var(--text-3, #888);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* ── Panorama / video sub-sections ── */
.wz-media-section {
    background: #fff;
    border: 1px solid var(--border-l, #e5e7eb);
    border-radius: 14px;
    padding: 24px;
    margin-bottom: 18px;
}

/* 360° type toggle (Film vs Panorama). Dwie wzajemnie wykluczające się
   karty wyboru — admin klika jedną, druga się dezaktywuje, pokazuje się
   tylko panel z uploaderem dla wybranego trybu. */
.wz-360-toggle {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 12px;
}
.wz-360-toggle-card {
    position: relative;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 16px;
    border: 1.5px solid #e5e7eb;
    border-radius: 12px;
    background: #fff;
    cursor: pointer;
    transition: border-color .15s, background .15s;
}
.wz-360-toggle-card:hover { border-color: #cbd5e1; background: #fafbff; }
.wz-360-toggle-card.active { border-color: var(--blue, #0066ff); background: rgba(0,102,255,.04); }
.wz-360-toggle-card i { width: 22px; height: 22px; color: var(--blue, #0066ff); flex-shrink: 0; margin-top: 2px; }
.wz-360-toggle-title { font-size: 14px; font-weight: 700; color: #0a0a0a; margin-bottom: 4px; display: flex; align-items: center; gap: 6px; }
.wz-360-toggle-sub { font-size: 12px; color: var(--text-3, #6b7280); line-height: 1.5; }
.wz-360-panel { animation: wzFadeIn .15s ease; }
.wz-media-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 14px;
}
.wz-media-header i { width: 20px; height: 20px; color: var(--blue, #0066ff); }
.wz-media-header h3 {
    font-size: 15px;
    font-weight: 700;
    margin: 0;
    color: var(--text, #111);
}

/* ── Panel V8: wyposażenie, opis, „Wklej treść” ── */
.v8-licznik { display: inline-block; margin-left: 8px; padding: 2px 9px; border-radius: 999px; background: #eef4ff; color: #0064ef; font-size: 11.5px; font-weight: 700; vertical-align: 2px; }
.v8-opcjonalnie { font-size: 12px; color: #7b8798; font-weight: 600; }
.v8-eq-siatka { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
.v8-eq-pole { margin: 0; }
.v8-eq-pole label { display: flex; align-items: center; gap: 6px; }
.v8-eq-pole label svg, .v8-eq-pole label i { color: #0064ef; }
.v8-eq-pole textarea { min-height: 130px; }
.v8-eq-pole:last-child:nth-child(odd) { grid-column: 1 / -1; }
.v8-eq-akcje { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; margin-bottom: 16px; }
.v8-btn-obrys { display: inline-flex; align-items: center; gap: 7px; padding: 9px 14px; border: 1px solid #c8dcff; border-radius: 9px; background: #fff; color: #0064ef; font: inherit; font-size: 13px; font-weight: 650; cursor: pointer; white-space: nowrap; }
.v8-btn-obrys:hover { background: #f2f7ff; }
.v8-eq-status { font-size: 12.5px; color: #047857; font-weight: 600; }
.v8-eq-sloty { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px 16px; }
.v8-eq-sloty .wz-eq-slot { margin: 0; }
.v8-eq-slot-wiersz { display: flex; align-items: center; gap: 10px; }
.v8-eq-slot-wiersz select { flex: 1; min-width: 0; }
.wz-eq-slot-preview { flex-shrink: 0; width: 42px; height: 42px; border-radius: 10px; background: #eff6ff; color: #0066ff; display: flex; align-items: center; justify-content: center; border: 1px solid #dbe6ff; }
.wz-eq-slot-preview.pusty { background: #f8fafc; color: #b6c2d2; border-color: #e5eaf1; }
.v8-pod-polem { margin-top: 6px; font-size: 12px; color: #7b8798; text-align: right; }
.v8-wklej { margin-top: 12px; display: grid; gap: 8px; }
.v8-wklej[hidden] { display: none; }
.v8-wklej label { font-size: 12.5px; color: #4338ca; font-weight: 600; }
.v8-wklej textarea { width: 100%; padding: 10px 12px; border: 1px solid #c7d2fe; border-radius: 8px; font: inherit; font-size: 13px; background: #fff; resize: vertical; }
.v8-wklej .btn { justify-self: start; }
@media (max-width: 700px) {
    .v8-eq-siatka, .v8-eq-sloty { grid-template-columns: 1fr; }
}
/* ── Inline label ── */
.wz-inline-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 500;
    color: var(--text, #111);
    cursor: pointer;
}
</style>

{{-- ============================================================
     Error banner
     ============================================================ --}}
@if($errors->any())
<div style="margin-bottom:18px;padding:14px 18px;background:#fef2f2;border:1px solid #fecaca;border-radius:12px">
    <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <strong style="font-size:14px;color:#991b1b">Formularz zawiera błędy:</strong>
    </div>
    <ul style="margin:0;padding-left:20px;font-size:12.5px;color:#991b1b;line-height:1.8">
        @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
<script>
(function(){
    // Map each form field to the wizard step it lives on
    var wzFieldStep = {
        brand_id:1, model:1, equipment_version:1, engine_version:1,
        first_registration:1, mileage:1, production_year:1, engine_capacity:1,
        fuel_type:1, transmission:1, power_hp:1, power_kw:1, drivetrain:1,
        body_type:1, seats:1, color:1, vin:1,
        price:1, currency:1, price_type:1,
        country_registration:3, previous_owners:3, is_imported:3, number_of_keys:3,
        taxation:3, service_book_status:3,
        last_service:3, last_service_mileage:3, de_tech_valid_until:3, service_documentation:3,
        meta_title:10, meta_description:10, focus_keyword:10, noindex:10,
        description:4,
    };
    var errorFields = @json($errors->keys());
    var firstStep = null;
    var errorSteps = new Set();
    errorFields.forEach(function(f){
        var step = wzFieldStep[f];
        if (step) {
            errorSteps.add(step);
            if (firstStep === null || step < firstStep) firstStep = step;
        }
    });
    document.addEventListener('DOMContentLoaded', function(){
        // Mark sidebar steps with errors
        errorSteps.forEach(function(step){
            var el = document.querySelector('.wiz-step[data-step="'+step+'"]');
            if (el) el.classList.add('has-error');
        });
        // Navigate to first step with errors
        if (firstStep && typeof goToStep === 'function') goToStep(firstStep);
    });
})();
</script>
@endif

{{-- ============================================================
     LAYOUT: Steps + Sidebar
     ============================================================ --}}
<div class="wz-layout">

{{-- ╔══════════════════════════════════════════════════════════════╗
     ║  KROK 1 — Dane pojazdu                                          ║
     ╚══════════════════════════════════════════════════════════════╝ --}}
<div class="wz-step active" data-step="1">

    {{-- ⓿ Standard ogłoszenia — two-card selector wired to has_certicheck.
         The big visual choice that gates which sub-sections appear in later
         steps. Body gets `.wz-no-certicheck` when "Zwykłe" is selected and
         sections marked `data-certicheck-only` collapse via CSS. --}}
    @php $isCC = (bool) old('has_certicheck', $car?->has_certicheck); @endphp
    <div class="wz-std-picker" id="wzStdPicker">
        <div class="wz-std-picker-head">
            <div class="wz-std-picker-title">Standard ogłoszenia</div>
            <div class="wz-std-picker-sub">Zakres informacji prezentowanych klientowi. Można zmienić w każdej chwili.</div>
        </div>
        <div class="wz-std-picker-grid">
            <label class="wz-std-card {{ !$isCC ? 'active' : '' }}" data-std="standard">
                <input type="radio" name="has_certicheck_picker" value="0" {{ !$isCC ? 'checked' : '' }}>
                <div class="wz-std-card-tick"><i data-lucide="check"></i></div>
                <div class="wz-std-card-head">
                    <i data-lucide="file-text" class="wz-std-card-ico"></i>
                    <div>
                        <div class="wz-std-card-name">Zwykłe ogłoszenie</div>
                        <div class="wz-std-card-tag">Podstawowy zakres</div>
                    </div>
                </div>
                <ul class="wz-std-card-list">
                    <li>Galeria zdjęć + 360° wnętrza i zewnętrza</li>
                    <li>Dane pojazdu i historia</li>
                    <li>Dokumenty + serwisowanie</li>
                    <li>Wyposażenie + stan techniczny</li>
                </ul>
            </label>
            <label class="wz-std-card {{ $isCC ? 'active' : '' }} wz-std-card-cc" data-std="certicheck">
                <input type="radio" name="has_certicheck_picker" value="1" {{ $isCC ? 'checked' : '' }}>
                <div class="wz-std-card-tick"><i data-lucide="check"></i></div>
                <div class="wz-std-card-head">
                    <i data-lucide="shield-check" class="wz-std-card-ico"></i>
                    <div>
                        <div class="wz-std-card-name">Ogłoszenie z CertiCheck</div>
                        <div class="wz-std-card-tag">Standard + dodatki</div>
                    </div>
                </div>
                <ul class="wz-std-card-list">
                    <li>Zawiera wszystko ze zwykłego</li>
                    <li>Nagranie pracy silnika</li>
                    <li>Pomiary lakieru + bieżnik opon</li>
                    <li>Plakietka + broszura PDF</li>
                </ul>
            </label>
        </div>
    </div>

    {{-- The real has_certicheck input — hidden, value mirrored from the
         standard picker above by JS. Kept in markup so the form submit
         contract doesn't change. --}}
    <input type="hidden" name="has_certicheck" id="wzHasCertiCheckInput" value="{{ $isCC ? 1 : 0 }}">

    {{-- ⓪ Import z Otomoto --}}
    <div class="wz-section" style="background:linear-gradient(135deg,#eef2ff,#f5f3ff);border:1px solid #c7d2fe;margin-bottom:20px">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px">
            <div style="width:40px;height:40px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i data-lucide="download" style="width:18px;height:18px;color:#fff"></i>
            </div>
            <div>
                <div style="font-weight:700;font-size:14px;color:#1e1b4b">Import z Otomoto</div>
                <div style="font-size:12px;color:#6366f1">Wklej link ogłoszenia — dane wypełnią się automatycznie (bez zdjęć)</div>
            </div>
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:8px">
            <input type="text" id="wzOtomotoUrl" placeholder="https://www.otomoto.pl/osobowe/oferta/..." style="flex:1 1 220px;min-width:0;padding:10px 14px;border:1px solid #c7d2fe;border-radius:8px;font-size:13px;background:#fff">
            <button type="button" id="wzOtomotoBtn" class="btn" style="white-space:nowrap;padding:10px 20px;background:#6366f1;color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:6px;transition:.15s" onclick="wzImportOtomoto()">
                <i data-lucide="download" style="width:14px;height:14px"></i> Pobierz dane
            </button>
            <button type="button" class="v8-btn-obrys" id="wzOtomotoPasteToggle" aria-expanded="false" aria-controls="wzOtomotoPaste"><i data-lucide="clipboard-paste" style="width:14px;height:14px"></i> Wklej treść</button>
        </div>
        <div id="wzOtomotoPaste" class="v8-wklej" hidden>
            <label for="wzOtomotoText">Gdy pobranie z linku nie działa: na stronie ogłoszenia OTOMOTO zaznacz wszystko (Cmd+A albo Ctrl+A), skopiuj i wklej tutaj.</label>
            <textarea id="wzOtomotoText" rows="6" placeholder="Wklej skopiowaną stronę ogłoszenia…"></textarea>
            <button type="button" class="btn" id="wzOtomotoPasteBtn" style="background:#6366f1;color:#fff;border:none;border-radius:8px;padding:9px 18px;font-weight:600;cursor:pointer">Wczytaj dane z tekstu</button>
        </div>
        <div id="wzOtomotoStatus" style="margin-top:8px;font-size:12px;display:none;font-weight:600"></div>
    </div>

    {{-- ① Tytuł ogłoszenia --}}
    <div class="wz-title-preview" id="wzTitlePreview">
        <div class="tp-icon"><i data-lucide="type"></i></div>
        <div>
            <div class="tp-text" id="wzAutoTitle">{{ $car ? $car->title : 'Tytuł wygeneruje się automatycznie' }}</div>
            <div class="tp-sub">Tytuł buduje się z: Marka + Model + Wersja wyposażenia + Silnik</div>
        </div>
    </div>

    {{-- ② Dane podstawowe — 4-column reference layout ── Auto | Rejestracja
         i przebieg | Silnik i skrzynia | Nadwozie i użytkowość. Each column
         is a vertical stack of 4 inputs. --}}
    <div class="wz-section">
        <div class="wz-section-header">
            <div class="wz-section-badge">1</div>
            <div>
                <div class="wz-section-title">Dane pojazdu</div>
                <div class="wz-section-subtitle">Te dane widać w ogłoszeniu w sekcji „Dane pojazdu”</div>
            </div>
        </div>

        <div class="wz-grid-4 wz-cols-4">
            <div class="wz-col">
                <div class="wz-field">
                    <label>Marka * <a href="#" id="wzBrandAddToggle" style="float:right;font-size:11px;font-weight:600;color:var(--blue);text-decoration:none;display:inline-flex;align-items:center;gap:4px;text-transform:none;letter-spacing:0"><i data-lucide="plus" style="width:12px;height:12px"></i> Dodaj nową</a></label>
                    <select name="brand_id" id="wzBrandSelect" required @error('brand_id') style="border-color:#ef4444;box-shadow:0 0 0 3px rgba(239,68,68,.12)" @enderror>
                        <option value="">— wybierz —</option>
                        @foreach($brands as $b)
                            <option value="{{ $b->id }}" {{ old('brand_id',$car?->brand_id)==$b->id?'selected':'' }}>{{ $b->name }}</option>
                        @endforeach
                    </select>
                    @error('brand_id')
                    <div style="color:#dc2626;font-size:12px;margin-top:4px;display:flex;align-items:center;gap:4px">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $message }}
                    </div>
                    @enderror
                    <div id="wzBrandAddRow" style="display:none;margin-top:8px;gap:6px;align-items:stretch">
                        <input type="text" id="wzBrandAddName" placeholder="Nazwa nowej marki" maxlength="255" style="flex:1;padding:8px 12px;border:1px solid var(--border);border-radius:8px;font-size:13px">
                        <button type="button" id="wzBrandAddSubmit" class="btn btn-blue btn-sm" style="white-space:nowrap"><i data-lucide="check" style="width:14px;height:14px"></i> Dodaj</button>
                        <button type="button" id="wzBrandAddCancel" class="btn btn-outline btn-sm" style="white-space:nowrap"><i data-lucide="x" style="width:14px;height:14px"></i></button>
                    </div>
                    <div id="wzBrandAddError" style="display:none;color:#dc2626;font-size:12px;margin-top:6px"></div>
                </div>
                <div class="wz-field">
                    <label>Model *</label>
                    <input type="text" name="model" value="{{ old('model',$car?->model) }}" required @error('model') style="border-color:#ef4444;box-shadow:0 0 0 3px rgba(239,68,68,.12)" @enderror>
                    @error('model')
                    <div style="color:#dc2626;font-size:12px;margin-top:4px;display:flex;align-items:center;gap:4px">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        {{ $message }}
                    </div>
                    @enderror
                </div>
                <div class="wz-field">
                    <label>Wersja</label>
                    <input type="text" name="equipment_version" value="{{ old('equipment_version',$car?->equipment_version) }}" maxlength="120" placeholder="np. Cooper SD">
                </div>
                <div class="wz-field">
                    <label>Silnik</label>
                    <input type="text" name="engine_version" value="{{ old('engine_version',$car?->engine_version) }}" maxlength="120" placeholder="np. 2.0 SD">
                </div>
            </div>

            <div class="wz-col">
                <div class="wz-field">
                    <label>Pierwsza rejestracja</label>
                    <input type="text" name="first_registration" value="{{ old('first_registration',$car?->first_registration) }}" placeholder="mm/rrrr">
                </div>
                <div class="wz-field">
                    <label>Przebieg</label>
                    <input type="text" inputmode="numeric" autocomplete="off" name="mileage" value="{{ old('mileage',$car?->mileage) }}" min="0" placeholder="km, np. 73 000">
                </div>
                <div class="wz-field">
                    <label>Rok produkcji</label>
                    <input type="text" inputmode="numeric" autocomplete="off" name="production_year" value="{{ old('production_year',$car?->production_year) }}" min="1900" max="2100" placeholder="np. 2015">
                </div>
                <div class="wz-field">
                    <label>Pojemność skokowa</label>
                    <input type="text" inputmode="numeric" autocomplete="off" name="engine_capacity" value="{{ old('engine_capacity',$car?->engine_capacity) }}" min="0" step="1" placeholder="cm³, np. 1995">
                </div>
            </div>

            <div class="wz-col">
                <div class="wz-field">
                    <label>Paliwo</label>
                    <select name="fuel_type">
                        <option value="">— wybierz —</option>
                        @foreach(['Benzyna','Diesel','Hybryda','Hybryda plug-in','Elektryczny','LPG','CNG'] as $ft)
                        <option value="{{ $ft }}" {{ old('fuel_type',$car?->fuel_type)==$ft?'selected':'' }}>{{ $ft }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="wz-field">
                    <label>Skrzynia biegów</label>
                    <select name="transmission">
                        <option value="">— wybierz —</option>
                        @foreach(['Automatyczna','Manualna','CVT','Półautomatyczna (DSG/DCT)'] as $tr)
                        <option value="{{ $tr }}" {{ old('transmission',$car?->transmission)==$tr?'selected':'' }}>{{ $tr }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="wz-field">
                    <label>Moc</label>
                    <div style="display:flex;gap:6px">
                        <input type="text" inputmode="numeric" autocomplete="off" name="power_hp" value="{{ old('power_hp',$car?->power_hp) }}" min="0" placeholder="KM, np. 143" style="flex:1;min-width:0">
                        <input type="text" inputmode="numeric" autocomplete="off" name="power_kw" value="{{ old('power_kw',$car?->power_kw) }}" min="0" placeholder="kW, np. 105" style="flex:1;min-width:0">
                    </div>
                </div>
                <div class="wz-field">
                    <label>Napęd</label>
                    <input type="text" name="drivetrain" value="{{ old('drivetrain',$car?->drivetrain) }}" maxlength="80" placeholder="np. Na przednie koła">
                </div>
            </div>

            <div class="wz-col">
                <div class="wz-field">
                    <label>Nadwozie</label>
                    <select name="body_type" id="wzBodyTypeSelect">
                        <option value="">— wybierz —</option>
                        @foreach(['Sedan','SUV','Coupé','Kombi','Hatchback','Minivan','Bus','Dostawczy','Kabriolet','Pickup'] as $bt)
                        <option value="{{ $bt }}" {{ old('body_type',$car?->body_type)==$bt?'selected':'' }}>{{ $bt }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="wz-field">
                    <label>Liczba miejsc</label>
                    <input type="text" inputmode="numeric" autocomplete="off" name="seats" value="{{ old('seats',$car?->seats) }}" min="1" placeholder="np. 4">
                </div>
                <div class="wz-field">
                    <label>Kolor nadwozia</label>
                    <input type="text" name="color" value="{{ old('color',$car?->color) }}" placeholder="np. Niebieski">
                </div>
                <div class="wz-field">
                    <label>VIN</label>
                    <input type="text" name="vin" value="{{ old('vin',$car?->vin) }}" maxlength="50" placeholder="np. WMWRS71010WN12345">
                </div>
            </div>
        </div>
    </div>

    {{-- ③ Cena i sprzedaż — 2×2 grid per reference --}}
    <div class="wz-section">
        <div class="wz-section-header">
            <div class="wz-section-badge">2</div>
            <div>
                <div class="wz-section-title">Cena i sprzedaż</div>
                <div class="wz-section-subtitle">Ustal cenę i warunki oferty</div>
            </div>
        </div>

        <div class="wz-grid-2" style="margin-bottom:14px">
            <div class="wz-field">
                <label>Cena *</label>
                <input type="text" inputmode="decimal" autocomplete="off" name="price" value="{{ old('price',$car?->price) }}" step="0.01" min="0" placeholder="np. 69 900">
            </div>
            <div class="wz-field">
                <label>Waluta *</label>
                <select name="currency">
                    @foreach(['PLN','EUR','USD','GBP','CHF'] as $cur)
                    <option value="{{ $cur }}" {{ old('currency',$car?->currency ?? 'PLN')==$cur?'selected':'' }}>{{ $cur }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="wz-grid-2">
            <div class="wz-field">
                <label>Typ ceny *</label>
                <select name="price_type">
                    <option value="">— wybierz —</option>
                    @foreach(['VAT marża','VAT 23%','Netto','Brutto','Cena do negocjacji'] as $pt)
                    <option value="{{ $pt }}" {{ old('price_type',$car?->price_type)==$pt?'selected':'' }}>{{ $pt }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- ④ Status pojazdu --}}
    <div class="wz-section">
        <div class="wz-section-header">
            <div class="wz-section-badge">3</div>
            <div>
                <div class="wz-section-title">Status pojazdu</div>
                <div class="wz-section-subtitle">Dostępność i programy certyfikacji</div>
            </div>
        </div>

        <div class="wz-grid-2">
            <label class="wz-toggle {{ old('is_new',$car?->is_new) ? 'active' : '' }}" data-toggle>
                <input type="hidden" name="is_new" value="0">
                <input type="checkbox" name="is_new" value="1" {{ old('is_new',$car?->is_new)?'checked':'' }}>
                <div class="wz-toggle-track"><div class="wz-toggle-thumb"></div></div>
                <div>
                    <div class="wz-toggle-label"><i data-lucide="sparkles" style="width:14px;height:14px;color:#0066ff"></i> Oznaczenie „Nowość”</div>
                    <div class="wz-toggle-desc">Nowy samochód w ofercie, plakietka na zdjęciu auta</div>
                </div>
            </label>

            <label class="wz-toggle {{ old('available_now',$car?->available_now) ? 'active' : '' }}" data-toggle>
                <input type="hidden" name="available_now" value="0">
                <input type="checkbox" name="available_now" value="1" {{ old('available_now',$car?->available_now)?'checked':'' }}>
                <div class="wz-toggle-track"><div class="wz-toggle-thumb"></div></div>
                <div>
                    <div class="wz-toggle-label"><i data-lucide="zap" style="width:14px;height:14px;color:#10b981"></i> Dostępny od ręki</div>
                    <div class="wz-toggle-desc">Badge na zdjęciu auta</div>
                </div>
            </label>

            <label class="wz-toggle {{ old('home_delivery',$car?->home_delivery) ? 'active' : '' }}" data-toggle>
                <input type="hidden" name="home_delivery" value="0">
                <input type="checkbox" name="home_delivery" value="1" {{ old('home_delivery',$car?->home_delivery)?'checked':'' }}>
                <div class="wz-toggle-track"><div class="wz-toggle-thumb"></div></div>
                <div>
                    <div class="wz-toggle-label"><i data-lucide="truck" style="width:14px;height:14px;color:#6366f1"></i> Dostawa pod dom</div>
                    <div class="wz-toggle-desc">Badge na zdjęciu auta</div>
                </div>
            </label>

            {{-- CertiCheck toggle was here; replaced by the prominent
                 "Standard ogłoszenia" card at the top of Step 1. --}}

            <label class="wz-toggle {{ old('has_gethelp',$car?->has_gethelp) ? 'active' : '' }}" data-toggle>
                <input type="hidden" name="has_gethelp" value="0">
                <input type="checkbox" name="has_gethelp" value="1" {{ old('has_gethelp',$car?->has_gethelp)?'checked':'' }}>
                <div class="wz-toggle-track"><div class="wz-toggle-thumb"></div></div>
                <div>
                    <div class="wz-toggle-label"><i data-lucide="shield" style="width:14px;height:14px;color:#f59e0b"></i> GetHelp w cenie</div>
                    <div class="wz-toggle-desc">
                        <select name="gethelp_package" style="padding:5px 8px;font-size:11.5px;border-radius:6px;border:1px solid var(--border);margin-top:4px" onclick="event.stopPropagation()">
                            <option value="Classic" {{ old('gethelp_package',$car?->gethelp_package)=='Classic'?'selected':'' }}>Classic</option>
                            <option value="Comfort" {{ old('gethelp_package',$car?->gethelp_package)=='Comfort'?'selected':'' }}>Comfort</option>
                            <option value="Grand" {{ old('gethelp_package',$car?->gethelp_package)=='Grand'?'selected':'' }}>Grand</option>
                        </select>
                    </div>
                </div>
            </label>
        </div>
    </div>



</div>

{{-- ╔══════════════════════════════════════════════════════════════╗
     ║  KROK 2 — Zdjęcia i 360°                                        ║
     ╚══════════════════════════════════════════════════════════════╝ --}}
<div class="wz-step" data-step="2">

    {{-- Gallery upload --}}
    <div class="wz-section">
        <div class="wz-section-header">
            <div class="wz-section-badge">1</div>
            <div>
                <div class="wz-section-title">Galeria zdjęć</div>
                <div class="wz-section-subtitle">Chwyć i przeciągnij zdjęcie, aby zmienić kolejność — tak ułożą się w galerii ogłoszenia (zapis od razu) · „Główne” = miniatura na liście aut</div>
            </div>
        </div>

        @if(!$car)
        <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:12px 16px;margin-bottom:14px;font-size:13px;color:#1e40af;display:flex;gap:8px;align-items:flex-start">
            <i data-lucide="info" style="width:16px;height:16px;flex-shrink:0;margin-top:1px"></i>
            <span>Zdjęcia zostaną zapisane razem z autem po kliknięciu <strong>"Zapisz"</strong>. Przy pierwszym zapisie zalecamy max <strong>10–15 zdjęć naraz</strong> (łącznie do ~250 MB). Więcej zdjęć można dodać po zapisaniu auta — każde wgra się osobno bez limitu rozmiaru.</span>
        </div>
        @endif

        @if($car)
        <div id="wzGalleryGrid" class="wz-img-grid" data-type="gallery" data-reorder-url="{{ route('admin.cars.images.reorder', $car) }}">
            @foreach($car->galleryImages as $img)
            <div class="wz-img-tile sort-item" data-img-id="{{ $img->id }}">
                <img src="{{ $img->url }}" alt="{{ $img->alt }}" draggable="false">
                <span class="tile-drag" title="Przeciągnij, aby zmienić kolejność"><i data-lucide="grip-vertical"></i><b class="tile-pos">{{ $loop->iteration }}</b></span>
                <label class="tile-primary" title="Zaznacz jako główne"><input type="radio" name="primary_image_id" value="{{ $img->id }}" {{ $img->is_primary?'checked':'' }}> Główne</label>
                <div class="tile-actions">
                    <button type="button" class="tile-del" onclick="wzToggleDelete(this,{{ $img->id }})"><i data-lucide="x"></i></button>
                </div>
                <input type="checkbox" name="delete_images[]" value="{{ $img->id }}" style="display:none">
                <input type="hidden" name="image_order[]" value="{{ $img->id }}" class="sort-order-input">
                <div class="tile-alt">
                    <input type="text" name="image_alt[{{ $img->id }}]" value="{{ $img->alt_text }}" placeholder="{{ $img->alt }}" title="Alt text — opis zdjęcia dla SEO">
                </div>
            </div>
            @endforeach
        </div>
        <p id="wzGalleryEmpty" style="color:var(--text-3);font-size:12.5px;margin-bottom:10px;{{ $car->galleryImages->count() ? 'display:none' : '' }}">Brak zdjęć galerii.</p>
        <div id="wzGallerySaved" class="wz-order-saved" aria-live="polite"></div>
        @endif

        <label class="wz-file-drop" id="wzGalleryDrop" data-upload-type="gallery">
            <i data-lucide="image-plus"></i>
            <div class="drop-title">Kliknij lub przeciągnij pliki, aby dodać zdjęcia galerii</div>
            <div class="drop-hint">JPG, PNG, WebP, HEIC (iPhone) — wgrywają się od razu, duże zdjęcia są automatycznie zmniejszane</div>
            <input type="file" name="gallery_images[]" multiple accept="image/*,.heic,.heif">
        </label>
        <div class="wz-upload-progress" id="wzGalleryUploadProgress">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px">
                <div class="wz-progress-bar-wrap" style="flex:1"><div class="wz-progress-bar" id="wzGalleryProgressBar"></div></div>
                <span id="wzGalleryProgressText" style="font-size:12px;font-weight:600;color:var(--text-2);white-space:nowrap">0/0</span>
            </div>
        </div>
        <div id="wzGalleryUploadedGrid" class="wz-file-preview-grid"></div>
    </div>

    {{-- Damage photos --}}
    <div class="wz-section" data-certicheck-only="1">
        <div class="wz-section-header">
            <div class="wz-section-badge">2</div>
            <div>
                <div class="wz-section-title">Zdjęcia stanu wizualnego</div>
                <div class="wz-section-subtitle">Zdjęcia dokumentujące stan wizualny pojazdu <span style="background:rgba(0,102,255,.1);color:var(--blue);padding:2px 8px;border-radius:4px;font-size:10.5px;font-weight:700;letter-spacing:.4px;margin-left:6px">CERTICHECK</span></div>
            </div>
        </div>

        @if($car)
        <div id="wzDamageGrid" class="wz-img-grid" style="margin-bottom:14px">
            @foreach($car->damageImages as $img)
            <div class="wz-img-tile" data-img-id="{{ $img->id }}">
                <img src="{{ $img->url }}" alt="{{ $img->alt }}">
                <div class="tile-actions">
                    <button type="button" class="tile-del" onclick="wzToggleDelete(this,{{ $img->id }})"><i data-lucide="x"></i></button>
                </div>
                <input type="checkbox" name="delete_images[]" value="{{ $img->id }}" style="display:none">
                <div class="tile-alt">
                    <input type="text" name="image_alt[{{ $img->id }}]" value="{{ $img->alt_text }}" placeholder="{{ $img->alt }}">
                </div>
            </div>
            @endforeach
        </div>
        <p id="wzDamageEmpty" style="color:var(--text-3);font-size:12.5px;margin-bottom:10px;{{ $car->damageImages->count() ? 'display:none' : '' }}">Brak zdjęć stanu wizualnego.</p>
        @endif

        <label class="wz-file-drop" id="wzDamageDrop" data-upload-type="damage">
            <i data-lucide="image-plus"></i>
            <div class="drop-title">Kliknij lub przeciągnij pliki, aby dodać zdjęcia stanu wizualnego</div>
            <div class="drop-hint">JPG, PNG, WebP, HEIC (iPhone) — wgrywają się od razu, duże zdjęcia są automatycznie zmniejszane</div>
            <input type="file" name="damage_images[]" multiple accept="image/*,.heic,.heif">
        </label>
        <div class="wz-upload-progress" id="wzDamageUploadProgress">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px">
                <div class="wz-progress-bar-wrap" style="flex:1"><div class="wz-progress-bar" id="wzDamageProgressBar"></div></div>
                <span id="wzDamageProgressText" style="font-size:12px;font-weight:600;color:var(--text-2);white-space:nowrap">0/0</span>
            </div>
        </div>
        <div id="wzDamageUploadedGrid" class="wz-file-preview-grid"></div>

    {{-- Zdjęcia dokumentów — osobne pole, w ogłoszeniu pokazują się w galerii
         pod zakładką „Dokumenty”. --}}
    <div class="wz-section">
        <div class="wz-section-header">
            <div class="wz-section-badge">3</div>
            <div>
                <div class="wz-section-title">Zdjęcia dokumentów</div>
                <div class="wz-section-subtitle">Dowód rejestracyjny, faktura, książka serwisowa, potwierdzenia serwisów. W ogłoszeniu trafiają do galerii, do zakładki <b>Dokumenty</b>.</div>
            </div>
        </div>

        @if($car)
        <div id="wzDocumentGrid" class="wz-img-grid" style="margin-bottom:14px">
            @foreach($car->documentImages as $img)
            <div class="wz-img-tile" data-img-id="{{ $img->id }}">
                <img src="{{ $img->url }}" alt="{{ $img->alt }}">
                <div class="tile-actions">
                    <button type="button" class="tile-del" onclick="wzToggleDelete(this,{{ $img->id }})"><i data-lucide="x"></i></button>
                </div>
                <input type="checkbox" name="delete_images[]" value="{{ $img->id }}" style="display:none">
                <div class="tile-alt">
                    <input type="text" name="image_alt[{{ $img->id }}]" value="{{ $img->alt_text }}" placeholder="{{ $img->alt }}" title="Opis dokumentu (np. „Dowód rejestracyjny”)">
                </div>
            </div>
            @endforeach
        </div>
        <p id="wzDocumentEmpty" style="color:var(--text-3);font-size:12.5px;margin-bottom:10px;{{ $car->documentImages->count() ? 'display:none' : '' }}">Brak zdjęć dokumentów.</p>
        @endif

        <label class="wz-file-drop" id="wzDocumentDrop" data-upload-type="document">
            <i data-lucide="file-text"></i>
            <div class="drop-title">Kliknij lub przeciągnij zdjęcia dokumentów</div>
            <div class="drop-hint">JPG, PNG, WebP, HEIC (iPhone) — wgrywają się od razu · zasłoń dane, których nie chcesz pokazywać publicznie</div>
            <input type="file" name="document_images[]" multiple accept="image/*,.heic,.heif">
        </label>
    </div>
    </div>

    {{-- 360° interior — jedna sekcja z radio toggle: Film vs Panorama.
         Stary układ miał DWIE niezależne sekcje (film + panorama-zapas) →
         klienci nie wiedzieli czego użyć, niektórzy wgrywali oba, panorama
         zawsze zostawała w DB jako orphan asset.

         Default: Film (zalecane). Edit existing car z saved video → Film
         pre-selected. Z saved pano → Panorama pre-selected. Z OBU →
         Film (priorytet konsumpcji na detalu). --}}
    @php
        $intInitialMode = $car?->interior_video_path ? 'video' : ($car?->pano360Image ? 'pano' : 'video');
        $intStatus = $car?->interior_video_path ? $car->interior_frames_status : null;
        $intPill = $intStatus ? match($intStatus) {
            'ready' => ['#10b981','#ecfdf5','Gotowe — '.$car->interior_frames_count.' klatek'],
            'processing' => ['#0066ff','#eff6ff','Przetwarzanie…'],
            'pending' => ['#6b7280','#f3f4f6','W kolejce'],
            'failed' => ['#b91c1c','#fef2f2','Błąd ekstrakcji'],
            default => ['#6b7280','#f3f4f6','Stan nieznany'],
        } : null;
    @endphp
    <div class="wz-media-section wz-360-section" data-360-side="interior">
        <div class="wz-media-header">
            <i data-lucide="orbit"></i>
            <h3>360° wnętrze pojazdu <span style="font-size:11px;color:var(--text-3);font-weight:500">(opcjonalne)</span></h3>
        </div>
        <p style="font-size:12px;color:var(--text-3);margin:0 0 14px">Wybierz typ prezentacji — system użyje TYLKO wybranego źródła. Możesz w każdej chwili zmienić wybór.</p>

        {{-- Mode toggle: 2 radio cards --}}
        <div class="wz-360-toggle" role="radiogroup" aria-label="Typ 360° wnętrza">
            <label class="wz-360-toggle-card {{ $intInitialMode === 'video' ? 'active' : '' }}" data-360-mode="video">
                <input type="radio" name="interior_360_mode" value="video" {{ $intInitialMode === 'video' ? 'checked' : '' }} style="position:absolute;opacity:0">
                <i data-lucide="film"></i>
                <div>
                    <div class="wz-360-toggle-title">Film 360° <span style="color:#0066ff;font-size:11px">zalecane</span></div>
                    <div class="wz-360-toggle-sub">Krótki obrót kamerą (3–6 s) — system wytnie {{ \App\Services\InteriorFrameExtractor::FRAME_COUNT }} klatek do interaktywnego przeglądania.</div>
                </div>
            </label>
            <label class="wz-360-toggle-card {{ $intInitialMode === 'pano' ? 'active' : '' }}" data-360-mode="pano">
                <input type="radio" name="interior_360_mode" value="pano" {{ $intInitialMode === 'pano' ? 'checked' : '' }} style="position:absolute;opacity:0">
                <i data-lucide="globe"></i>
                <div>
                    <div class="wz-360-toggle-title">Panorama 360°</div>
                    <div class="wz-360-toggle-sub">Pojedyncze zdjęcie equirectangular (format 2:1, np. 4096×2048 px).</div>
                </div>
            </label>
        </div>

        {{-- Video panel (visible when interior_360_mode=video) --}}
        <div class="wz-360-panel" data-360-panel="video" style="margin-top:16px;{{ $intInitialMode === 'video' ? '' : 'display:none' }}">
            @if($car?->interior_video_path)
            <div style="background:#fafafb;border:1px solid var(--border-l);border-radius:10px;padding:12px;margin-bottom:12px;display:flex;gap:14px;align-items:flex-start;flex-wrap:wrap">
                <div style="flex:1;min-width:240px">
                    <div style="font-weight:600;font-size:13px;margin-bottom:6px">
                        <span style="display:inline-block;padding:3px 9px;border-radius:50px;font-size:11.5px;font-weight:700;color:{{ $intPill[0] }};background:{{ $intPill[1] }}">{{ $intPill[2] }}</span>
                    </div>
                    <div style="font-size:11.5px;color:var(--text-3);word-break:break-all;margin-bottom:8px">{{ $car->interior_video_path }}</div>
                    @if($intStatus === 'failed' && $car->interior_frames_error)
                    <div style="font-size:11px;color:#b91c1c;background:#fef2f2;border:1px solid #fecaca;border-radius:6px;padding:6px 8px;margin-bottom:8px">{{ $car->interior_frames_error }}</div>
                    @endif
                    <label class="wz-inline-label" style="color:#b91c1c;font-size:12px"><input type="checkbox" name="remove_interior_video" value="1"> Usuń film i wszystkie klatki przy zapisie</label>
                </div>
            </div>
            @endif
            <label class="wz-file-drop" id="wzInteriorVidDrop">
                <i data-lucide="film"></i>
                <div class="drop-title">Kliknij lub przeciągnij <strong>film z wnętrza</strong> (MP4, MOV, WebM — do 500 MB, wgrywa się od razu)</div>
                <input type="file" name="interior_video_file" accept="video/mp4,video/webm,video/quicktime,video/x-msvideo,video/x-matroska">
            </label>
        </div>

        {{-- Panorama panel (visible when interior_360_mode=pano) --}}
        <div class="wz-360-panel" data-360-panel="pano" style="margin-top:16px;{{ $intInitialMode === 'pano' ? '' : 'display:none' }}">
            @if($car?->pano360Image)
            <div style="background:#fafafb;border:1px solid var(--border-l);border-radius:10px;padding:12px;margin-bottom:12px;display:flex;gap:14px;align-items:flex-start">
                <img src="{{ $car->pano360Image->url }}" alt="" style="width:200px;height:100px;object-fit:cover;border-radius:8px;background:#000">
                <div style="flex:1;min-width:0">
                    <div style="font-weight:600;font-size:13px;margin-bottom:4px"><i data-lucide="check-circle" style="width:14px;height:14px;color:#10b981;vertical-align:-2px"></i> Panorama aktywna</div>
                    <div style="font-size:11.5px;color:var(--text-3);word-break:break-all;margin-bottom:8px">{{ $car->pano360Image->path }}</div>
                    <label class="wz-inline-label" style="color:#b91c1c;font-size:12px"><input type="checkbox" name="remove_pano360" value="1"> Usuń panoramę przy zapisie</label>
                </div>
            </div>
            @endif
            <label class="wz-file-drop" id="wzPano360Drop">
                <i data-lucide="globe"></i>
                <div class="drop-title">Kliknij lub przeciągnij <strong>jedno</strong> zdjęcie panoramiczne (max 15 MB)</div>
                <input type="file" name="pano360_image" accept="image/jpeg,image/png,image/webp">
            </label>
        </div>
    </div>

    {{-- 360° exterior — analogicznie do interior: jedna sekcja, radio
         toggle, dwa exclusywne panele. --}}
    @php
        $extInitialMode = $car?->exterior_video_path ? 'video' : ($car?->exteriorPano360Image ? 'pano' : 'video');
        $extStatus = $car?->exterior_video_path ? $car->exterior_frames_status : null;
        $extPill = $extStatus ? match($extStatus) {
            'ready' => ['#10b981','#ecfdf5','Gotowe — '.$car->exterior_frames_count.' klatek'],
            'processing' => ['#0066ff','#eff6ff','Przetwarzanie…'],
            'pending' => ['#6b7280','#f3f4f6','W kolejce'],
            'failed' => ['#b91c1c','#fef2f2','Błąd ekstrakcji'],
            default => ['#6b7280','#f3f4f6','Stan nieznany'],
        } : null;
    @endphp
    <div class="wz-media-section wz-360-section" data-360-side="exterior">
        <div class="wz-media-header">
            <i data-lucide="scan"></i>
            <h3>360° na zewnątrz pojazdu <span style="font-size:11px;color:var(--text-3);font-weight:500">(opcjonalne)</span></h3>
        </div>
        <p style="font-size:12px;color:var(--text-3);margin:0 0 14px">Wybierz typ prezentacji — system użyje TYLKO wybranego źródła.</p>

        <div class="wz-360-toggle" role="radiogroup" aria-label="Typ 360° zewnątrz">
            <label class="wz-360-toggle-card {{ $extInitialMode === 'video' ? 'active' : '' }}" data-360-mode="video">
                <input type="radio" name="exterior_360_mode" value="video" {{ $extInitialMode === 'video' ? 'checked' : '' }} style="position:absolute;opacity:0">
                <i data-lucide="film"></i>
                <div>
                    <div class="wz-360-toggle-title">Film 360° <span style="color:#0066ff;font-size:11px">zalecane</span></div>
                    <div class="wz-360-toggle-sub">Krótki obrót kamerą wokół pojazdu (3–6 s) — system wytnie klatki do interaktywnego oglądania.</div>
                </div>
            </label>
            <label class="wz-360-toggle-card {{ $extInitialMode === 'pano' ? 'active' : '' }}" data-360-mode="pano">
                <input type="radio" name="exterior_360_mode" value="pano" {{ $extInitialMode === 'pano' ? 'checked' : '' }} style="position:absolute;opacity:0">
                <i data-lucide="globe"></i>
                <div>
                    <div class="wz-360-toggle-title">Panorama 360°</div>
                    <div class="wz-360-toggle-sub">Pojedyncze zdjęcie equirectangular obejmujące pełny widok dookoła pojazdu.</div>
                </div>
            </label>
        </div>

        <div class="wz-360-panel" data-360-panel="video" style="margin-top:16px;{{ $extInitialMode === 'video' ? '' : 'display:none' }}">
            @if($car?->exterior_video_path)
            <div style="background:#fafafb;border:1px solid var(--border-l);border-radius:10px;padding:12px;margin-bottom:12px;display:flex;gap:14px;align-items:flex-start;flex-wrap:wrap">
                <div style="flex:1;min-width:240px">
                    <div style="font-weight:600;font-size:13px;margin-bottom:6px">
                        <span style="display:inline-block;padding:3px 9px;border-radius:50px;font-size:11.5px;font-weight:700;color:{{ $extPill[0] }};background:{{ $extPill[1] }}">{{ $extPill[2] }}</span>
                    </div>
                    <div style="font-size:11.5px;color:var(--text-3);word-break:break-all;margin-bottom:8px">{{ $car->exterior_video_path }}</div>
                    @if($extStatus === 'failed' && $car->exterior_frames_error)
                    <div style="font-size:11px;color:#b91c1c;background:#fef2f2;border:1px solid #fecaca;border-radius:6px;padding:6px 8px;margin-bottom:8px">{{ $car->exterior_frames_error }}</div>
                    @endif
                    <label class="wz-inline-label" style="color:#b91c1c;font-size:12px"><input type="checkbox" name="remove_exterior_video" value="1"> Usuń film i wszystkie klatki przy zapisie</label>
                </div>
            </div>
            @endif
            <label class="wz-file-drop" id="wzExteriorVidDrop">
                <i data-lucide="film"></i>
                <div class="drop-title">Kliknij lub przeciągnij <strong>film dookoła auta</strong> (MP4, MOV, WebM — do 500 MB, wgrywa się od razu)</div>
                <input type="file" name="exterior_video_file" accept="video/mp4,video/webm,video/quicktime,video/x-msvideo,video/x-matroska">
            </label>
        </div>

        <div class="wz-360-panel" data-360-panel="pano" style="margin-top:16px;{{ $extInitialMode === 'pano' ? '' : 'display:none' }}">
            @if($car?->exteriorPano360Image)
            <div style="background:#fafafb;border:1px solid var(--border-l);border-radius:10px;padding:12px;margin-bottom:12px;display:flex;gap:14px;align-items:flex-start">
                <img src="{{ $car->exteriorPano360Image->url }}" alt="" style="width:200px;height:100px;object-fit:cover;border-radius:8px;background:#000">
                <div style="flex:1;min-width:0">
                    <div style="font-weight:600;font-size:13px;margin-bottom:4px"><i data-lucide="check-circle" style="width:14px;height:14px;color:#10b981;vertical-align:-2px"></i> Panorama zewnętrzna aktywna</div>
                    <div style="font-size:11.5px;color:var(--text-3);word-break:break-all;margin-bottom:8px">{{ $car->exteriorPano360Image->path }}</div>
                    <label class="wz-inline-label" style="color:#b91c1c;font-size:12px"><input type="checkbox" name="remove_pano360ext" value="1"> Usuń panoramę przy zapisie</label>
                </div>
            </div>
            @endif
            <label class="wz-file-drop" id="wzPano360ExtDrop">
                <i data-lucide="globe"></i>
                <div class="drop-title">Kliknij lub przeciągnij <strong>jedno</strong> zdjęcie panoramiczne zewnętrzne (max 15 MB)</div>
                <input type="file" name="pano360ext_image" accept="image/jpeg,image/png,image/webp">
            </label>
        </div>
    </div>

    {{-- Old standalone „Panorama 360° — zewnętrze (zapas)" section removed —
         pano360ext upload teraz wbudowany w wz-360-section above (exterior),
         pokazywany gdy admin wybierze radio „Panorama 360°". --}}


</div>

{{-- ╔══════════════════════════════════════════════════════════════╗
     ║  KROK 3 — Historia i dokumenty (dawne kroki 3, 4 i 5)           ║
     ╚══════════════════════════════════════════════════════════════╝ --}}
<div class="wz-step" data-step="3">

    <div class="wz-section">
        <div class="wz-section-header">
            <div>
                <div class="wz-section-title" style="font-size:22px">3. Historia pojazdu</div>
                <div class="wz-section-subtitle">Podaj dostępne informacje o historii pojazdu. Dane te będą widoczne w kafelku „Historia pojazdu" w ogłoszeniu.</div>
            </div>
        </div>

        <div class="wz-icon-rows">
            <div class="wz-icon-row">
                <div class="wz-icon-row-ico"><x-icon name="globe" size="20"/></div>
                <div class="wz-icon-row-label">Kraj pochodzenia <span class="wz-icon-row-label-info" title="Kraj, z którego pochodzi pojazd"><i data-lucide="info"></i></span></div>
                <select name="country_registration">
                    <option value="">— wybierz —</option>
                    @php $cur_country_registration = (string) old('country_registration', $car?->country_registration); $cur_country_registration = (string) (\App\Helpers\CarLabels::country($cur_country_registration) ?? $cur_country_registration); @endphp
                    @if($cur_country_registration !== '' && !in_array($cur_country_registration, ['Niemcy','Polska','Francja','Holandia','Belgia','Austria','Szwajcaria','Włochy','Szwecja','Dania','USA'], true))<option value="{{ $cur_country_registration }}" selected>{{ $cur_country_registration }}</option>@endif
                    @foreach(['Niemcy','Polska','Francja','Holandia','Belgia','Austria','Szwajcaria','Włochy','Szwecja','Dania','USA'] as $opt)
                    <option value="{{ $opt }}" {{ $cur_country_registration === (string) $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
            </div>
            <div class="wz-icon-row">
                <div class="wz-icon-row-ico"><x-icon name="users" size="20"/></div>
                <div class="wz-icon-row-label">Liczba właścicieli <span class="wz-icon-row-label-info" title="Liczba poprzednich właścicieli pojazdu"><i data-lucide="info"></i></span></div>
                <select name="previous_owners">
                    <option value="">— wybierz —</option>
                    @php $cur_previous_owners = (string) old('previous_owners', $car?->previous_owners); @endphp
                    @if($cur_previous_owners !== '' && !in_array($cur_previous_owners, ['1','2','3','4','5'], true))<option value="{{ $cur_previous_owners }}" selected>{{ $cur_previous_owners }}</option>@endif
                    @foreach(['1','2','3','4','5'] as $opt)
                    <option value="{{ $opt }}" {{ $cur_previous_owners === (string) $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
            </div>
            <div class="wz-icon-row">
                <div class="wz-icon-row-ico"><x-icon name="log-in" size="20"/></div>
                <div class="wz-icon-row-label">Importowany <span class="wz-icon-row-label-info" title="Czy pojazd został sprowadzony z zagranicy"><i data-lucide="info"></i></span></div>
                <select name="is_imported">
                    @php $curImp = old('is_imported', $car?->is_imported); @endphp
                    <option value="1" {{ $curImp !== null && $curImp !== '' && (int) $curImp === 1 ? 'selected' : '' }}>Tak</option>
                    <option value="0" {{ $curImp !== null && $curImp !== '' && (int) $curImp === 0 ? 'selected' : '' }}>Nie</option>
                </select>
            </div>
            <div class="wz-icon-row">
                <div class="wz-icon-row-ico"><x-icon name="key" size="20"/></div>
                <div class="wz-icon-row-label">Liczba kluczyków <span class="wz-icon-row-label-info" title="Liczba kluczyków dołączonych do pojazdu"><i data-lucide="info"></i></span></div>
                <select name="number_of_keys">
                    <option value="">— wybierz —</option>
                    @php $cur_number_of_keys = (string) old('number_of_keys', $car?->number_of_keys); @endphp
                    @if($cur_number_of_keys !== '' && !in_array($cur_number_of_keys, ['1','2','3'], true))<option value="{{ $cur_number_of_keys }}" selected>{{ $cur_number_of_keys }}</option>@endif
                    @foreach(['1','2','3'] as $opt)
                    <option value="{{ $opt }}" {{ $cur_number_of_keys === (string) $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="wz-info-banner">
            <div class="wz-info-banner-ico"><i data-lucide="info"></i></div>
            <p>Te informacje będą widoczne w kafelku <b>„Historia pojazdu"</b> w ogłoszeniu.</p>
        </div>
    </div>

    <div class="wz-section">
        <div class="wz-section-header">
            <div>
                <div class="wz-section-title" style="font-size:22px">4. Dokumenty i formalności</div>
                <div class="wz-section-subtitle">Te informacje będą widoczne w kafelku „Dokumenty i formalności” w ogłoszeniu.</div>
            </div>
        </div>

        <div class="wz-icon-rows">
            <div class="wz-icon-row">
                <div class="wz-icon-row-ico"><x-icon name="tabler:file-invoice" size="20"/></div>
                <div class="wz-icon-row-label">Forma sprzedaży <span class="wz-icon-row-label-info" title="Dokument sprzedaży pojazdu"><i data-lucide="info"></i></span></div>
                <select name="taxation">
                    <option value="">— wybierz —</option>
                    @php $cur_taxation = (string) old('taxation', $car?->taxation); @endphp
                    @if($cur_taxation !== '' && !in_array($cur_taxation, ['Faktura VAT-marża','Faktura VAT 23%','Umowa kupna-sprzedaży'], true))<option value="{{ $cur_taxation }}" selected>{{ $cur_taxation }}</option>@endif
                    @foreach(['Faktura VAT-marża','Faktura VAT 23%','Umowa kupna-sprzedaży'] as $opt)
                    <option value="{{ $opt }}" {{ $cur_taxation === (string) $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
            </div>
            <div class="wz-icon-row">
                <div class="wz-icon-row-ico"><x-icon name="tabler:file-percent" size="20"/></div>
                <div class="wz-icon-row-label">Kupujący nie płaci 2% PCC <span class="wz-icon-row-label-info" title="Stała informacja w każdym ogłoszeniu"><i data-lucide="info"></i></span></div>
                <div class="wz-icon-row-static">Tak — zawsze</div>
            </div>
            <div class="wz-icon-row">
                <div class="wz-icon-row-ico"><x-icon name="file-text" size="20"/></div>
                <div class="wz-icon-row-label">Przygotowany do rejestracji <span class="wz-icon-row-label-info" title="Stała informacja w każdym ogłoszeniu"><i data-lucide="info"></i></span></div>
                <div class="wz-icon-row-static">Tak — zawsze</div>
            </div>
            <div class="wz-icon-row">
                <div class="wz-icon-row-ico"><x-icon name="book-open" size="20"/></div>
                <div class="wz-icon-row-label">Książka serwisowa <span class="wz-icon-row-label-info" title="Stan książki serwisowej"><i data-lucide="info"></i></span></div>
                <select name="service_book_status">
                    <option value="">— wybierz —</option>
                    @php $cur_service_book_status = (string) old('service_book_status', $car?->service_book_status); $cur_service_book_status = (string) (\App\Helpers\CarLabels::status($cur_service_book_status) ?? $cur_service_book_status); @endphp
                    @if($cur_service_book_status !== '' && !in_array($cur_service_book_status, ['Dostępna','Częściowa','Elektroniczna','Brak'], true))<option value="{{ $cur_service_book_status }}" selected>{{ $cur_service_book_status }}</option>@endif
                    @foreach(['Dostępna','Częściowa','Elektroniczna','Brak'] as $opt)
                    <option value="{{ $opt }}" {{ $cur_service_book_status === (string) $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="wz-info-banner">
            <div class="wz-info-banner-ico"><i data-lucide="info"></i></div>
            <p>Te informacje będą widoczne w ogłoszeniu w kafelku <b>„Dokumenty i formalności”</b>.</p>
        </div>
    </div>

    <div class="wz-section">
        <div class="wz-section-header">
            <div>
                <div class="wz-section-title" style="font-size:22px">5. Serwis i przeglądy</div>
                <div class="wz-section-subtitle">Te informacje będą widoczne w kafelku „Serwis i przeglądy” w ogłoszeniu.</div>
            </div>
        </div>

        <div class="wz-icon-rows">
            <div class="wz-icon-row">
                <div class="wz-icon-row-ico"><x-icon name="calendar" size="20"/></div>
                <div class="wz-icon-row-label">Ostatni serwis <span class="wz-icon-row-label-info" title="Miesiąc i rok ostatniego serwisu"><i data-lucide="info"></i></span></div>
                <input type="text" name="last_service" value="{{ old('last_service',$car?->last_service) }}" placeholder="MM/RRRR">
            </div>
            <div class="wz-icon-row">
                <div class="wz-icon-row-ico"><x-icon name="gauge" size="20"/></div>
                <div class="wz-icon-row-label">Przebieg przy serwisie <span class="wz-icon-row-label-info" title="Stan licznika podczas ostatniego serwisu"><i data-lucide="info"></i></span></div>
                <div class="wz-icon-row-input">
                    <input type="text" inputmode="numeric" autocomplete="off" name="last_service_mileage" value="{{ old('last_service_mileage',$car?->last_service_mileage) }}" min="0" placeholder="np. 70 000">
                    <span class="wz-icon-row-input-suffix">km</span>
                </div>
            </div>
            <div class="wz-icon-row">
                <div class="wz-icon-row-ico"><x-icon name="calendar-check" size="20"/></div>
                <div class="wz-icon-row-label">Badanie techniczne <span class="wz-icon-row-label-info" title="Wyświetla się jako „TÜV · MM/RRRR”"><i data-lucide="info"></i></span></div>
                <input type="text" name="de_tech_valid_until" value="{{ old('de_tech_valid_until',$car?->de_tech_valid_until) }}" placeholder="MM/RRRR">
            </div>
            <div class="wz-icon-row">
                <div class="wz-icon-row-ico"><x-icon name="file-text" size="20"/></div>
                <div class="wz-icon-row-label">Dokumentacja serwisowa <span class="wz-icon-row-label-info" title="Czy pojazd ma dokumentację serwisową"><i data-lucide="info"></i></span></div>
                <select name="service_documentation">
                    <option value="">— wybierz —</option>
                    @php $cur_service_documentation = (string) old('service_documentation', $car?->service_documentation); @endphp
                    @if($cur_service_documentation !== '' && !in_array($cur_service_documentation, ['Tak','Nie'], true))<option value="{{ $cur_service_documentation }}" selected>{{ $cur_service_documentation }}</option>@endif
                    @foreach(['Tak','Nie'] as $opt)
                    <option value="{{ $opt }}" {{ $cur_service_documentation === (string) $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="wz-info-banner">
            <div class="wz-info-banner-ico"><i data-lucide="info"></i></div>
            <p>Te informacje będą widoczne w ogłoszeniu w kafelku <b>„Serwis i przeglądy”</b>.</p>
        </div>
    </div>

</div>

{{-- ╔══════════════════════════════════════════════════════════════╗
     ║  KROK 4 — Opis                                                  ║
     ╚══════════════════════════════════════════════════════════════╝ --}}
<div class="wz-step" data-step="4">
    <div class="wz-section">
        <div class="wz-section-header">
            <div class="wz-section-badge"><i data-lucide="file-text" style="width:16px;height:16px"></i></div>
            <div><div class="wz-section-title">O tym samochodzie</div><div class="wz-section-subtitle">Opis pokazuje się w ogłoszeniu w sekcji „O tym samochodzie”. Napisz kilka zdań: dla kogo jest to auto, w jakim jest stanie i co wyróżnia ten egzemplarz. Nowy akapit zaczynasz pustą linią.</div></div>
        </div>
        <div class="wz-field">
            <label for="wzDescription">Opis</label>
            <textarea name="description" id="wzDescription" rows="12" maxlength="5000" placeholder="np. Ford EcoSport 1.0 EcoBoost to kompaktowy SUV z benzynowym silnikiem…">{{ old('description', $car?->description) }}</textarea>
            <div class="v8-pod-polem"><span id="wzDescriptionCount">0</span> / 5000 znaków</div>
        </div>
        <script>
        (function () {
            const pole = document.getElementById('wzDescription'), licznik = document.getElementById('wzDescriptionCount');
            const odswiez = () => { licznik.textContent = pole.value.length; };
            pole.addEventListener('input', odswiez);
            odswiez();
        })();
        </script>
    </div>
</div>

{{-- ╔══════════════════════════════════════════════════════════════╗
     ║  KROK 5 — Wyposażenie                                           ║
     ╚══════════════════════════════════════════════════════════════╝ --}}
<div class="wz-step" data-step="5">
    {{-- Wyposażenie (projekt V8): najpierw pełna lista w kategoriach, potem 6 wyróżnionych pozycji z ikoną na górze sekcji w ogłoszeniu --}}
    @php
        $highlighted = old('highlighted_equipment', $car?->highlighted_equipment ?? []);
        $highlighted = is_array($highlighted) ? array_pad(array_slice($highlighted, 0, 6), 6, null) : array_fill(0, 6, null);
        $eqGrouped = \App\Helpers\EquipmentCatalog::optionsGrouped();
        $eqGroupLabels = \App\Helpers\EquipmentCatalog::HIGHLIGHT_GROUPS;
        $eqCatIcons = collect(\App\Helpers\EquipmentCatalog::CATEGORIES)->map(fn ($c) => $c['icon'])->all();
        // Dla JS: ikona (gotowy HTML z <x-icon>, bo część ikon to pliki SVG spoza Lucide) i wzorzec do „Zaproponuj 6”.
        $eqForJs = [];
        foreach (\App\Helpers\EquipmentCatalog::OPTIONS as $optKey => $opt) {
            $eqForJs[$optKey] = [
                'icon' => \Illuminate\Support\Facades\Blade::render('<x-icon :name="$n" size="22"/>', ['n' => $opt['icon']]),
                'find' => $opt['find'] ?? null,
            ];
        }
    @endphp
    <div class="wz-section">
        <div class="wz-section-header">
            <div class="wz-section-badge"><i data-lucide="list-checks" style="width:16px;height:16px"></i></div>
            <div style="flex:1"><div class="wz-section-title">Pełne wyposażenie <span class="v8-licznik" id="wzEqCount">0 pozycji</span></div><div class="wz-section-subtitle">Wklej listę z OTOMOTO albo ChatGPT do odpowiednich kategorii. Jedna pozycja w wierszu, tekst możesz dowolnie poprawić.</div></div>
            <span class="v8-opcjonalnie">Opcjonalnie</span>
        </div>
        <div class="v8-eq-siatka">
            @foreach($eqCategories as $key => $label)
            <div class="wz-field v8-eq-pole">
                <label for="eq_{{ $key }}"><x-icon :name="$eqCatIcons[$key] ?? 'list'" size="15"/> {{ $label }}</label>
                <textarea name="equipment[{{ $key }}]" id="eq_{{ $key }}" rows="5" placeholder="Wklej wyposażenie…">{{ $eqToText($equipment[$key] ?? []) }}</textarea>
            </div>
            @endforeach
        </div>
    </div>

    <div class="wz-section">
        <div class="wz-section-header">
            <div class="wz-section-badge"><i data-lucide="star" style="width:16px;height:16px"></i></div>
            <div style="flex:1"><div class="wz-section-title">Wyróżnione wyposażenie <span class="v8-licznik" id="wzEqHighlightCount">0 / 6</span></div><div class="wz-section-subtitle">Wybierz do 6 pozycji z gotowego katalogu ({{ count(\App\Helpers\EquipmentCatalog::OPTIONS) }} opcji). Każda ma swoją ikonę i pokaże się na górze sekcji Wyposażenie w ogłoszeniu. Wybór nie zależy od pełnej listy.</div></div>
        </div>
        <div class="v8-eq-akcje">
            <button type="button" class="v8-btn-obrys" id="wzEqSuggest"><i data-lucide="sparkles" style="width:15px;height:15px"></i> Zaproponuj 6 wyróżnionych elementów</button>
            <span class="v8-eq-status" id="wzEqSuggestStatus" role="status" aria-live="polite"></span>
        </div>
        <div class="v8-eq-sloty" id="wzEqSlots" data-eq='@json($eqForJs)' data-eq-order='@json(\App\Helpers\EquipmentCatalog::SUGGEST_ORDER)'>
            @for($i = 0; $i < 6; $i++)
            @php $currentKey = $highlighted[$i] ?? null; $currentOpt = $currentKey ? \App\Helpers\EquipmentCatalog::option($currentKey) : null; @endphp
            <div class="wz-field wz-eq-slot">
                <label for="wzEqSlot{{ $i }}">Slot {{ $i + 1 }}</label>
                <div class="v8-eq-slot-wiersz">
                    <div class="wz-eq-slot-preview {{ $currentOpt ? '' : 'pusty' }}">@if($currentOpt)<x-icon :name="$currentOpt['icon']" size="22"/>@else<i data-lucide="star" style="width:22px;height:22px"></i>@endif</div>
                    <select name="highlighted_equipment[]" id="wzEqSlot{{ $i }}" class="wz-eq-slot-select">
                        <option value="">— pusty —</option>
                        @foreach($eqGrouped as $groupKey => $groupOptions)
                            @if(!empty($groupOptions))
                            <optgroup label="{{ $eqGroupLabels[$groupKey] ?? $groupKey }}">
                                @foreach($groupOptions as $optKey => $opt)
                                <option value="{{ $optKey }}" @selected($currentKey === $optKey)>{{ $opt['label'] }}</option>
                                @endforeach
                            </optgroup>
                            @endif
                        @endforeach
                    </select>
                </div>
            </div>
            @endfor
        </div>
        <script>
        (function () {
            // Ikona przy slocie, liczniki i „Zaproponuj 6”: wzorce z EquipmentCatalog (pole find) sprawdzane na
            // znormalizowanych wierszach pełnego wyposażenia, kolejność jak w EquipmentCatalog::SUGGEST_ORDER.
            const root = document.getElementById('wzEqSlots');
            if (!root) return;
            const katalog = JSON.parse(root.dataset.eq || '{}');
            const kolejnosc = JSON.parse(root.dataset.eqOrder || '[]');
            const sloty = [...root.querySelectorAll('.wz-eq-slot-select')];
            const pola = [...document.querySelectorAll('textarea[id^="eq_"]')];
            const licznik = document.getElementById('wzEqCount');
            const licznikWyr = document.getElementById('wzEqHighlightCount');
            const status = document.getElementById('wzEqSuggestStatus');

            const normalizuj = t => t.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/ł/g, 'l').replace(/[^a-z0-9]+/g, ' ').trim();
            const wiersze = () => pola.flatMap(p => p.value.split('\n')).map(normalizuj).filter(Boolean);

            function pokazIkone(select) {
                const podglad = select.closest('.wz-eq-slot').querySelector('.wz-eq-slot-preview');
                const opcja = katalog[select.value];
                podglad.classList.toggle('pusty', !opcja);
                podglad.innerHTML = opcja ? opcja.icon : '<i data-lucide="star" style="width:22px;height:22px"></i>';
                if (window.lucide) window.lucide.createIcons();
            }
            function odswiezLiczniki() {
                const n = wiersze().length;
                licznik.textContent = n + (n === 1 ? ' pozycja' : (n % 10 >= 2 && n % 10 <= 4 && (n % 100 < 12 || n % 100 > 14) ? ' pozycje' : ' pozycji'));
                licznikWyr.textContent = sloty.filter(s => s.value).length + ' / 6';
            }
            function zaproponuj() {
                const lista = wiersze();
                const trafione = Object.keys(katalog).filter(k => {
                    if (!katalog[k].find) return false;
                    const wzor = new RegExp(katalog[k].find);
                    return lista.some(w => wzor.test(w));
                });
                if (!trafione.length) {
                    status.textContent = 'Najpierw wklej pełne wyposażenie powyżej, z niego dobiorę 6 pozycji.';
                    return;
                }
                const wybrane = [];
                kolejnosc.forEach(grupa => {
                    const klucz = grupa.find(k => trafione.includes(k));
                    if (klucz && wybrane.length < 6) wybrane.push(klucz);
                });
                trafione.forEach(k => { if (wybrane.length < 6 && !wybrane.includes(k)) wybrane.push(k); });
                sloty.forEach((s, i) => { s.value = wybrane[i] || ''; pokazIkone(s); });
                odswiezLiczniki();
                status.textContent = wybrane.length === 6
                    ? 'Dobrałem 6 pozycji z wyposażenia. Możesz je zmienić.'
                    : 'Dobrałem ' + wybrane.length + ' z wyposażenia, resztę wybierz z listy.';
                sloty[0].dispatchEvent(new Event('change', { bubbles: true }));
            }

            root.addEventListener('change', e => { if (e.target.matches('.wz-eq-slot-select')) { pokazIkone(e.target); odswiezLiczniki(); } });
            pola.forEach(p => p.addEventListener('input', odswiezLiczniki));
            document.getElementById('wzEqSuggest').addEventListener('click', zaproponuj);
            odswiezLiczniki();
        })();
        </script>
    </div>
</div>

{{-- ╔══════════════════════════════════════════════════════════════╗
     ║  KROK 6 — Stan techniczny                                       ║
     ╚══════════════════════════════════════════════════════════════╝ --}}
<div class="wz-step" data-step="6">
    <div class="wz-section">
        <div class="wz-section-header">
            <div class="wz-section-badge"><i data-lucide="wrench" style="width:16px;height:16px"></i></div>
            <div><div class="wz-section-title">Stan techniczny</div><div class="wz-section-subtitle">Wybierz status każdego z elementów. Opcjonalna notatka pojawi się przy żółtym lub czerwonym statusie.</div></div>
        </div>
        @php
            // Pre-resolve every row through the same helper the public view uses
            // so legacy free-text saves (e.g. "Sprawny") preload as the correct status.
            $resolved = [];
            foreach ($techCategories as $tcKey => $tcLabel) {
                $resolved[$tcKey] = \App\Helpers\CarLabels::techStatus($technicalConditions[$tcKey] ?? null);
            }
        @endphp
        @foreach($techCategories as $key => $label)
        @php $row = $resolved[$key]; @endphp
        <div class="wz-tech-row">
            <div class="wz-tech-row-head">
                <span class="wz-tech-row-label">{{ $label }}</span>
                <span class="wz-tech-status">
                    <label>
                        <input type="radio" name="technical_conditions[{{ $key }}][status]" value="ok" {{ $row['status'] === 'ok' ? 'checked' : '' }}>
                        <span class="pill ok"><span class="dot ok"></span>Bez zarzutu</span>
                    </label>
                    <label>
                        <input type="radio" name="technical_conditions[{{ $key }}][status]" value="attention" {{ $row['status'] === 'attention' ? 'checked' : '' }}>
                        <span class="pill attention"><span class="dot attention"></span>Wymaga uwagi</span>
                    </label>
                    <label>
                        <input type="radio" name="technical_conditions[{{ $key }}][status]" value="bad" {{ $row['status'] === 'bad' ? 'checked' : '' }}>
                        <span class="pill bad"><span class="dot bad"></span>Nieprawidłowość</span>
                    </label>
                </span>
            </div>
            <input type="text" class="wz-tech-note" name="technical_conditions[{{ $key }}][note]" value="{{ $row['note'] ?? '' }}" maxlength="500" placeholder="Opcjonalna notatka (np. lekki stuk z lewej strony)">
        </div>
        @endforeach
    </div>
</div>

{{-- ╔══════════════════════════════════════════════════════════════╗
     ║  KROK 7 — Pomiary lakieru (CertiCheck)                          ║
     ╚══════════════════════════════════════════════════════════════╝ --}}
<div class="wz-step" data-step="7" data-certicheck-only="1">
    <div class="wz-section">
        <div class="wz-section-header">
            <div class="wz-section-badge"><i data-lucide="paintbrush" style="width:16px;height:16px"></i></div>
            <div><div class="wz-section-title">Pomiary grubości lakieru</div><div class="wz-section-subtitle">Wartości w µm — norma fabryczna: 90–150 µm <span style="background:rgba(0,102,255,.1);color:var(--blue);padding:2px 8px;border-radius:4px;font-size:10.5px;font-weight:700;letter-spacing:.4px;margin-left:6px">CERTICHECK</span></div></div>
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:16px;margin-bottom:16px;font-size:11px;font-weight:600">
            <span style="display:flex;align-items:center;gap:6px"><span style="width:12px;height:12px;border-radius:3px;background:#10b981"></span> Fabryczny (90–150 µm)</span>
            <span style="display:flex;align-items:center;gap:6px"><span style="width:12px;height:12px;border-radius:3px;background:#f59e0b"></span> Lakierowany (150–300 µm)</span>
            <span style="display:flex;align-items:center;gap:6px"><span style="width:12px;height:12px;border-radius:3px;background:#ef4444"></span> Naprawa (>300 µm)</span>
        </div>
        @php
        $paintPanels = ['Maska','Błotnik przedni lewy','Błotnik przedni prawy','Drzwi przednie lewe','Drzwi przednie prawe','Drzwi tylne lewe','Drzwi tylne prawe','Klapa bagażnika','Dach','Próg lewy','Próg prawy','Zderzak przedni','Zderzak tylny'];
        @endphp
        <div class="wz-grid-3">
            @foreach($paintPanels as $pi => $panel)
            @php
                $pmRaw = $paintMeasurements[$pi] ?? null;
                $pmVal = $pmValue($pmRaw);                  // safe for nested array OR plain scalar
                $pmAreaVal = $pmArea($pmRaw, $panel);      // prefer stored area label, fall back to panel name
            @endphp
            <div class="wz-field" style="margin-bottom:10px">
                <label style="display:flex;align-items:center;gap:6px">
                    <span style="width:8px;height:8px;border-radius:50%;background:{{ is_numeric($pmVal) ? ((int)$pmVal <= 150 ? '#10b981' : ((int)$pmVal <= 300 ? '#f59e0b' : '#ef4444')) : '#d1d5db' }}"></span>
                    {{ $panel }}
                </label>
                <input type="hidden" name="paint_measurements[{{ $pi }}][area]" value="{{ $pmAreaVal }}">
                <input type="number" name="paint_measurements[{{ $pi }}][value]" value="{{ $pmVal }}" min="0" max="2000" step="1" placeholder="µm" oninput="wzPaintColor(this)">
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ╔══════════════════════════════════════════════════════════════╗
     ║  KROK 8 — Koła i opony (CertiCheck)                             ║
     ╚══════════════════════════════════════════════════════════════╝ --}}
<div class="wz-step" data-step="8" data-certicheck-only="1">
    <div class="wz-section">
        <div class="wz-section-header">
            <div class="wz-section-badge"><i data-lucide="circle-dot" style="width:16px;height:16px"></i></div>
            <div><div class="wz-section-title">Opony i bieżnik</div><div class="wz-section-subtitle">Dodaj zestawy opon z informacją o stanie <span style="background:rgba(0,102,255,.1);color:var(--blue);padding:2px 8px;border-radius:4px;font-size:10.5px;font-weight:700;letter-spacing:.4px;margin-left:6px">CERTICHECK</span></div></div>
        </div>
        <div id="wzTireSetsList">
            @forelse($existingTireSets as $ti => $ts)
            <div class="repeater-item" data-idx="{{ $ti }}" style="background:#fafafb;border:1px solid var(--border-l);border-radius:10px;padding:14px;margin-bottom:12px">
                <div class="wz-grid-3" style="margin-bottom:10px">
                    <div class="wz-field"><label>Numer zestawu</label><input type="number" name="tire_sets[{{ $ti }}][set_number]" value="{{ $ts->set_number ?? $ti+1 }}" min="1"></div>
                    <div class="wz-field"><label>Typ opon</label><input type="text" name="tire_sets[{{ $ti }}][tire_type]" value="{{ $ts->tire_type }}" placeholder="Letnie / Zimowe / Całoroczne"></div>
                    <div class="wz-field"><label>Felgi</label><input type="text" name="tire_sets[{{ $ti }}][rim]" value="{{ $ts->rim }}" placeholder="Aluminiowe 18''"></div>
                </div>
                <div class="wz-grid-2" style="margin-bottom:10px">
                    <div class="wz-field"><label>Uwagi</label><input type="text" name="tire_sets[{{ $ti }}][notes]" value="{{ $ts->notes }}"></div>
                    <div style="display:flex;align-items:center;gap:10px;padding-top:20px">
                        <label class="wz-inline-label"><input type="hidden" name="tire_sets[{{ $ti }}][is_mounted]" value="0"><input type="checkbox" name="tire_sets[{{ $ti }}][is_mounted]" value="1" {{ $ts->is_mounted?'checked':'' }}> Obecnie zamontowane</label>
                    </div>
                </div>
                <div style="font-size:12px;font-weight:700;color:var(--text-2);margin-bottom:8px;text-transform:uppercase;letter-spacing:.3px">Bieżnik poszczególnych kół</div>
                <div class="wz-grid-4">
                    @foreach(['front_left'=>'Przód L','front_right'=>'Przód P','rear_left'=>'Tył L','rear_right'=>'Tył P'] as $pos => $posLabel)
                    @php $tire = $ts->tires->firstWhere('position',$pos); @endphp
                    <div class="wz-field">
                        <label>{{ $posLabel }}</label>
                        <input type="hidden" name="tire_sets[{{ $ti }}][tires][{{ $pos }}][position]" value="{{ $pos }}">
                        <input type="text" name="tire_sets[{{ $ti }}][tires][{{ $pos }}][tread_depth]" value="{{ $tire?->tread_depth }}" placeholder="mm" style="margin-bottom:6px">
                        <input type="text" name="tire_sets[{{ $ti }}][tires][{{ $pos }}][condition]" value="{{ is_array($tire?->condition) ? implode(', ', $tire->condition) : $tire?->condition }}" placeholder="Stan">
                    </div>
                    @endforeach
                </div>
            </div>
            @empty
            <div class="repeater-item" data-idx="0" style="background:#fafafb;border:1px solid var(--border-l);border-radius:10px;padding:14px;margin-bottom:12px">
                <div class="wz-grid-3" style="margin-bottom:10px">
                    <div class="wz-field"><label>Numer zestawu</label><input type="number" name="tire_sets[0][set_number]" value="1" min="1"></div>
                    <div class="wz-field"><label>Typ opon</label><input type="text" name="tire_sets[0][tire_type]" placeholder="Letnie / Zimowe / Całoroczne"></div>
                    <div class="wz-field"><label>Felgi</label><input type="text" name="tire_sets[0][rim]" placeholder="Aluminiowe 18''"></div>
                </div>
                <div class="wz-grid-2" style="margin-bottom:10px">
                    <div class="wz-field"><label>Uwagi</label><input type="text" name="tire_sets[0][notes]"></div>
                    <div style="display:flex;align-items:center;gap:10px;padding-top:20px">
                        <label class="wz-inline-label"><input type="hidden" name="tire_sets[0][is_mounted]" value="0"><input type="checkbox" name="tire_sets[0][is_mounted]" value="1" checked> Obecnie zamontowane</label>
                    </div>
                </div>
                <div style="font-size:12px;font-weight:700;color:var(--text-2);margin-bottom:8px;text-transform:uppercase;letter-spacing:.3px">Bieżnik poszczególnych kół</div>
                <div class="wz-grid-4">
                    @foreach(['front_left'=>'Przód L','front_right'=>'Przód P','rear_left'=>'Tył L','rear_right'=>'Tył P'] as $pos => $posLabel)
                    <div class="wz-field">
                        <label>{{ $posLabel }}</label>
                        <input type="hidden" name="tire_sets[0][tires][{{ $pos }}][position]" value="{{ $pos }}">
                        <input type="text" name="tire_sets[0][tires][{{ $pos }}][tread_depth]" placeholder="mm" style="margin-bottom:6px">
                        <input type="text" name="tire_sets[0][tires][{{ $pos }}][condition]" placeholder="Stan">
                    </div>
                    @endforeach
                </div>
            </div>
            @endforelse
        </div>
        <button type="button" class="btn btn-outline" onclick="wzAddTireSet()" style="margin-top:8px"><i data-lucide="plus" style="width:14px;height:14px"></i> Dodaj zestaw opon</button>
    </div>
</div>

{{-- ╔══════════════════════════════════════════════════════════════╗
     ║  KROK 9 — Ślady użytkowania (CertiCheck)                        ║
     ╚══════════════════════════════════════════════════════════════╝ --}}
<div class="wz-step" data-step="9" data-certicheck-only="1">
    <div class="wz-section">
        <div class="wz-section-header">
            <div>
                <div class="wz-section-title" style="font-size:22px">Stan wizualny i ślady użytkowania</div>
                <div class="wz-section-subtitle">Kliknij na pojeździe, aby dodać oznaczenie. Po zaznaczeniu punkt pojawi się po prawej stronie, gdzie można dodać zdjęcie.</div>
            </div>
        </div>

        {{-- Type chip selector (3 fixed types) — sits ABOVE the diagram per
             the reference. Same DB enum values as before (damage / accident
             / repaired) so the public car page + brochure still render
             unchanged; only the labels in the wizard moved to the new
             "Ślad użytkowania / Widoczna niedoskonałość / Element po
             naprawie" trio. --}}
        <div class="wz-dmg-chip-row">
            <button type="button" class="wz-dmg-chip active" data-dtype="damage">
                <span class="wz-dmg-chip-glyph dot" style="background:#facc15"></span>
                Ślad użytkowania
            </button>
            <button type="button" class="wz-dmg-chip" data-dtype="accident">
                <span class="wz-dmg-chip-glyph"><svg width="16" height="16" viewBox="0 0 24 24" fill="#f97316" stroke="none"><path d="M12 2L2 22h20L12 2z"/></svg></span>
                Widoczna niedoskonałość
            </button>
            <button type="button" class="wz-dmg-chip" data-dtype="repaired">
                <span class="wz-dmg-chip-glyph"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#475569" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.77 3.77z"/></svg></span>
                Element po naprawie
            </button>
        </div>

        {{-- Two-column body: car diagram (top-down view only) | added markers
             list. The position_view input is kept and hardcoded to "top"
             so the existing CarController syncRelations() / public-page
             render path doesn't need to change. --}}
        <div class="wz-dmg-grid">
            {{-- LEFT: top-down car diagram --}}
            <div class="wz-car-diagram" id="wzCarDiagram">
                <div id="wzSvgStage">
                    <div class="wz-svg-view active" data-view="top">
                        @php
                            $bodyTypeMap = [
                                'sedan' => 'sedan', 'suv' => 'suv', 'coupé' => 'coupe', 'coupe' => 'coupe',
                                'bus' => 'van', 'van' => 'van', 'minivan' => 'van', 'dostawczy' => 'van', 'kombi' => 'kombi', 'hatchback' => 'hatchback',
                                'kabriolet' => 'sedan', 'cabriolet' => 'sedan', 'pickup' => 'suv',
                            ];
                            $btKey = strtolower(old('body_type', $car?->body_type ?? 'sedan'));
                            $topImg = $bodyTypeMap[$btKey] ?? 'sedan';
                        @endphp
                        <img id="wzDamageTopImg" src="/img/body-types-top/{{ $topImg }}.png" alt="Schemat pojazdu" draggable="false">
                    </div>
                </div>
                <div id="wzDiagramMarkers"></div>
                <div class="wz-car-diagram-hint">
                    <i data-lucide="mouse-pointer-click" style="width:14px;height:14px"></i>
                    Kliknij na pojeździe,<br>aby dodać znacznik
                </div>
            </div>

            {{-- RIGHT: list of added markers --}}
            <div class="wz-dmg-side">
                <div class="wz-dmg-side-head">
                    <span class="wz-dmg-side-title">Dodane oznaczenia</span>
                    <span class="wz-dmg-side-count" id="wzDmgCount">0</span>
                </div>
                <div id="wzDamageList" class="wz-dmg-list">
                    @foreach($existingDamages as $i => $dmg)
                    @php
                        $dmgType = $dmg->type ?? 'damage';
                        $typeLabel = $dmgType === 'accident' ? 'Widoczna niedoskonałość'
                                   : ($dmgType === 'repaired' ? 'Element po naprawie' : 'Ślad użytkowania');
                        // R2-aware accessors only — never asset('storage/...').
                        $existingPhoto = null;
                        if ($dmg->image_url) {
                            $existingPhoto = $dmg->image_url;
                        } elseif ($dp = $dmg->photos?->first()) {
                            $existingPhoto = $dp->url;
                        }
                    @endphp
                    <div class="wz-dmg-item" data-idx="{{ $i }}" data-dtype="{{ $dmgType }}">
                        <input type="hidden" name="damages[{{ $i }}][id]" value="{{ $dmg->id }}">
                        <input type="hidden" name="damages[{{ $i }}][type]" value="{{ $dmgType }}" class="wz-dtype-input">
                        <input type="hidden" name="damages[{{ $i }}][area]" value="{{ $dmg->area ?: $typeLabel }}" class="wz-area-input">
                        <input type="hidden" name="damages[{{ $i }}][position_x]" value="{{ $dmg->position_x ?? 50 }}" class="wz-pos-x">
                        <input type="hidden" name="damages[{{ $i }}][position_y]" value="{{ $dmg->position_y ?? 50 }}" class="wz-pos-y">
                        <input type="hidden" name="damages[{{ $i }}][position_view]" value="top" class="wz-pos-view">
                        <div class="wz-dmg-item-head">
                            <span class="wz-dmg-item-glyph type-{{ $dmgType }}"></span>
                            <span class="wz-dmg-item-label">{{ $typeLabel }}</span>
                            <button type="button" class="wz-dmg-item-x" onclick="wzRemoveDamage(this)" aria-label="Usuń"><i data-lucide="x"></i></button>
                        </div>
                        <div class="wz-dmg-item-photo">
                            @if($existingPhoto)
                            <div class="wz-dmg-item-thumb">
                                <img src="{{ $existingPhoto }}" alt="">
                                <label class="wz-dmg-item-thumb-x" title="Usuń zdjęcie">
                                    <input type="checkbox" name="damages[{{ $i }}][remove_image]" value="1" onchange="this.closest('.wz-dmg-item-thumb').style.opacity=this.checked?'.3':'1'">✕
                                </label>
                            </div>
                            @endif
                            <label class="wz-dmg-photo-btn" title="Dodaj zdjęcie">
                                <i data-lucide="camera"></i>
                                <input type="file" name="damages[{{ $i }}][images][]" accept="image/*" style="display:none" onchange="wzPreviewDmgImages(this)">
                            </label>
                        </div>
                    </div>
                    @endforeach
                </div>
                <p id="wzDmgEmpty" class="wz-dmg-empty">Brak oznaczeń. Wybierz typ powyżej i kliknij na pojeździe.</p>
            </div>
        </div>
    </div>
</div>

{{-- ╔══════════════════════════════════════════════════════════════╗
     ║  KROK 10 — SEO i publikacja                                      ║
     ╚══════════════════════════════════════════════════════════════╝ --}}
<div class="wz-step" data-step="10">
    <div class="wz-section">
        <div class="wz-section-header">
            <div class="wz-section-badge"><i data-lucide="search" style="width:16px;height:16px"></i></div>
            <div><div class="wz-section-title">SEO i optymalizacja</div><div class="wz-section-subtitle">Dostosuj jak ogłoszenie wyświetla się w Google</div></div>
        </div>

        {{-- Focus keyword --}}
        <div class="wz-field" style="margin-bottom:18px">
            <label>Focus keyword</label>
            <input type="text" name="focus_keyword" id="wzFocusKw" value="{{ old('focus_keyword',$car?->focus_keyword) }}" placeholder="np. Audi A4 TFSI Quattro" oninput="wzSeoAnalyze()">
        </div>

        {{-- Meta title --}}
        <div class="wz-field" style="margin-bottom:18px">
            <label>Meta title</label>
            <input type="text" name="meta_title" id="wzMetaTitle" value="{{ old('meta_title',$car?->meta_title) }}" maxlength="70" placeholder="Tytuł strony w wynikach Google (max 70 znaków)" oninput="wzSeoAnalyze()">
            <div style="display:flex;align-items:center;gap:8px;margin-top:6px">
                <div style="flex:1;height:4px;background:#e5e7eb;border-radius:2px;overflow:hidden"><div id="wzMetaTitleBar" style="height:100%;width:0%;border-radius:2px;transition:all .3s"></div></div>
                <span id="wzMetaTitleCount" style="font-size:11px;font-weight:600;color:var(--text-3);white-space:nowrap">0 / 70 znaków</span>
            </div>
        </div>

        {{-- Meta description --}}
        <div class="wz-field" style="margin-bottom:18px">
            <label>Meta description</label>
            <textarea name="meta_description" id="wzMetaDesc" maxlength="160" rows="3" style="min-height:60px" placeholder="Opis strony w wynikach Google (max 160 znaków)" oninput="wzSeoAnalyze()">{{ old('meta_description',$car?->meta_description) }}</textarea>
            <div style="display:flex;align-items:center;gap:8px;margin-top:6px">
                <div style="flex:1;height:4px;background:#e5e7eb;border-radius:2px;overflow:hidden"><div id="wzMetaDescBar" style="height:100%;width:0%;border-radius:2px;transition:all .3s"></div></div>
                <span id="wzMetaDescCount" style="font-size:11px;font-weight:600;color:var(--text-3);white-space:nowrap">0 / 160 znaków</span>
            </div>
        </div>

        {{-- Google SERP Preview --}}
        <div style="margin-bottom:20px">
            <label style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:var(--text-3);margin-bottom:8px;display:block">Podgląd w Google</label>
            <div style="background:#fff;border:1px solid var(--border-l);border-radius:12px;padding:16px 20px;font-family:Arial,sans-serif">
                <div id="wzSerpTitle" style="font-size:18px;color:#1a0dab;font-weight:400;line-height:1.3;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ old('meta_title',$car?->meta_title) ?: 'Tytuł strony' }}</div>
                <div id="wzSerpUrl" style="font-size:13px;color:#006621;margin:3px 0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">certicars.pl/samochody/{{ $car?->slug ?? 'url-slug' }}</div>
                <div id="wzSerpDesc" style="font-size:13px;color:#545454;line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">{{ old('meta_description',$car?->meta_description) ?: 'Opis strony w wynikach wyszukiwania...' }}</div>
            </div>
        </div>

        {{-- SEO Analysis (Yoast-style) --}}
        <div style="margin-bottom:18px">
            <label style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:var(--text-3);margin-bottom:10px;display:flex;align-items:center;gap:6px">
                <span id="wzSeoScoreDot" style="width:10px;height:10px;border-radius:50%;background:#e5e7eb"></span>
                Analiza SEO
            </label>
            <div id="wzSeoChecks" style="display:flex;flex-direction:column;gap:6px">
                {{-- JS fills this --}}
            </div>
        </div>

        {{-- URL + noindex --}}
        <div class="wz-grid-2">
            <div class="wz-field">
                <label>URL (slug)</label>
                <input type="text" value="{{ $car?->slug ?? '— generowany automatycznie —' }}" disabled readonly>
            </div>
            <div style="display:flex;align-items:center;gap:10px;padding-top:20px">
                <label class="wz-inline-label">
                    <input type="hidden" name="noindex" value="0">
                    <input type="checkbox" name="noindex" value="1" {{ old('noindex',$car?->noindex)?'checked':'' }}>
                    Noindex — ukryj w Google
                </label>
            </div>
        </div>
    </div>
    <div class="wz-section">
        <div class="wz-section-header">
            <div class="wz-section-badge" style="background:#10b981"><i data-lucide="rocket" style="width:16px;height:16px"></i></div>
            <div><div class="wz-section-title">Publikacja</div><div class="wz-section-subtitle">Sprawdź dane i opublikuj ogłoszenie</div></div>
        </div>
        <div style="padding:18px 20px;background:var(--bg);border-radius:10px;border:1px solid var(--border-l);text-align:center">
            <i data-lucide="check-circle-2" style="width:40px;height:40px;color:#10b981;margin-bottom:10px"></i>
            <div style="font-size:15px;font-weight:700;margin-bottom:4px">Gotowe do publikacji</div>
            <div style="font-size:13px;color:var(--text-3);margin-bottom:16px">Sprawdź podgląd po prawej stronie i kliknij "Zapisz" lub zmień status na "Aktywne" w panelu obok.</div>
            <button type="submit" class="btn btn-blue" style="padding:13px 28px"><i data-lucide="send" style="width:15px;height:15px"></i> Opublikuj ogłoszenie</button>
        </div>
    </div>
</div>

</div>{{-- /wz-layout --}}



{{-- ============================================================
     JAVASCRIPT
     ============================================================ --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
<script>
(function(){
    'use strict';

    // ===================================================================
    //  STEP NAVIGATION — bridges with layout wizard.blade.php
    // ===================================================================
    let currentStep = 1;
    const totalSteps = 10;

    function showStep(n) {
        n = Math.max(1, Math.min(totalSteps, +n));
        document.querySelectorAll('.wz-step[data-step]').forEach(s => {
            s.classList.toggle('active', +s.dataset.step === n);
        });
        document.querySelectorAll('.wz-completion-item').forEach(ci => {
            ci.classList.toggle('active', +ci.dataset.gotoStep === n);
        });
        currentStep = n;
        document.getElementById('wizCenter')?.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Listen to layout's step-changed event
    window.addEventListener('wizard:step-changed', e => {
        showStep(e.detail.step);
    });

    // Expose for direct calls
    window.wzGoToStep = function(n) {
        if (typeof goToStep === 'function') goToStep(n); // layout's goToStep
        showStep(n);
    };

    // Sidebar completion items click — call layout's goToStep
    document.querySelectorAll('.wz-completion-item[data-goto-step]').forEach(ci => {
        ci.addEventListener('click', () => {
            const n = +ci.dataset.gotoStep;
            if (typeof goToStep === 'function') goToStep(n);
            else showStep(n);
        });
    });


    // Step nav button clicks (from step-nav bar in parent page)
    document.addEventListener('click', e => {
        const navBtn = e.target.closest('[data-wz-nav]');
        if (navBtn) goToStep(navBtn.dataset.wzNav);
    });


    // ===================================================================
    //  TOGGLE SWITCHES
    // ===================================================================
    document.querySelectorAll('[data-toggle]').forEach(toggle => {
        const cb = toggle.querySelector('input[type="checkbox"]');
        if (!cb) return;
        toggle.addEventListener('click', e => {
            // Don't toggle when clicking the select inside GetHelp
            if (e.target.tagName === 'SELECT' || e.target.closest('select')) return;
            cb.checked = !cb.checked;
            toggle.classList.toggle('active', cb.checked);
            updatePreview();
        });
    });


    // ===================================================================
    //  LIVE PREVIEW UPDATES
    // ===================================================================
    const $ = s => document.querySelector(s);
    const $v = s => { const el = $(s); return el ? el.value.trim() : ''; };

    function getBrandName() {
        const sel = $('#wzBrandSelect');
        if (!sel || !sel.value) return '';
        return sel.options[sel.selectedIndex]?.textContent?.trim() || '';
    }

    function formatNumber(n) {
        if (!n) return '';
        return (+n).toLocaleString('pl-PL');
    }

    function updatePreview() {
        const brand = getBrandName();
        const model = $v('[name="model"]');
        const power = $v('[name="power_hp"]');
        const fuel  = $v('[name="fuel_type"]');
        const trans = $v('[name="transmission"]');
        const reg   = $v('[name="first_registration"]');
        const km    = $v('[name="mileage"]');
        const price = $v('[name="price"]');
        const curr  = $v('[name="currency"]') || 'PLN';
        const engineVersion    = $v('[name="engine_version"]');
        const equipmentVersion = $v('[name="equipment_version"]');

        // Tytuł: Marka + Model + Wersja wyposażenia + Silnik
        let parts = [brand, model, equipmentVersion, engineVersion];
        const title = parts.filter(Boolean).join(' ');
        const titleEl = $('#wzAutoTitle');
        const prevTitleEl = $('#wzPreviewTitle');
        if (titleEl) titleEl.textContent = title || 'Tytuł wygeneruje się automatycznie';
        if (prevTitleEl) prevTitleEl.textContent = title || 'Tytuł ogłoszenia';

        // Specs
        const setSpec = (id, val) => {
            const el = document.getElementById(id);
            if (el) el.querySelector('span').textContent = val || '—';
        };
        setSpec('wzPrevEngine', power ? power + ' KM' : '');
        setSpec('wzPrevFuel', fuel);
        setSpec('wzPrevTransmission', trans);
        setSpec('wzPrevYear', reg);
        setSpec('wzPrevMileage', km ? formatNumber(km) + ' km' : '');

        // Price
        const priceValEl = $('#wzPrevPriceVal');
        const currEl = $('#wzPrevCurrency');
        if (priceValEl) priceValEl.textContent = price ? formatNumber(price) : '—';
        if (currEl) currEl.textContent = curr;

        // Badges
        const toggleBadge = (id, name) => {
            const el = document.getElementById(id);
            const cb = document.querySelector(`input[name="${name}"][type="checkbox"]`);
            if (el && cb) el.classList.toggle('visible', cb.checked);
        };
        toggleBadge('wzBadgeCerticheck', 'has_certicheck');
        toggleBadge('wzBadgeAvailable', 'available_now');
        toggleBadge('wzBadgeDelivery', 'home_delivery');
        toggleBadge('wzBadgeGethelp', 'has_gethelp');

        // Step completion dots
        checkStepCompletion();
    }

    function checkStepCompletion() {
        const checks = {
            1: ['brand_id', 'model'],
            2: [], // images — check count
            3: ['previous_owners'],
        };
        for (let step = 1; step <= totalSteps; step++) {
            const fields = checks[step] || [];
            let done = false;
            if (fields.length) {
                done = fields.every(n => {
                    const el = document.querySelector(`[name="${n}"]`);
                    return el && el.value && el.value.trim() !== '';
                });
            }
            const ci = document.querySelector(`.wz-completion-item[data-goto-step="${step}"]`);
            if (ci) ci.classList.toggle('done', done);
        }
    }

    // Listen to all inputs for live preview
    document.addEventListener('input', e => {
        if (e.target.closest('.wz-layout')) updatePreview();
    });
    document.addEventListener('change', e => {
        if (e.target.closest('.wz-layout')) updatePreview();
    });

    // Initial update
    setTimeout(updatePreview, 100);


    // ===================================================================
    //  STANDARD OGŁOSZENIA PICKER
    //  Two big radio cards (Zwykłe / CertiCheck) at top of Step 1 wired
    //  to the hidden has_certicheck input. Adds/removes the html-level
    //  `.wz-no-certicheck` class so all `data-certicheck-only` elements
    //  (sidebar steps, media sections, paint/tire steps) collapse for
    //  the standard listing variant.
    // ===================================================================
    (function(){
        const root  = document.documentElement;
        const input = document.getElementById('wzHasCertiCheckInput');
        const cards = document.querySelectorAll('.wz-std-card');
        if (!input || !cards.length) return;

        function apply(isCC){
            input.value = isCC ? '1' : '0';
            cards.forEach(c => c.classList.toggle('active', c.dataset.std === (isCC ? 'certicheck' : 'standard')));
            root.classList.toggle('wz-no-certicheck', !isCC);
            // Keep the live preview's badges in sync.
            if (typeof updatePreview === 'function') updatePreview();
        }

        cards.forEach(card => {
            card.addEventListener('click', e => {
                e.preventDefault();
                apply(card.dataset.std === 'certicheck');
            });
        });

        // Initial sync with the value injected by the server.
        apply(input.value === '1');
    })();

    // ===================================================================
    //  360° SECTION — Film vs Panorama toggle
    //  Każda sekcja .wz-360-section (interior + exterior) ma dwa
    //  wzajemnie wykluczające panele. Klik na .wz-360-toggle-card →
    //  pokaż odpowiedni panel, ukryj drugi, wyczyść file input ukrytego
    //  panelu (admin nie wgra nieświadomie obu źródeł).
    // ===================================================================
    (function(){
        document.querySelectorAll('.wz-360-section').forEach(function(section){
            const cards  = section.querySelectorAll('.wz-360-toggle-card');
            const panels = section.querySelectorAll('.wz-360-panel');
            if (!cards.length || !panels.length) return;

            function apply(mode){
                cards.forEach(function(c){
                    const isActive = c.dataset['360Mode'] === mode;
                    c.classList.toggle('active', isActive);
                    const radio = c.querySelector('input[type="radio"]');
                    if (radio) radio.checked = isActive;
                });
                panels.forEach(function(p){
                    const isVisible = p.dataset['360Panel'] === mode;
                    p.style.display = isVisible ? '' : 'none';
                    if (!isVisible) {
                        // Wyczyść file input ukrytego panelu — admin nie
                        // wyśle pliku ze schowanej sekcji.
                        p.querySelectorAll('input[type="file"]').forEach(function(f){ f.value = ''; });
                    }
                });
            }

            cards.forEach(function(card){
                card.addEventListener('click', function(e){
                    // Label wraps a radio — kliknięcie naturalnie zaznacza,
                    // ale chcemy też bouncec sync paneli, więc preventDefault
                    // i ręcznie apply.
                    e.preventDefault();
                    apply(card.dataset['360Mode']);
                });
            });
        });
    })();

    // ===================================================================
    //  INLINE BRAND CREATION
    // ===================================================================
    (function(){
        const toggle = document.getElementById('wzBrandAddToggle');
        const row    = document.getElementById('wzBrandAddRow');
        const input  = document.getElementById('wzBrandAddName');
        const submit = document.getElementById('wzBrandAddSubmit');
        const cancel = document.getElementById('wzBrandAddCancel');
        const errBox = document.getElementById('wzBrandAddError');
        const select = document.getElementById('wzBrandSelect');
        if (!toggle || !row || !select) return;

        const csrf = document.querySelector('meta[name="csrf-token"]')?.content
                  || document.querySelector('input[name="_token"]')?.value;

        function showError(msg){ errBox.textContent = msg; errBox.style.display = 'block'; }
        function clearError(){ errBox.textContent = ''; errBox.style.display = 'none'; }

        function open(){
            row.style.display = 'flex';
            input.value = '';
            clearError();
            setTimeout(() => input.focus(), 30);
        }
        function close(){
            row.style.display = 'none';
            clearError();
        }

        toggle.addEventListener('click', e => { e.preventDefault(); row.style.display === 'flex' ? close() : open(); });
        cancel.addEventListener('click', close);
        input.addEventListener('keydown', e => {
            if (e.key === 'Enter') { e.preventDefault(); submit.click(); }
            if (e.key === 'Escape') { e.preventDefault(); close(); }
        });

        submit.addEventListener('click', async () => {
            const name = (input.value || '').trim();
            if (!name) { showError('Podaj nazwę marki.'); input.focus(); return; }

            clearError();
            submit.disabled = true;
            const originalText = submit.innerHTML;
            submit.innerHTML = '...';

            try {
                const res = await fetch('{{ route("admin.brands.store") }}', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ name }),
                });
                const data = await res.json().catch(() => ({}));

                if (!res.ok) {
                    const msg = data?.errors?.name?.[0] || data?.message || 'Nie udało się dodać marki.';
                    showError(msg);
                    return;
                }

                const opt = document.createElement('option');
                opt.value = data.brand.id;
                opt.textContent = data.brand.name;
                opt.selected = true;
                const opts = Array.from(select.options).filter(o => o.value);
                let inserted = false;
                for (const o of opts) {
                    if (o.textContent.localeCompare(data.brand.name, 'pl', { sensitivity: 'base' }) > 0) {
                        select.insertBefore(opt, o);
                        inserted = true;
                        break;
                    }
                }
                if (!inserted) select.appendChild(opt);
                select.value = data.brand.id;
                close();
                updatePreview();
            } catch (e) {
                showError('Błąd sieci — spróbuj ponownie.');
            } finally {
                submit.disabled = false;
                submit.innerHTML = originalText;
                if (window.lucide) lucide.createIcons();
            }
        });
    })();

    // ===================================================================
    //  FILE DROP ZONES
    // ===================================================================
    // ===================================================================
    //  WGRYWANIE PLIKOW — od razu po dodaniu, jak na Otomoto
    //  Zdjecia: 3 naraz, pomniejszane w przegladarce (max 2560 px, JPG),
    //    HEIC z iPhone'a konwertowane na JPG, obrot wg EXIF, automatyczne
    //    ponawianie przy zerwanym laczu, "Ponów" na kafelku przy bledzie.
    //  Filmy 360 / panoramy: czesci po 5 MB, kazda ponawiana; po zerwaniu
    //    wysylka wznawia sie od miejsca, w ktorym stanela.
    //  Istniejace auto: pliki od razu trafiaja do ogloszenia.
    //  Nowe auto: pliki czekaja w tmp-uploads, przy zapisie serwer je przypina.
    //  "Zapisz"/"Opublikuj" tylko czeka na koniec trwajacych wysylek.
    // ===================================================================
    const WZ_CAR_ID = @json($car?->id ?? null);
    const WZ_MEDIA_FIELDS = {
        interior_video_file: 'remove_interior_video',
        exterior_video_file: 'remove_exterior_video',
        pano360_image:       'remove_pano360',
        pano360ext_image:    'remove_pano360ext',
    };
    const WZ_PARALLEL = 3;
    const WZ_MAX_EDGE = 2560;
    const WZ_CHUNK = 5 * 1024 * 1024;
    const WZ_PHOTO_TRIES = 4;
    const WZ_CHUNK_TRIES = 8;

    const wzFileKey = f => `${f.name}|${f.size}|${f.lastModified}`;
    const wzSleep = ms => new Promise(r => setTimeout(r, ms));
    const wzMB = b => (b / 1048576).toFixed(b < 10 * 1048576 ? 1 : 0);
    function wzEsc(v) {
        return String(v ?? '').replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
    }

    // --- licznik trwajacych wysylek (Zapisz czeka na zero) ---
    let wzInFlight = 0;
    let wzIdleWaiters = [];
    function wzTrackStart(n) { wzInFlight += (n || 1); }
    function wzTrackEnd() {
        wzInFlight = Math.max(0, wzInFlight - 1);
        if (wzInFlight === 0) { const w = wzIdleWaiters; wzIdleWaiters = []; w.forEach(fn => fn()); }
    }
    function wzWhenIdle() { return wzInFlight === 0 ? Promise.resolve() : new Promise(r => wzIdleWaiters.push(r)); }
    window.wzUploadsInFlight = () => wzInFlight;

    window.addEventListener('beforeunload', e => {
        if (wzInFlight > 0 && !window.wzLeavingOnPurpose) { e.preventDefault(); e.returnValue = ''; }
    });

    // --- POST przez XHR (postep wysylania + mozliwosc przerwania) ---
    function wzXhr(url, fd, onProgress) {
        let xhr;
        const promise = new Promise(resolve => {
            xhr = new XMLHttpRequest();
            xhr.open('POST', url);
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            if (onProgress) xhr.upload.onprogress = e => { if (e.lengthComputable) onProgress(e.loaded / e.total); };
            xhr.onload = () => {
                let data = {};
                try { data = JSON.parse(xhr.responseText); } catch (_) {}
                const firstErr = data.errors ? Object.values(data.errors)[0]?.[0] : null;
                const msg = xhr.status === 413 ? 'plik za duży dla serwera'
                          : xhr.status === 419 ? 'sesja wygasła — odśwież stronę i zaloguj się ponownie'
                          : (firstErr || data.message || (xhr.status >= 400 ? 'błąd serwera (' + xhr.status + ')' : ''));
                resolve({ status: xhr.status, ok: xhr.status >= 200 && xhr.status < 300 && data.success !== false, msg, data });
            };
            xhr.onerror = () => resolve({ status: 0, ok: false, msg: 'brak połączenia z serwerem' });
            xhr.ontimeout = () => resolve({ status: 0, ok: false, msg: 'serwer nie odpowiada' });
            xhr.onabort = () => resolve({ status: -1, ok: false, aborted: true, msg: 'przerwano' });
            xhr.timeout = 180000;
            fd.append('_token', wzCsrf());
            xhr.send(fd);
        });
        return { promise, abort: () => { try { xhr && xhr.abort(); } catch (_) {} } };
    }
    // Ponawiamy tylko to, co moze sie udac za drugim razem (siec, przeciazenie).
    const wzRetryable = st => st === 0 || st === 408 || st === 429 || st >= 500;

    // --- przygotowanie zdjecia: HEIC -> JPG, obrot EXIF, zmniejszenie ---
    const wzIsHeic  = f => /image\/hei[cf]/i.test(f.type || '') || /\.(heic|heif)$/i.test(f.name || '');
    const wzIsImage = f => (f.type || '').startsWith('image/') || /\.(jpe?g|png|webp|avif|heic|heif)$/i.test(f.name || '');
    let wzHeicLib = null;
    function wzLoadHeic() {
        if (!wzHeicLib) {
            wzHeicLib = new Promise((res, rej) => {
                const el = document.createElement('script');
                el.src = 'https://cdn.jsdelivr.net/npm/heic2any@0.0.4/dist/heic2any.min.js';
                el.onload = () => window.heic2any ? res(window.heic2any) : rej(new Error('heic2any'));
                el.onerror = () => { wzHeicLib = null; rej(new Error('heic2any')); };
                document.head.appendChild(el);
            });
        }
        return wzHeicLib;
    }
    async function wzDecode(blob) {
        try { return await createImageBitmap(blob, { imageOrientation: 'from-image' }); } catch (_) { return null; }
    }
    async function wzPrepareImage(file) {
        const baseName = (file.name || 'zdjecie').replace(/\.[^.]+$/, '');
        let bmp = await wzDecode(file);
        if (!bmp && wzIsHeic(file)) {
            // Chrome/Firefox nie znaja HEIC — konwersja w przegladarce
            const heic2any = await wzLoadHeic();
            let jpg = await heic2any({ blob: file, toType: 'image/jpeg', quality: 0.9 });
            jpg = Array.isArray(jpg) ? jpg[0] : jpg;
            bmp = await wzDecode(jpg);
            if (!bmp) return new File([jpg], baseName + '.jpg', { type: 'image/jpeg' });
        }
        if (!bmp) return file; // nieznany format — niech oceni serwer
        const long = Math.max(bmp.width, bmp.height);
        const tooBig = long > WZ_MAX_EDGE;
        if (!tooBig && !wzIsHeic(file) && file.size <= 4 * 1048576) { bmp.close && bmp.close(); return file; }
        const scale = tooBig ? WZ_MAX_EDGE / long : 1;
        const w = Math.round(bmp.width * scale), h = Math.round(bmp.height * scale);
        const canvas = document.createElement('canvas');
        canvas.width = w; canvas.height = h;
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = '#fff';
        ctx.fillRect(0, 0, w, h);
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(bmp, 0, 0, w, h);
        bmp.close && bmp.close();
        const blob = await new Promise(r => canvas.toBlob(r, 'image/jpeg', 0.9));
        return blob ? new File([blob], baseName + '.jpg', { type: 'image/jpeg' }) : file;
    }

    // --- kafelki zdjec w trakcie wysylki ---
    const WZ_PHOTO_KINDS = {
        gallery:  { grid: 'wzGalleryGrid',  drop: 'wzGalleryDrop',  empty: 'wzGalleryEmpty',  pending: 'pending_gallery[]' },
        damage:   { grid: 'wzDamageGrid',   drop: 'wzDamageDrop',   empty: 'wzDamageEmpty',   pending: 'pending_damage[]' },
        document: { grid: 'wzDocumentGrid', drop: 'wzDocumentDrop', empty: 'wzDocumentEmpty', pending: 'pending_document[]' },
    };

    function wzPhotoGrid(kind) {
        const cfg = WZ_PHOTO_KINDS[kind];
        if (!cfg) return null;
        if (WZ_CAR_ID) return document.getElementById(cfg.grid);
        const drop = document.getElementById(cfg.drop);
        if (!drop) return null;
        let pg = drop.parentElement.querySelector('.wz-file-preview-grid.wz-fp-local');
        if (!pg) {
            pg = document.createElement('div');
            pg.className = 'wz-file-preview-grid wz-fp-local';
            drop.parentElement.insertBefore(pg, drop.nextSibling);
        }
        return pg;
    }

    function wzMakeUpTile(file) {
        const tile = document.createElement('div');
        tile.className = (WZ_CAR_ID ? 'wz-img-tile' : 'wz-fp-item') + ' wz-up up-queued';
        tile.dataset.fileKey = wzFileKey(file);
        let thumb;
        if (wzIsHeic(file)) {
            thumb = document.createElement('div');
            thumb.className = 'up-thumb up-thumb-text';
            thumb.textContent = 'HEIC';
        } else {
            thumb = document.createElement('img');
            thumb.className = 'up-thumb';
            thumb.src = URL.createObjectURL(file);
            thumb.onload = () => URL.revokeObjectURL(thumb.src);
            thumb.draggable = false;
        }
        tile.innerHTML = '<div class="up-status"><span class="up-name"></span><span class="up-msg">W kolejce…</span></div>'
            + '<div class="up-bar"><i></i></div>'
            + '<button type="button" class="up-retry">Ponów</button>'
            + '<button type="button" class="up-del" title="Usuń">×</button>';
        tile.prepend(thumb);
        tile.querySelector('.up-name').textContent = file.name;
        return tile;
    }

    function wzTileState(tile, state, msg) {
        tile.classList.remove('up-queued', 'up-uploading', 'up-done', 'up-failed');
        tile.classList.add('up-' + state);
        if (msg !== undefined) tile.querySelector('.up-msg').textContent = msg;
    }
    function wzTileProgress(tile, frac) {
        const pct = Math.round(frac * 100);
        tile.querySelector('.up-bar i').style.width = pct + '%';
        tile.querySelector('.up-msg').textContent = pct < 100 ? pct + '%' : 'Zapisywanie…';
    }

    const wzPhotoQueue = [];
    let wzPhotoActive = 0;

    function wzAddPhotos(kind, files) {
        const grid = wzPhotoGrid(kind);
        if (!grid) return { added: 0, dupes: 0 };
        const have = new Set([...grid.querySelectorAll('.wz-up')].map(t => t.dataset.fileKey));
        let added = 0, dupes = 0;
        files.forEach(file => {
            const key = wzFileKey(file);
            if (have.has(key)) { dupes++; return; }
            have.add(key);
            const tile = wzMakeUpTile(file);
            const job = { tile, file, kind, prepared: null, cancelled: false, xhr: null };
            tile.querySelector('.up-del').addEventListener('click', e => {
                e.preventDefault(); e.stopPropagation();
                job.cancelled = true;
                if (job.xhr) job.xhr.abort();
                tile.remove();
                wzAfterTilesChanged(kind);
            });
            tile.querySelector('.up-retry').addEventListener('click', e => {
                e.preventDefault(); e.stopPropagation();
                wzTileState(tile, 'queued', 'W kolejce…');
                tile.querySelector('.up-bar i').style.width = '0';
                wzPhotoQueue.push(job);
                wzTrackStart();
                wzPumpPhotos();
            });
            grid.appendChild(tile);
            wzPhotoQueue.push(job);
            wzTrackStart();
            added++;
        });
        wzAfterTilesChanged(kind);
        wzPumpPhotos();
        return { added, dupes };
    }

    function wzAfterTilesChanged(kind) {
        const grid = wzPhotoGrid(kind);
        if (!grid) return;
        const empty = document.getElementById((WZ_PHOTO_KINDS[kind] || {}).empty);
        if (empty) empty.style.display = grid.children.length ? 'none' : '';
        if (!WZ_CAR_ID) {
            grid.querySelectorAll('.wz-fp-item').forEach((it, i) => {
                let b = it.querySelector('.fp-pos');
                if (!b) { b = document.createElement('span'); b.className = 'fp-pos'; it.appendChild(b); }
                b.textContent = i + 1;
            });
            if (kind === 'gallery') wzLocalSortable(grid);
        }
    }

    function wzPumpPhotos() {
        while (wzPhotoActive < WZ_PARALLEL && wzPhotoQueue.length) {
            const job = wzPhotoQueue.shift();
            if (job.cancelled) { wzTrackEnd(); continue; }
            wzPhotoActive++;
            wzRunPhoto(job).catch(err => {
                if (!job.cancelled) wzTileState(job.tile, 'failed', 'nieoczekiwany błąd — kliknij „Ponów”');
                console.error(err);
            }).finally(() => {
                wzPhotoActive--;
                wzTrackEnd();
                wzPumpPhotos();
            });
        }
    }

    async function wzRunPhoto(job) {
        const { tile, kind } = job;
        wzTileState(tile, 'uploading', 'Przygotowanie…');
        if (!job.prepared) {
            try { job.prepared = await wzPrepareImage(job.file); }
            catch (_) { job.prepared = job.file; }
        }
        if (job.cancelled) return;
        const thumb = tile.querySelector('.up-thumb-text');
        if (thumb && job.prepared !== job.file) {
            const img = document.createElement('img');
            img.className = 'up-thumb';
            img.src = URL.createObjectURL(job.prepared);
            img.onload = () => URL.revokeObjectURL(img.src);
            img.draggable = false;
            thumb.replaceWith(img);
        }

        const url = WZ_CAR_ID ? '/admin/cars/' + WZ_CAR_ID + '/upload-image' : '/admin/uploads/temp';
        let r = null;
        for (let attempt = 1; attempt <= WZ_PHOTO_TRIES; attempt++) {
            const fd = new FormData();
            if (WZ_CAR_ID) { fd.append('image', job.prepared); fd.append('type', kind); }
            else { fd.append('kind', kind); fd.append('file', job.prepared); }
            if (attempt > 1) wzTileState(tile, 'uploading', `Ponawiam (${attempt}/${WZ_PHOTO_TRIES})…`);
            job.xhr = wzXhr(url, fd, frac => wzTileProgress(tile, frac));
            r = await job.xhr.promise;
            job.xhr = null;
            if (job.cancelled || r.aborted) return;
            if (r.ok || !wzRetryable(r.status)) break;
            await wzSleep([0, 1500, 4000, 9000][attempt] || 9000);
        }
        if (!r.ok) {
            wzTileState(tile, 'failed', r.msg || 'błąd wysyłania');
            return;
        }
        wzPhotoDone(job, r.data);
    }

    function wzPhotoDone(job, data) {
        const { tile, kind } = job;
        if (!WZ_CAR_ID) {
            wzTileState(tile, 'done', '✓ Wgrano');
            const hid = document.createElement('input');
            hid.type = 'hidden';
            hid.name = (WZ_PHOTO_KINDS[kind] || WZ_PHOTO_KINDS.gallery).pending;
            hid.value = data.path;
            tile.appendChild(hid);
            return;
        }
        if (kind === 'gallery' && window.wzGallerySortable) {
            window.wzGallerySortable.replace(tile, data.image);
            window.wzGallerySortable.saveSoon();
            return;
        }
        // zdjecia stanu / dokumenty — zwykly kafelek jak po odswiezeniu strony
        const img = data.image;
        const real = document.createElement('div');
        real.className = 'wz-img-tile';
        real.dataset.imgId = img.id;
        real.innerHTML = `<img src="${wzEsc(img.url)}" alt="${wzEsc(img.alt)}">`
            + `<div class="tile-actions"><button type="button" class="tile-del" onclick="wzToggleDelete(this,${img.id})"><i data-lucide="x"></i></button></div>`
            + `<input type="checkbox" name="delete_images[]" value="${img.id}" style="display:none">`
            + `<div class="tile-alt"><input type="text" name="image_alt[${img.id}]" value="" placeholder="${wzEsc(img.alt)}"></div>`;
        tile.replaceWith(real);
        if (window.lucide) lucide.createIcons();
    }

    // Nowe auto — kolejnosc kafelkow (i ukrytych pol pending_gallery[]) przeciaganiem
    const wzLocalSortables = new WeakMap();
    function wzLocalSortable(pg) {
        if (!window.Sortable || wzLocalSortables.has(pg)) return;
        pg.classList.add('is-sortable');
        wzLocalSortables.set(pg, Sortable.create(pg, Object.assign({}, wzSortOpts, {
            draggable: '.wz-fp-item',
            filter: '.up-del, .up-retry',
            onEnd: () => wzAfterTilesChanged('gallery'),
        })));
    }

    // --- filmy 360 / panoramy: czesci po 5 MB z wznawianiem ---
    function wzMediaUI(drop) {
        const titleEl = drop.querySelector('.drop-title');
        return {
            set(html, state) {
                drop.classList.remove('wz-drop-busy', 'wz-drop-ok', 'wz-drop-err');
                if (state) drop.classList.add('wz-drop-' + state);
                if (titleEl) titleEl.innerHTML = html;
            },
        };
    }

    async function wzUploadMedia(drop, field, file) {
        if (drop._media) drop._media.cancel(); // nowy plik zastepuje trwajaca wysylke
        const ui = wzMediaUI(drop);
        const state = { cancelled: false, xhr: null };
        const handle = { cancel: () => { state.cancelled = true; if (state.xhr) state.xhr.abort(); } };
        drop._media = handle;
        const name = wzEsc(file.name);
        const total = file.size;
        const uploadId = (window.crypto && crypto.randomUUID ? crypto.randomUUID() : String(Date.now()) + Math.random()).replace(/[^A-Za-z0-9]/g, '').slice(0, 40);
        const progress = done => ui.set(`Wgrywanie <strong>${name}</strong> — ${Math.min(100, Math.round(done / total * 100))}% (${wzMB(done)} / ${wzMB(total)} MB)`, 'busy');

        wzTrackStart();
        try {
            progress(0);
            let offset = 0, path = null, failMsg = null, resumes = 0;
            while (path === null && failMsg === null) {
                const end = Math.min(total, offset + WZ_CHUNK);
                let tries = 0, r;
                for (;;) {
                    const fd = new FormData();
                    fd.append('upload_id', uploadId);
                    fd.append('kind', field);
                    fd.append('offset', offset);
                    fd.append('size', total);
                    fd.append('name', file.name);
                    fd.append('chunk', file.slice(offset, end), 'chunk.bin');
                    state.xhr = wzXhr('/admin/uploads/chunk', fd, frac => progress(offset + frac * (end - offset)));
                    r = await state.xhr.promise;
                    state.xhr = null;
                    if (state.cancelled) return;
                    if (r.ok) break;
                    if (r.status === 409 && r.data && typeof r.data.resume_from === 'number') break;
                    if (!wzRetryable(r.status) || ++tries >= WZ_CHUNK_TRIES) { failMsg = r.msg || 'błąd wysyłania'; break; }
                    ui.set(`Połączenie przerwane — ponawiam wysyłkę <strong>${name}</strong> (${tries}/${WZ_CHUNK_TRIES - 1})…`, 'busy');
                    await wzSleep(Math.min(20000, 1000 * 2 ** tries));
                    if (state.cancelled) return;
                }
                if (failMsg) break;
                if (r.status === 409) { // wznow od miejsca serwera (z bezpiecznikiem na zapetlenie)
                    if (++resumes > 5) { failMsg = 'serwer nie przyjmuje kolejnych części pliku'; break; }
                    offset = r.data.resume_from;
                    continue;
                }
                resumes = 0;
                if (r.data && r.data.done) { path = r.data.path; break; }
                offset = end;
            }

            if (failMsg) {
                ui.set(`✗ Nie udało się wgrać <strong>${name}</strong> — ${wzEsc(failMsg)}. <button type="button" class="wz-drop-retry">Ponów</button>`, 'err');
                drop.querySelector('.wz-drop-retry')?.addEventListener('click', e => {
                    e.preventDefault(); e.stopPropagation();
                    wzUploadMedia(drop, field, file);
                });
                return;
            }

            ui.set(`Zapisywanie <strong>${name}</strong>…`, 'busy');
            if (WZ_CAR_ID) {
                let r = null;
                for (let i = 1; i <= 4; i++) {
                    const fd = new FormData();
                    fd.append('field', field);
                    fd.append('path', path);
                    state.xhr = wzXhr('/admin/cars/' + WZ_CAR_ID + '/attach-media', fd);
                    r = await state.xhr.promise;
                    state.xhr = null;
                    if (state.cancelled) return;
                    if (r.ok || !wzRetryable(r.status)) break;
                    await wzSleep(1500 * i);
                }
                if (!r.ok) {
                    ui.set(`✗ Plik <strong>${name}</strong> wgrany, ale nie dołączył się do ogłoszenia — ${wzEsc(r.msg)}. <button type="button" class="wz-drop-retry">Ponów</button>`, 'err');
                    drop.querySelector('.wz-drop-retry')?.addEventListener('click', e => {
                        e.preventDefault(); e.stopPropagation();
                        wzUploadMedia(drop, field, file);
                    });
                    return;
                }
                const rm = document.querySelector('input[name="' + WZ_MEDIA_FIELDS[field] + '"]');
                if (rm) rm.checked = false; // "usun" przy zapisie skasowalby nowy plik
                ui.set(`✓ Wgrano <strong>${name}</strong> (${wzMB(total)} MB) — zapisany w ogłoszeniu`, 'ok');
            } else {
                let hid = drop.querySelector('input[name="pending_' + field + '"]');
                if (!hid) { hid = document.createElement('input'); hid.type = 'hidden'; hid.name = 'pending_' + field; drop.appendChild(hid); }
                hid.value = path;
                ui.set(`✓ Wgrano <strong>${name}</strong> (${wzMB(total)} MB) — dołączy się przy zapisie auta`, 'ok');
            }
        } finally {
            if (drop._media === handle) drop._media = null;
            wzTrackEnd();
        }
    }

    // Szkic (localStorage) niesie tez sciezki wgranych plikow (pending_*).
    // Po "Przywróć" odtwarzamy ukryte pola, zeby wgrane zdjecia/filmy nie przepadly.
    (function(){
        if (WZ_CAR_ID || typeof wizApplyDraft !== 'function') return;
        const orig = wizApplyDraft;
        window.wizApplyDraft = function(payload) {
            orig(payload);
            const v = (payload && payload.values) || {};
            const restoreList = (name, kind) => {
                const arr = Array.isArray(v[name]) ? v[name] : (v[name] ? [v[name]] : []);
                if (!arr.length) return;
                const drop = document.getElementById(kind === 'gallery' ? 'wzGalleryDrop' : 'wzDamageDrop');
                const grid = wzPhotoGrid(kind);
                if (!drop || !grid) return;
                arr.forEach((path, i) => {
                    if (grid.querySelector('input[value="' + CSS.escape(path) + '"]')) return;
                    const tile = document.createElement('div');
                    tile.className = 'wz-fp-item wz-up up-done';
                    tile.dataset.fileKey = 'restored|' + path;
                    tile.innerHTML = '<div class="up-thumb up-thumb-text">WGRANE</div><div class="up-status"><span class="up-name"></span><span class="up-msg">✓ Z poprzedniej próby</span></div><div class="up-bar"><i></i></div><button type="button" class="up-del" title="Usuń">×</button>';
                    tile.querySelector('.up-name').textContent = path.split('/').pop();
                    tile.querySelector('.up-del').addEventListener('click', e => { e.preventDefault(); tile.remove(); wzAfterTilesChanged(kind); });
                    const hid = document.createElement('input');
                    hid.type = 'hidden'; hid.name = name; hid.value = path;
                    tile.appendChild(hid);
                    grid.appendChild(tile);
                });
                wzAfterTilesChanged(kind);
                const t = drop.querySelector('.drop-title');
                if (t) t.textContent = `${arr.length} zdjęć z poprzedniej próby zostanie dołączonych — możesz dodać kolejne`;
            };
            restoreList('pending_gallery[]', 'gallery');
            restoreList('pending_damage[]', 'damage');
            restoreList('pending_document[]', 'document');
            // wybor Zwykle/CertiCheck: odswiez widocznosc krokow wg przywroconej wartosci
            const picked = document.querySelector('[name=has_certicheck_picker]:checked');
            if (picked) picked.closest('.wz-std-card')?.click();
            if (window.wzRestoreDamages) window.wzRestoreDamages(v);
            Object.keys(WZ_MEDIA_FIELDS).forEach(field => {
                const path = v['pending_' + field];
                if (!path) return;
                const input = document.querySelector('input[type=file][name="' + field + '"]');
                const drop = input && input.closest('.wz-file-drop');
                if (!drop) return;
                let hid = drop.querySelector('input[name="pending_' + field + '"]');
                if (!hid) { hid = document.createElement('input'); hid.type = 'hidden'; hid.name = 'pending_' + field; drop.appendChild(hid); }
                hid.value = path;
                wzMediaUI(drop).set('✓ Plik z poprzedniej próby (<strong>' + wzEsc(path.split('/').pop()) + '</strong>) dołączy się przy zapisie auta', 'ok');
            });
        };
    })();

    // --- pola plikow ---
    document.querySelectorAll('.wz-file-drop').forEach(drop => {
        const input = drop.querySelector('input[type="file"]');
        if (!input) return;
        drop.addEventListener('dragover', e => { e.preventDefault(); drop.classList.add('over'); });
        drop.addEventListener('dragleave', () => drop.classList.remove('over'));
        drop.addEventListener('drop', e => {
            e.preventDefault();
            drop.classList.remove('over');
            wzHandleFileDrop(drop, input, Array.from(e.dataTransfer.files), true);
        });
        input.addEventListener('change', () => wzHandleFileDrop(drop, input, Array.from(input.files), false));
    });

    function wzHandleFileDrop(drop, input, incoming, fromDrop) {
        if (!incoming || !incoming.length) return;
        const titleEl = drop.querySelector('.drop-title');
        const kind = drop.dataset.uploadType;

        if (WZ_PHOTO_KINDS[kind]) {
            const files = incoming.filter(wzIsImage);
            input.value = '';
            const notImages = incoming.length - files.length;
            const { added, dupes } = files.length ? wzAddPhotos(kind, files) : { added: 0, dupes: 0 };
            if (titleEl) {
                titleEl.textContent = added
                    ? `Dodano ${added} zdjęć — wgrywają się, możesz od razu dodawać kolejne`
                    : (files.length ? 'Te zdjęcia są już na liście' : 'Wybrane pliki nie są zdjęciami');
                if (dupes && added) titleEl.textContent += ` · pominięto ${dupes} już dodanych`;
                if (notImages) titleEl.textContent += ` · pominięto ${notImages} plików, które nie są zdjęciami`;
            }
            return;
        }

        if (WZ_MEDIA_FIELDS[input.name]) {
            input.value = '';
            wzUploadMedia(drop, input.name, incoming[0]);
            return;
        }

        // inne pola jednoplikowe — zostaja w formularzu jak dawniej
        if (fromDrop && window.DataTransfer) {
            const dt = new DataTransfer();
            dt.items.add(incoming[0]);
            input.files = dt.files;
        }
        const f = input.files[0] || incoming[0];
        if (titleEl && f) titleEl.textContent = `${f.name} (${wzMB(f.size)} MB) — gotowy do wgrania`;
    }

    // --- Zapisz / Opublikuj: poczekaj na trwajace wysylki ---
    function wzOverlay() {
        let el = document.getElementById('wzUploadOverlay');
        if (el) return el;
        el = document.createElement('div');
        el.id = 'wzUploadOverlay';
        el.innerHTML = '<div class="wzu-box"><div class="wzu-title">Kończę wgrywanie plików…</div>'
            + '<div class="wzu-step"></div><div class="wzu-bar"><div class="wzu-fill"></div></div>'
            + '<div class="wzu-note">Ogłoszenie zapisze się automatycznie, gdy wszystko się wgra.</div></div>';
        document.body.appendChild(el);
        return el;
    }

    function wzFailedUploads() {
        const list = [];
        document.querySelectorAll('.wz-up.up-failed').forEach(t => list.push(t.querySelector('.up-name').textContent + ' — ' + t.querySelector('.up-msg').textContent));
        document.querySelectorAll('.wz-file-drop.wz-drop-err').forEach(d => list.push(d.querySelector('.drop-title').textContent.replace(/\s*Ponów\s*$/, '')));
        return list;
    }

    // Zglos blad do Rejestru bledow w adminie (best-effort, bez czekania).
    window.wzReportError = function(source, message, context) {
        try {
            const fd = new FormData();
            fd.append('source', source);
            fd.append('message', String(message).slice(0, 1000));
            fd.append('context', ''); // placeholder — nizej nadpisane JSON-em
            fd.delete('context');
            Object.entries(context || {}).forEach(([k, v]) => fd.append('context[' + k + ']', typeof v === 'string' ? v.slice(0, 2000) : JSON.stringify(v)));
            if (WZ_CAR_ID) fd.append('car_id', WZ_CAR_ID);
            fd.append('_token', wzCsrf());
            navigator.sendBeacon ? navigator.sendBeacon('/admin/errors/client', fd) : fetch('/admin/errors/client', { method: 'POST', body: fd, keepalive: true });
        } catch (_) {}
    };

    function wzFieldLabel(name) {
        const el = document.querySelector('[name="' + CSS.escape(name) + '"], [name="' + CSS.escape(name + '[]') + '"]');
        if (!el) return name;
        const wrap = el.closest('.wz-field, .wz-icon-row, .wz-toggle');
        const lab = wrap && (wrap.querySelector('label, .wz-icon-row-label, .wz-toggle-label'));
        return lab ? lab.textContent.replace(/\s+/g, ' ').replace(/\*|Dodaj nową/g, '').trim() : name;
    }

    function wzShowSaveError(title, lines, focusName) {
        let box = document.getElementById('wzSaveError');
        if (!box) {
            box = document.createElement('div');
            box.id = 'wzSaveError';
            box.setAttribute('role', 'alert');
            const center = document.getElementById('wizCenter');
            (center || document.body).insertBefore(box, (center || document.body).firstChild);
        }
        box.innerHTML = '<div class="wse-title"></div><ul class="wse-list"></ul>'
            + '<div class="wse-note">Nic nie przepadło — wszystkie wpisane dane i wgrane pliki zostały na tej stronie. Popraw i kliknij „Zapisz” jeszcze raz. Ten błąd jest też zapisany w <a href="/admin/bledy" target="_blank">Rejestrze błędów</a>.</div>'
            + '<button type="button" class="wse-close" aria-label="Zamknij">×</button>';
        box.querySelector('.wse-title').textContent = title;
        const ul = box.querySelector('.wse-list');
        (lines || []).forEach(t => { const li = document.createElement('li'); li.textContent = t; ul.appendChild(li); });
        if (!lines || !lines.length) ul.remove();
        box.querySelector('.wse-close').addEventListener('click', () => box.remove());
        if (focusName) {
            const el = document.querySelector('[name="' + CSS.escape(focusName) + '"]');
            const step = el && el.closest('.wz-step');
            if (step && typeof goToStep === 'function') goToStep(parseInt(step.dataset.step, 10) || 1);
            if (el) { el.classList.add('is-invalid'); try { el.focus({ preventScroll: true }); } catch (_) {} }
        }
        (document.getElementById('wizCenter') || window).scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Zapis: XHR + JSON. Przy bledzie NIE przeladowujemy strony — komunikat
    // na ekranie, formularz i szkic w localStorage zostaja nietkniete.
    window.wzChunkedSubmit = function(form) {
        (async () => {
            if (wzInFlight > 0) {
                const start = wzInFlight;
                const ov = wzOverlay();
                const upd = () => {
                    ov.querySelector('.wzu-step').textContent = `Pozostało plików: ${wzInFlight}`;
                    ov.querySelector('.wzu-fill').style.width = Math.round(((start - wzInFlight) / start) * 100) + '%';
                };
                upd();
                const t = setInterval(upd, 300);
                await wzWhenIdle();
                clearInterval(t);
                upd();
            }
            const failed = wzFailedUploads();
            if (failed.length) {
                const go = confirm('Tych plików nie udało się wgrać:\n\n• ' + failed.join('\n• ')
                    + '\n\nOK — zapisz ogłoszenie bez nich (możesz je dodać później).\nAnuluj — wróć i kliknij „Ponów” przy tych plikach.');
                if (!go) {
                    document.getElementById('wzUploadOverlay')?.remove();
                    if (typeof wizResetSubmitState === 'function') wizResetSubmitState();
                    return;
                }
            }

            const ov = wzOverlay();
            ov.querySelector('.wzu-title').textContent = 'Zapisywanie ogłoszenia…';
            ov.querySelector('.wzu-step').textContent = '';
            ov.querySelector('.wzu-fill').style.width = '100%';
            document.getElementById('wzSaveError')?.remove();
            form.querySelectorAll('.is-invalid').forEach(e => e.classList.remove('is-invalid'));
            if (typeof wizPersistDraft === 'function') wizPersistDraft(); // szkic aktualny na wypadek bledu

            // pola plikow ida osobno — w glownym zadaniu nie ma zadnych plikow
            const fd = new FormData(form);
            [...fd.keys()].forEach(k => { const v = fd.getAll(k); if (v.some(x => x instanceof File)) fd.delete(k); });

            let r = null;
            for (let attempt = 1; attempt <= 3; attempt++) {
                r = await wzXhr(form.action, fd, null).promise;
                if (r.status !== 0 && r.status !== 502 && r.status !== 503 && r.status !== 504) break;
                ov.querySelector('.wzu-step').textContent = `Serwer nie odpowiada — ponawiam (${attempt}/3)…`;
                await wzSleep(2000 * attempt);
            }
            document.getElementById('wzUploadOverlay')?.remove();

            if (r.ok && r.data && r.data.redirect) {
                if (window.wzClearDirty) window.wzClearDirty();
                if (typeof wizClearDraft === 'function') wizClearDraft();
                window.wzLeavingOnPurpose = true;
                window.location.href = r.data.redirect;
                return;
            }

            if (typeof wizResetSubmitState === 'function') wizResetSubmitState();
            const errors = (r.data && r.data.errors) || null;
            let title, lines = [], focus = null;
            if (r.status === 422 && errors) {
                title = 'Ogłoszenie nie zostało zapisane — popraw zaznaczone pola:';
                Object.entries(errors).forEach(([name, msgs]) => {
                    const base = name.replace(/\.\d+$/, '').replace(/\./g, '][').replace(/^([^\]]+)\]/, '$1]');
                    lines.push(wzFieldLabel(base) + ': ' + (Array.isArray(msgs) ? msgs[0] : msgs));
                    if (!focus) focus = base;
                });
            } else if (r.status === 419) {
                title = 'Sesja wygasła — ogłoszenie nie zostało zapisane.';
                lines = ['Otwórz panel w nowej karcie, zaloguj się, wróć tutaj i kliknij „Zapisz” jeszcze raz. Dane na tej stronie zostają.'];
            } else if (r.status === 413) {
                title = 'Serwer odrzucił zapis: za dużo danych w formularzu (413).';
            } else if (r.status === 0) {
                title = 'Brak połączenia z serwerem — ogłoszenie nie zostało zapisane.';
                lines = ['Sprawdź internet i kliknij „Zapisz” jeszcze raz.'];
            } else {
                title = (r.data && r.data.message) || ('Serwer zwrócił błąd ' + r.status + ' — ogłoszenie nie zostało zapisane.');
                if (r.data && r.data.detail) lines = [r.data.detail];
            }
            wzShowSaveError(title, lines, focus);
            window.wzReportError('car.save', title + (lines.length ? ' — ' + lines.join(' | ') : ''), { status: r.status, url: form.action });
        })();
        return true;
    };

    // ===================================================================
    //  IMAGE DELETE TOGGLE
    // ===================================================================
    window.wzToggleDelete = function(btn, id) {
        const tile = btn.closest('.wz-img-tile');
        const cb = tile.querySelector('input[type="checkbox"]');
        cb.checked = !cb.checked;
        tile.classList.toggle('to-delete', cb.checked);
    };


    // ===================================================================
    //  GALLERY DRAG-AND-DROP REORDER (SortableJS — mysz i dotyk)
    //  Istniejące auto: kolejność zapisuje się od razu (AJAX) + image_order[]
    //  w formularzu jako zabezpieczenie. Nowe auto: przestawiamy podglądy
    //  i odbudowujemy input.files w tej samej kolejności.
    // ===================================================================
    const wzCsrf = () => document.querySelector('meta[name="csrf-token"]')?.content
                      || document.querySelector('input[name="_token"]')?.value;
    const wzSortOpts = {
        animation: 180,
        ghostClass: 'sort-ghost',
        chosenClass: 'sort-chosen',
        dragClass: 'sort-drag',
        filter: 'input, button, label, .tile-del',
        preventOnFilter: false,
        delay: 150,
        delayOnTouchOnly: true,
        forceFallback: false,
    };

    window.wzGallerySortable = (function(){
        const grid = document.getElementById('wzGalleryGrid');
        if (!grid || !window.Sortable) return null;
        const savedEl = document.getElementById('wzGallerySaved');
        let saveTimer = null, req = 0;

        function renumber(){
            grid.querySelectorAll('.sort-item').forEach((it, i) => {
                const pos = it.querySelector('.tile-pos');
                if (pos) pos.textContent = i + 1;
            });
            const empty = document.getElementById('wzGalleryEmpty');
            if (empty) empty.style.display = grid.querySelector('.sort-item') ? 'none' : '';
        }

        function flash(msg, isErr){
            if (!savedEl) return;
            savedEl.textContent = msg;
            savedEl.classList.toggle('err', !!isErr);
            savedEl.classList.add('show');
            clearTimeout(saveTimer);
            saveTimer = setTimeout(() => savedEl.classList.remove('show'), isErr ? 6000 : 2200);
        }

        async function save(){
            const order = Array.from(grid.querySelectorAll('.sort-item')).map(it => it.dataset.imgId);
            const my = ++req;
            try {
                const res = await fetch(grid.dataset.reorderUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json',
                               'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': wzCsrf() },
                    body: JSON.stringify({ order }),
                });
                if (my !== req) return;
                if (!res.ok) throw new Error(res.status);
                flash('✓ Kolejność zdjęć zapisana');
            } catch (e) {
                if (my === req) flash('Nie udało się zapisać kolejności — kliknij „Zapisz”, aby ją utrwalić.', true);
            }
        }

        Sortable.create(grid, Object.assign({}, wzSortOpts, {
            draggable: '.sort-item',
            onEnd: (e) => { renumber(); if (e.oldIndex !== e.newIndex) save(); },
        }));

        let soonTimer = null;
        return {
            // kafelek w trakcie wysylki -> prawdziwy kafelek w tym samym miejscu
            replace(placeholder, image){
                placeholder.replaceWith(this.build(image));
                renumber();
                if (window.lucide) lucide.createIcons();
            },
            // rownolegle wysylki koncza sie w dowolnej kolejnosci — utrwal kolejnosc z ekranu
            saveSoon(){
                clearTimeout(soonTimer);
                soonTimer = setTimeout(save, 700);
            },
            build(image){
                const tile = document.createElement('div');
                tile.className = 'wz-img-tile sort-item';
                tile.dataset.imgId = image.id;
                const esc = s => String(s ?? '').replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
                tile.innerHTML =
                    `<img src="${esc(image.url)}" alt="${esc(image.alt)}" draggable="false">`
                  + `<span class="tile-drag" title="Przeciągnij, aby zmienić kolejność"><i data-lucide="grip-vertical"></i><b class="tile-pos"></b></span>`
                  + `<label class="tile-primary" title="Zaznacz jako główne"><input type="radio" name="primary_image_id" value="${image.id}"> Główne</label>`
                  + `<div class="tile-actions"><button type="button" class="tile-del" onclick="wzToggleDelete(this,${image.id})"><i data-lucide="x"></i></button></div>`
                  + `<input type="checkbox" name="delete_images[]" value="${image.id}" style="display:none">`
                  + `<input type="hidden" name="image_order[]" value="${image.id}" class="sort-order-input">`
                  + `<div class="tile-alt"><input type="text" name="image_alt[${image.id}]" value="" placeholder="${esc(image.alt)}" title="Alt text — opis zdjęcia dla SEO"></div>`;
                return tile;
            },
            add(image){
                grid.appendChild(this.build(image));
                renumber();
                if (window.lucide) lucide.createIcons();
            },
        };
    })();



    // ===================================================================
    //  DIRTY CHECK + STICKY SAVE BAR
    // ===================================================================
    (function(){
        const form = document.getElementById('wizardForm');
        const bar  = document.getElementById('stickySave');
        if (!form || !bar) return;

        let dirty = false;
        const check = () => {
            if (!dirty) {
                dirty = true;
                bar.classList.add('show');
                window.addEventListener('beforeunload', beforeUnload);
            }
        };
        const beforeUnload = e => { e.preventDefault(); e.returnValue = ''; };
        form.addEventListener('input', check);
        form.addEventListener('change', check);
        form.addEventListener('submit', () => { dirty = false; window.removeEventListener('beforeunload', beforeUnload); });
        window.wzClearDirty = () => { dirty = false; window.removeEventListener('beforeunload', beforeUnload); };

        // Guard: warn if total file payload would exceed server limit (250 MB soft cap)
        form.addEventListener('submit', function(e) {
            // Duze pliki ida osobnymi zadaniami (Enter / requestSubmit).
            if (window.wzChunkedSubmit && window.wzChunkedSubmit(form)) {
                e.preventDefault();
                e.stopImmediatePropagation();
                return;
            }
            const MAX_BYTES = 250 * 1024 * 1024;
            let total = 0;
            form.querySelectorAll('input[type="file"]').forEach(input => {
                Array.from(input.files || []).forEach(f => { total += f.size; });
            });
            if (total > MAX_BYTES) {
                e.preventDefault();
                e.stopImmediatePropagation();
                const mb = Math.round(total / 1024 / 1024);
                alert('Całkowity rozmiar wybranych plików (' + mb + ' MB) przekracza limit 250 MB.\n\nPodziel zdjęcia na mniejsze partie — zapisz auto z pierwszą częścią zdjęć, a pozostałe dodaj po zapisaniu (każde zdjęcie wgra się osobno bez limitu).');
                if (typeof wizResetSubmitState === 'function') wizResetSubmitState();
            }
        }, true);
    })();

    // ===================================================================
    //  WIZARD — Stan wizualny (Step 7) — simplified damage markers
    //  3 chips above the top-down diagram → click on diagram drops a
    //  marker → an entry appears in the right list with a camera button
    //  for photo + X to delete. No free-text area, no view switcher.
    // ===================================================================
    (function(){
        const TYPE_COLORS  = { damage: '#facc15', accident: '#f97316', repaired: '#94a3b8' };
        const TYPE_LABELS  = { damage: 'Ślad użytkowania', accident: 'Widoczna niedoskonałość', repaired: 'Element po naprawie' };
        // Marker glyphs that sit on top of the diagram. Yellow circle /
        // orange triangle / wrench — matching the chip indicators.
        const TYPE_MARKER_ICONS = {
            damage:   '<svg width="14" height="14" viewBox="0 0 24 24" fill="#000"><circle cx="12" cy="12" r="10" fill="#000" opacity=".15"/></svg>',
            accident: '<svg width="14" height="14" viewBox="0 0 24 24" fill="#fff"><path d="M12 2L2 22h20L12 2z"/></svg>',
            repaired: '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.77 3.77z"/></svg>'
        };
        let wzCurrentType = 'damage';

        // Chip selector (above the diagram).
        document.querySelectorAll('.wz-dmg-chip').forEach(btn => {
            btn.addEventListener('click', () => {
                wzCurrentType = btn.dataset.dtype;
                document.querySelectorAll('.wz-dmg-chip').forEach(b => b.classList.toggle('active', b.dataset.dtype === wzCurrentType));
            });
        });

        function wzBuildDamageHTML(idx, posX, posY) {
            const dtype = wzCurrentType;
            const label = TYPE_LABELS[dtype];
            // position_view kept hardcoded to "top" so the existing
            // CarController validation + brochure render path keeps
            // working without changes. area is auto-filled from the
            // type label so the controller's `if (empty($area)) continue`
            // gate passes.
            return `<div class="wz-dmg-item" data-idx="${idx}" data-dtype="${dtype}">
                <input type="hidden" name="damages[${idx}][type]" value="${dtype}" class="wz-dtype-input">
                <input type="hidden" name="damages[${idx}][area]" value="${label}" class="wz-area-input">
                <input type="hidden" name="damages[${idx}][position_x]" value="${posX??50}" class="wz-pos-x">
                <input type="hidden" name="damages[${idx}][position_y]" value="${posY??50}" class="wz-pos-y">
                <input type="hidden" name="damages[${idx}][position_view]" value="top" class="wz-pos-view">
                <div class="wz-dmg-item-head">
                    <span class="wz-dmg-item-glyph type-${dtype}"${dtype==='damage'?'':''}></span>
                    <span class="wz-dmg-item-label">${label}</span>
                    <button type="button" class="wz-dmg-item-x" onclick="wzRemoveDamage(this)" aria-label="Usuń"><i data-lucide="x"></i></button>
                </div>
                <div class="wz-dmg-item-photo">
                    <label class="wz-dmg-photo-btn" title="Dodaj zdjęcie">
                        <i data-lucide="camera"></i>
                        <input type="file" name="damages[${idx}][images][]" accept="image/*" style="display:none" onchange="wzPreviewDmgImages(this)">
                    </label>
                </div>
            </div>`;
        }

        function wzAddDamageItem(posX, posY) {
            const list = document.getElementById('wzDamageList');
            const idx = list.querySelectorAll('.wz-dmg-item').length;
            list.insertAdjacentHTML('beforeend', wzBuildDamageHTML(idx, posX, posY));
            if (window.lucide) lucide.createIcons();
            wzRenderMarkers();
            wzUpdateCount();
        }

        // Odtworzenie znacznikow ze szkicu (localStorage) — razem ze zdjeciami
        // wgranymi wczesniej do tmp-uploads (pending_images).
        window.wzRestoreDamages = function(values) {
            const byIdx = {};
            Object.keys(values || {}).forEach(k => {
                const m = k.match(/^damages\[(\d+)\]\[([a-z_]+)\](\[\])?$/);
                if (!m) return;
                (byIdx[m[1]] = byIdx[m[1]] || {})[m[2]] = values[k];
            });
            const list = document.getElementById('wzDamageList');
            if (!list) return 0;
            let n = 0;
            Object.keys(byIdx).sort((a, b) => a - b).forEach(i => {
                const d = byIdx[i];
                if (d.id) return; // istniejace w bazie sa juz na stronie
                if (!TYPE_LABELS[d.type]) return;
                const prev = wzCurrentType;
                wzCurrentType = d.type;
                wzAddDamageItem(parseFloat(d.position_x) || 50, parseFloat(d.position_y) || 50);
                wzCurrentType = prev;
                const item = list.lastElementChild;
                if (d.area) item.querySelector('.wz-area-input').value = d.area;
                const pend = Array.isArray(d.pending_images) ? d.pending_images : (d.pending_images ? [d.pending_images] : []);
                const photoRow = item.querySelector('.wz-dmg-item-photo');
                pend.forEach(path => {
                    const thumb = document.createElement('div');
                    thumb.className = 'wz-dmg-item-thumb is-new is-done';
                    thumb.innerHTML = '<img src="/storage/' + path.split('/').map(encodeURIComponent).join('/') + '" alt=""><span class="dmg-up-state">✓</span>';
                    const hid = document.createElement('input');
                    hid.type = 'hidden'; hid.name = 'damages[' + item.dataset.idx + '][pending_images][]'; hid.value = path;
                    thumb.appendChild(hid);
                    const x = document.createElement('button');
                    x.type = 'button'; x.className = 'wz-dmg-item-thumb-x'; x.title = 'Usuń zdjęcie'; x.textContent = '✕';
                    x.addEventListener('click', e => { e.preventDefault(); thumb.remove(); });
                    thumb.appendChild(x);
                    photoRow.insertBefore(thumb, photoRow.firstChild);
                });
                n++;
            });
            return n;
        };

        window.wzRemoveDamage = function(btn) {
            btn.closest('.wz-dmg-item').remove();
            wzReindexDamages();
            wzRenderMarkers();
            wzUpdateCount();
        };

        // Zdjecie oznaczenia wgrywa sie od razu (tmp-uploads) — do glownego
        // zadania idzie tylko sciezka w damages[i][pending_images][].
        window.wzPreviewDmgImages = function(input) {
            const item = input.closest('.wz-dmg-item');
            const photoRow = item.querySelector('.wz-dmg-item-photo');
            const files = Array.from(input.files || []);
            input.value = '';
            files.forEach(file => wzDmgUpload(item, photoRow, file));
        };
        async function wzDmgUpload(item, photoRow, file) {
            const thumb = document.createElement('div');
            thumb.className = 'wz-dmg-item-thumb is-new is-uploading';
            thumb.innerHTML = '<img alt=""><span class="dmg-up-state">0%</span>';
            const img = thumb.querySelector('img');
            if (!wzIsHeic(file)) { img.src = URL.createObjectURL(file); img.onload = () => URL.revokeObjectURL(img.src); }
            photoRow.insertBefore(thumb, photoRow.firstChild);
            const state = thumb.querySelector('.dmg-up-state');
            const camera = item.querySelector('.wz-dmg-photo-btn');
            wzTrackStart();
            try {
                let prepared = file;
                try { prepared = await wzPrepareImage(file); } catch (_) {}
                if (wzIsHeic(file) && prepared !== file) { img.src = URL.createObjectURL(prepared); img.onload = () => URL.revokeObjectURL(img.src); }
                let r = null;
                for (let attempt = 1; attempt <= WZ_PHOTO_TRIES; attempt++) {
                    const fd = new FormData();
                    fd.append('kind', 'damage_marker');
                    fd.append('file', prepared);
                    r = await wzXhr('/admin/uploads/temp', fd, frac => { state.textContent = Math.round(frac * 100) + '%'; }).promise;
                    if (r.ok || !wzRetryable(r.status)) break;
                    state.textContent = 'ponawiam…';
                    await wzSleep([0, 1500, 4000, 9000][attempt] || 9000);
                }
                thumb.classList.remove('is-uploading');
                if (!r.ok) {
                    thumb.classList.add('is-failed');
                    thumb.title = r.msg || 'błąd wysyłania';
                    state.textContent = '✗';
                    thumb.addEventListener('click', () => { thumb.remove(); wzDmgUpload(item, photoRow, file); }, { once: true });
                    window.wzReportError('upload.damage_marker', file.name + ': ' + (r.msg || 'błąd wysyłania'), { status: r.status });
                    return;
                }
                thumb.classList.add('is-done');
                state.textContent = '✓';
                const idx = item.dataset.idx;
                const hid = document.createElement('input');
                hid.type = 'hidden';
                hid.name = 'damages[' + idx + '][pending_images][]';
                hid.value = r.data.path;
                thumb.appendChild(hid);
                const x = document.createElement('button');
                x.type = 'button'; x.className = 'wz-dmg-item-thumb-x'; x.title = 'Usuń zdjęcie'; x.textContent = '✕';
                x.addEventListener('click', e => { e.preventDefault(); thumb.remove(); });
                thumb.appendChild(x);
                if (camera) { camera.style.borderColor = '#10b981'; camera.style.color = '#10b981'; camera.style.borderStyle = 'solid'; }
            } finally {
                wzTrackEnd();
            }
        }

        function wzReindexDamages() {
            document.querySelectorAll('.wz-dmg-item').forEach((el, idx) => {
                el.dataset.idx = idx;
                el.querySelectorAll('[name^="damages["]').forEach(inp => {
                    inp.name = inp.name.replace(/damages\[\d+\]/, 'damages[' + idx + ']');
                });
            });
        }

        function wzUpdateCount() {
            const el = document.getElementById('wzDmgCount');
            if (el) el.textContent = document.querySelectorAll('.wz-dmg-item').length;
            const empty = document.getElementById('wzDmgEmpty');
            if (empty) empty.style.display = document.querySelectorAll('.wz-dmg-item').length ? 'none' : '';
        }

        function wzRenderMarkers() {
            const layer = document.getElementById('wzDiagramMarkers');
            if (!layer) return;
            layer.innerHTML = '';
            document.querySelectorAll('.wz-dmg-item').forEach((el, idx) => {
                const x = parseFloat(el.querySelector('.wz-pos-x')?.value);
                const y = parseFloat(el.querySelector('.wz-pos-y')?.value);
                if (isNaN(x) || isNaN(y)) return;
                const dtype = el.dataset.dtype || el.querySelector('.wz-dtype-input')?.value || 'damage';
                const color = TYPE_COLORS[dtype] || '#facc15';
                const m = document.createElement('div');
                m.className = 'wz-diagram-marker';
                m.dataset.idx = idx;
                m.style.cssText = `position:absolute;left:${x}%;top:${y}%;transform:translate(-50%,-50%);width:28px;height:28px;border-radius:50%;background:${color};display:flex;align-items:center;justify-content:center;cursor:grab;pointer-events:auto;z-index:5;box-shadow:0 2px 6px rgba(0,0,0,.18);transition:transform .12s`;
                m.innerHTML = TYPE_MARKER_ICONS[dtype] || TYPE_MARKER_ICONS.damage;
                m.title = TYPE_LABELS[dtype];
                m.addEventListener('mouseenter', () => m.style.transform = 'translate(-50%,-50%) scale(1.15)');
                m.addEventListener('mouseleave', () => m.style.transform = 'translate(-50%,-50%) scale(1)');
                m.addEventListener('click', e => {
                    e.stopPropagation();
                    const target = document.querySelector(`.wz-dmg-item[data-idx="${idx}"]`);
                    target?.scrollIntoView({behavior:'smooth', block:'center'});
                    target?.style.setProperty('outline', '2px solid var(--blue)');
                    setTimeout(() => target?.style.removeProperty('outline'), 1200);
                });
                m.addEventListener('mousedown', wzStartDrag);
                layer.appendChild(m);
            });
        }

        function wzStartDrag(e) {
            e.preventDefault(); e.stopPropagation();
            const marker = e.currentTarget;
            const idx = +marker.dataset.idx;
            const wrap = document.getElementById('wzCarDiagram');
            const diag = wrap.getBoundingClientRect();
            const move = ev => {
                const px = ((ev.clientX - diag.left - 20) / (diag.width - 40)) * 100;
                const py = ((ev.clientY - diag.top - 20) / (diag.height - 40)) * 100;
                const x = Math.max(0, Math.min(100, px));
                const y = Math.max(0, Math.min(100, py));
                const el = document.querySelector(`.wz-dmg-item[data-idx="${idx}"]`);
                if (el) {
                    el.querySelector('.wz-pos-x').value = x.toFixed(2);
                    el.querySelector('.wz-pos-y').value = y.toFixed(2);
                }
                marker.style.left = x + '%';
                marker.style.top = y + '%';
            };
            const up = () => { document.removeEventListener('mousemove', move); document.removeEventListener('mouseup', up); };
            document.addEventListener('mousemove', move);
            document.addEventListener('mouseup', up);
        }

        // Click on diagram (anywhere except an existing marker) drops a
        // new marker of the currently-active chip type.
        const diagram = document.getElementById('wzCarDiagram');
        diagram?.addEventListener('click', e => {
            if (e.target.closest('.wz-diagram-marker')) return;
            const rect = diagram.getBoundingClientRect();
            const px = ((e.clientX - rect.left - 20) / (rect.width - 40)) * 100;
            const py = ((e.clientY - rect.top - 20) / (rect.height - 40)) * 100;
            const x = Math.max(0, Math.min(100, px)).toFixed(2);
            const y = Math.max(0, Math.min(100, py)).toFixed(2);
            wzAddDamageItem(x, y);
        });

        // Body-type select → swap the diagram silhouette.
        const btMap = { sedan: 'sedan', suv: 'suv', 'coupé': 'coupe', coupe: 'coupe', bus: 'van', van: 'van', kombi: 'kombi', hatchback: 'hatchback', kabriolet: 'sedan', cabriolet: 'sedan', pickup: 'suv' };
        const btSelect = document.getElementById('wzBodyTypeSelect');
        const dtImg = document.getElementById('wzDamageTopImg');
        if (btSelect && dtImg) {
            btSelect.addEventListener('change', () => {
                const key = (btSelect.value || 'sedan').toLowerCase();
                const img = btMap[key] || 'sedan';
                dtImg.src = '/img/body-types-top/' + img + '.png';
            });
        }

        // Init
        wzRenderMarkers();
        wzUpdateCount();
    })();

    // ===================================================================
    //  WIZARD — Add tire set helper
    // ===================================================================
    window.wzAddTireSet = function() {
        const list = document.getElementById('wzTireSetsList');
        const idx = list.querySelectorAll('.repeater-item').length;
        const positions = {front_left:'Przód L',front_right:'Przód P',rear_left:'Tył L',rear_right:'Tył P'};
        let tiresHtml = '';
        for (const [pos, label] of Object.entries(positions)) {
            tiresHtml += `<div class="wz-field"><label>${label}</label><input type="hidden" name="tire_sets[${idx}][tires][${pos}][position]" value="${pos}"><input type="text" name="tire_sets[${idx}][tires][${pos}][tread_depth]" placeholder="mm" style="margin-bottom:6px"><input type="text" name="tire_sets[${idx}][tires][${pos}][condition]" placeholder="Stan"></div>`;
        }
        const html = `<div class="repeater-item" data-idx="${idx}" style="background:#fafafb;border:1px solid var(--border-l);border-radius:10px;padding:14px;margin-bottom:12px">
            <div class="wz-grid-3" style="margin-bottom:10px"><div class="wz-field"><label>Numer zestawu</label><input type="number" name="tire_sets[${idx}][set_number]" value="${idx+1}" min="1"></div><div class="wz-field"><label>Typ opon</label><input type="text" name="tire_sets[${idx}][tire_type]" placeholder="Letnie / Zimowe / Całoroczne"></div><div class="wz-field"><label>Felgi</label><input type="text" name="tire_sets[${idx}][rim]" placeholder="Aluminiowe 18''"></div></div>
            <div class="wz-grid-2" style="margin-bottom:10px"><div class="wz-field"><label>Uwagi</label><input type="text" name="tire_sets[${idx}][notes]"></div><div style="display:flex;align-items:center;gap:10px;padding-top:20px"><label class="wz-inline-label"><input type="hidden" name="tire_sets[${idx}][is_mounted]" value="0"><input type="checkbox" name="tire_sets[${idx}][is_mounted]" value="1"> Obecnie zamontowane</label></div></div>
            <div style="font-size:12px;font-weight:700;color:var(--text-2);margin-bottom:8px;text-transform:uppercase;letter-spacing:.3px">Bieżnik poszczególnych kół</div>
            <div class="wz-grid-4">${tiresHtml}</div>
        </div>`;
        list.insertAdjacentHTML('beforeend', html);
        if (window.lucide) lucide.createIcons();
    };

    // ===================================================================
    //  WIZARD — Paint measurement color indicator
    // ===================================================================
    window.wzPaintColor = function(input) {
        const val = parseFloat(input.value) || 0;
        const dot = input.closest('.wz-field')?.querySelector('label span');
        if (!dot) return;
        if (val === 0) dot.style.background = '#d1d5db';
        else if (val <= 150) dot.style.background = '#10b981';
        else if (val <= 300) dot.style.background = '#f59e0b';
        else dot.style.background = '#ef4444';
    };

    // ===================================================================
    //  WIZARD — SEO character counters
    // ===================================================================
    const metaTitleInput = document.querySelector('input[name="meta_title"]');
    const metaDescInput = document.querySelector('textarea[name="meta_description"]');
    if (metaTitleInput) {
        const counter = document.getElementById('wzMetaTitleCount');
        const update = () => { if(counter) counter.textContent = metaTitleInput.value.length; };
        metaTitleInput.addEventListener('input', update);
        update();
    }
    if (metaDescInput) {
        const counter = document.getElementById('wzMetaDescCount');
        const update = () => { if(counter) counter.textContent = metaDescInput.value.length; };
        metaDescInput.addEventListener('input', update);
        update();
    }

    // ===== OTOMOTO IMPORT =====
    // Import z OTOMOTO: z linku albo (tekst != null) z wklejonej treści strony ogłoszenia — ta sama obsługa odpowiedzi.
    window.wzImportOtomoto = async function(tekst = null) {
        const urlInput = document.getElementById('wzOtomotoUrl');
        const btn = document.getElementById(tekst === null ? 'wzOtomotoBtn' : 'wzOtomotoPasteBtn');
        if (!urlInput || !btn) return;

        const url = urlInput.value.trim();
        if (tekst === null && (!url || !url.includes('otomoto.pl'))) {
            wzShowImportStatus('Wklej prawidłowy link z Otomoto.pl albo użyj „Wklej treść”.', 'error');
            return;
        }
        if (tekst !== null && tekst.trim().length < 50) {
            wzShowImportStatus('Wklej całą skopiowaną stronę ogłoszenia z OTOMOTO.', 'error');
            return;
        }
        const etykietaPrzycisku = btn.innerHTML;

        btn.disabled = true;
        btn.style.opacity = '.6';
        btn.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="animation:spin 1s linear infinite"><path d="M21 12a9 9 0 11-6.219-8.56"/></svg> Importuję...';
        wzShowImportStatus('Pobieram dane z Otomoto...', 'info');

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            const res = await fetch(tekst === null ? '{{ route("admin.otomoto.import") }}' : '{{ route("admin.otomoto.paste") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify(tekst === null ? { url } : { text: tekst }),
            });

            const result = await res.json();

            if (!result.success) {
                wzShowImportStatus(result.message || 'Nie udało się zaimportować danych.', 'error');
                return;
            }

            const d = result.data;
            let filled = 0;

            // Helper: fill text/number/textarea field
            function fillField(name, val) {
                if (val === undefined || val === null || val === '') return false;
                const el = document.querySelector(`[name="${name}"]`);
                if (!el) return false;
                el.value = val;
                el.dispatchEvent(new Event('input', {bubbles:true}));
                el.dispatchEvent(new Event('change', {bubbles:true}));
                return true;
            }

            // Helper: match select option by label or value
            function fillSelect(name, val) {
                if (!val) return false;
                const el = document.querySelector(`select[name="${name}"]`);
                if (!el) return false;
                const valLower = val.toString().toLowerCase();
                for (const opt of el.options) {
                    const optText = opt.textContent.toLowerCase().trim();
                    const optVal = opt.value.toLowerCase();
                    if (optText === valLower || optVal === valLower || optText.includes(valLower) || valLower.includes(optText)) {
                        el.value = opt.value;
                        el.dispatchEvent(new Event('change', {bubbles:true}));
                        return true;
                    }
                }
                return false;
            }

            // ═══════ STEP 1: Dane podstawowe ═══════
            // Brand
            let brandWarning = '';
            if (d.brand) {
                if (fillSelect('brand_id', d.brand)) {
                    filled++;
                } else {
                    brandWarning = `Marka "${d.brand}" nie istnieje w systemie — dodaj ją ręcznie lub wybierz z listy.`;
                }
            }

            // Text/number fields
            const step1Fields = {
                'model': d.model,
                'production_year': d.production_year,
                'equipment_version': d.version,
                'price': d.price,
                'currency': d.currency || 'PLN',
                'first_registration': d.first_registration,
                'mileage': d.mileage,
                'engine_capacity': d.engine_capacity,
                'power_hp': d.power_hp,
                'power_kw': d.power_kw,
                'color': d.color,
                'doors': d.doors,
                'seats': d.seats,
                'vin': d.vin,
                'co2_emission': d.co2_emission,
                'description': d.description,
            };
            for (const [name, val] of Object.entries(step1Fields)) {
                if (fillField(name, val)) filled++;
            }

            // Select fields
            if (fillSelect('fuel_type', d.fuel_type)) filled++;
            if (fillSelect('transmission', d.transmission)) filled++;
            if (fillSelect('body_type', d.body_type)) filled++;

            // ═══════ STEP 3: Historia pojazdu ═══════
            if (fillField('country_registration', d.country_registration)) filled++;
            if (d.imported !== undefined) {
                if (fillSelect('business_use', d.imported ? 'Tak' : 'Nie')) filled++;
            }
            if (fillSelect('previous_owners', d.previous_owners)) filled++;
            if (fillField('weight', d.weight)) filled++;
            if (fillField('upholstery', d.upholstery)) filled++;
            if (fillField('color_code', d.color_type)) filled++;

            // ═══════ STEP 4: Serwisowanie ═══════
            if (fillField('fuel_consumption', d.fuel_consumption)) filled++;
            if (fillField('emission_class', d.emission_class)) filled++;

            // ═══════ STEP 5: Dokumenty i sprzedawca ═══════
            // No direct mapping from Otomoto

            // ═══════ STEP 6: Wyposażenie ═══════
            // Equipment comes as flat array of labels from Otomoto
            // The wizard has textareas: equipment[safety], equipment[comfort], etc.
            if (d.equipment && Array.isArray(d.equipment) && d.equipment.length) {
                // First try checkbox-style equipment
                const checkboxes = document.querySelectorAll('input[name="equipment[]"]');
                if (checkboxes.length) {
                    let eqFilled = 0;
                    checkboxes.forEach(cb => {
                        const label = cb.parentElement?.textContent?.trim().toLowerCase();
                        if (d.equipment.some(e => e.toLowerCase() === label)) {
                            cb.checked = true;
                            eqFilled++;
                        }
                    });
                    if (eqFilled > 0) filled += eqFilled;
                }

                // Also fill textarea-style equipment (categories)
                const eqCategories = {
                    'safety': ['ABS','ESP','ASR','Poduszka','Kurtyny','ISOFIX','Kontrola trakcji','Wspomaganie hamowania','System akustyczny','Poduszki boczne'],
                    'comfort': ['Klimatyzacja','Kierownica','Tapicerka','Czujnik deszczu','Elektryczne szyby','Start-Stop','Wspomaganie kierownicy','Ekran dotykowy','Ogranicznik prędkości','Wielofunkcyjna'],
                    'exterior': ['Alufelgi','LED','Światła','Czujnik'],
                    'interior': ['Apple CarPlay','Android Auto','Bluetooth','Radio','USB','Zestaw głośnomówiący','Nawigacja'],
                    'extra': ['Kabel do ładowania']
                };
                // Każda pozycja trafia do pierwszej pasującej kategorii, nierozpoznane do „Dodatkowe” (wcześniej znikały).
                const doKategorii = {};
                d.equipment.forEach(eq => {
                    const kat = Object.keys(eqCategories).find(cat => eqCategories[cat].some(kw => eq.toLowerCase().includes(kw.toLowerCase()))) || 'extra';
                    (doKategorii[kat] ||= []).push(eq);
                });
                for (const [cat, lista] of Object.entries(doKategorii)) {
                    const textarea = document.querySelector(`textarea[name="equipment[${cat}]"]`);
                    if (!textarea) continue;
                    textarea.value = lista.join('\n');
                    textarea.dispatchEvent(new Event('input', {bubbles:true}));
                    filled++;
                }
            }

            // ═══════ STEP 11: SEO ═══════
            if (d.meta_title) {
                const mtEl = document.getElementById('wzMetaTitle');
                if (mtEl) { mtEl.value = d.meta_title; mtEl.dispatchEvent(new Event('input')); filled++; }
            }
            if (d.meta_description) {
                const mdEl = document.getElementById('wzMetaDesc');
                if (mdEl) { mdEl.value = d.meta_description; mdEl.dispatchEvent(new Event('input')); filled++; }
            }
            if (d.focus_keyword) {
                const fkEl = document.getElementById('wzFocusKw');
                if (fkEl) { fkEl.value = d.focus_keyword; fkEl.dispatchEvent(new Event('input')); filled++; }
            }

            // Rebuild title & SEO
            if (typeof wzRebuildTitle === 'function') wzRebuildTitle();
            if (typeof wzSeoAnalyze === 'function') setTimeout(wzSeoAnalyze, 200);

            // Re-init icons
            if (window.lucide) lucide.createIcons();

            if (brandWarning) {
                wzShowImportStatus(`✓ Zaimportowano ${filled} pól z Otomoto. ⚠ ${brandWarning}`, 'error');
            } else {
                wzShowImportStatus(`✓ Zaimportowano ${filled} pól z Otomoto. Sprawdź dane we wszystkich krokach i uzupełnij brakujące.`, 'success');
            }

        } catch (err) {
            wzShowImportStatus('Błąd sieci — spróbuj ponownie. ' + err.message, 'error');
        } finally {
            btn.disabled = false;
            btn.style.opacity = '';
            btn.innerHTML = etykietaPrzycisku;
            if (window.lucide) lucide.createIcons();
        }
    };

    // „Wklej treść”: pokazuje pole na skopiowaną stronę ogłoszenia i wczytuje z niej dane.
    (function () {
        const przelacznik = document.getElementById('wzOtomotoPasteToggle');
        const panel = document.getElementById('wzOtomotoPaste');
        if (!przelacznik || !panel) return;
        przelacznik.addEventListener('click', () => {
            panel.hidden = !panel.hidden;
            przelacznik.setAttribute('aria-expanded', String(!panel.hidden));
            if (!panel.hidden) document.getElementById('wzOtomotoText').focus();
        });
        document.getElementById('wzOtomotoPasteBtn').addEventListener('click', () => wzImportOtomoto(document.getElementById('wzOtomotoText').value));
    })();

    function wzShowImportStatus(msg, type) {
        const el = document.getElementById('wzOtomotoStatus');
        if (!el) return;
        el.style.display = '';
        el.style.color = type === 'error' ? '#dc2626' : type === 'success' ? '#059669' : '#6366f1';
        el.textContent = msg;
    }

    // ===== SEO ANALYSIS (Yoast-style) =====
    window.wzSeoAnalyze = function() {
        const kw = (document.getElementById('wzFocusKw')?.value || '').trim().toLowerCase();
        const title = (document.getElementById('wzMetaTitle')?.value || '').trim();
        const desc = (document.getElementById('wzMetaDesc')?.value || '').trim();
        const slug = '{{ $car?->slug ?? '' }}';

        // --- Character bars ---
        const titleLen = title.length;
        const descLen = desc.length;

        // Title bar
        const titleBar = document.getElementById('wzMetaTitleBar');
        const titleCount = document.getElementById('wzMetaTitleCount');
        if (titleBar && titleCount) {
            const pct = Math.min(titleLen / 70 * 100, 100);
            const color = titleLen === 0 ? '#e5e7eb' : titleLen <= 30 ? '#ef4444' : titleLen <= 49 ? '#f59e0b' : titleLen <= 60 ? '#10b981' : titleLen <= 70 ? '#f59e0b' : '#ef4444';
            titleBar.style.width = pct + '%';
            titleBar.style.background = color;
            titleCount.textContent = titleLen + ' / 70 znaków';
            titleCount.style.color = color === '#10b981' ? '#10b981' : color === '#f59e0b' ? '#f59e0b' : titleLen === 0 ? 'var(--text-3)' : '#ef4444';
        }

        // Desc bar
        const descBar = document.getElementById('wzMetaDescBar');
        const descCount = document.getElementById('wzMetaDescCount');
        if (descBar && descCount) {
            const pct = Math.min(descLen / 160 * 100, 100);
            const color = descLen === 0 ? '#e5e7eb' : descLen <= 70 ? '#ef4444' : descLen <= 119 ? '#f59e0b' : descLen <= 155 ? '#10b981' : '#f59e0b';
            descBar.style.width = pct + '%';
            descBar.style.background = color;
            descCount.textContent = descLen + ' / 160 znaków';
            descCount.style.color = color === '#10b981' ? '#10b981' : color === '#f59e0b' ? '#f59e0b' : descLen === 0 ? 'var(--text-3)' : '#ef4444';
        }

        // --- SERP preview ---
        const serpTitle = document.getElementById('wzSerpTitle');
        const serpDesc = document.getElementById('wzSerpDesc');
        if (serpTitle) serpTitle.textContent = title || 'Tytuł strony';
        if (serpDesc) serpDesc.textContent = desc || 'Opis strony w wynikach wyszukiwania...';

        // --- SEO Checks ---
        const checks = [];
        const kwLower = kw;

        if (kw) {
            // Keyword in title
            const kwInTitle = title.toLowerCase().includes(kwLower);
            checks.push({ ok: kwInTitle ? 'green' : 'red', text: kwInTitle ? 'Focus keyword znajduje się w tytule' : 'Focus keyword nie występuje w tytule' });

            // Keyword in description
            const kwInDesc = desc.toLowerCase().includes(kwLower);
            checks.push({ ok: kwInDesc ? 'green' : 'red', text: kwInDesc ? 'Focus keyword znajduje się w opisie' : 'Focus keyword nie występuje w opisie' });

            // Keyword in URL
            if (slug) {
                const kwInSlug = slug.toLowerCase().includes(kwLower.replace(/\s+/g, '-'));
                checks.push({ ok: kwInSlug ? 'green' : 'orange', text: kwInSlug ? 'Focus keyword znajduje się w URL' : 'Focus keyword nie występuje w URL' });
            }
        } else {
            checks.push({ ok: 'red', text: 'Nie ustawiono focus keyword' });
        }

        // Title length
        if (titleLen === 0) {
            checks.push({ ok: 'red', text: 'Brak meta title' });
        } else if (titleLen < 30) {
            checks.push({ ok: 'red', text: 'Meta title jest za krótki (' + titleLen + ' znaków — zalecane 50-60)' });
        } else if (titleLen <= 49) {
            checks.push({ ok: 'orange', text: 'Meta title mógłby być dłuższy (' + titleLen + ' znaków — optymalnie 50-60)' });
        } else if (titleLen <= 60) {
            checks.push({ ok: 'green', text: 'Meta title ma optymalną długość (' + titleLen + ' znaków)' });
        } else {
            checks.push({ ok: 'orange', text: 'Meta title jest nieco za długi (' + titleLen + ' znaków — optymalnie 50-60)' });
        }

        // Desc length
        if (descLen === 0) {
            checks.push({ ok: 'red', text: 'Brak meta description' });
        } else if (descLen < 70) {
            checks.push({ ok: 'red', text: 'Meta description jest za krótki (' + descLen + ' znaków — zalecane 120-155)' });
        } else if (descLen <= 119) {
            checks.push({ ok: 'orange', text: 'Meta description mógłby być dłuższy (' + descLen + ' znaków — optymalnie 120-155)' });
        } else if (descLen <= 155) {
            checks.push({ ok: 'green', text: 'Meta description ma optymalną długość (' + descLen + ' znaków)' });
        } else {
            checks.push({ ok: 'orange', text: 'Meta description jest nieco za długi (' + descLen + ' znaków — optymalnie 120-155)' });
        }

        // Render checks
        const container = document.getElementById('wzSeoChecks');
        if (container) {
            const colors = { green: '#10b981', orange: '#f59e0b', red: '#ef4444' };
            container.innerHTML = checks.map(c =>
                `<div style="display:flex;align-items:center;gap:8px;padding:8px 12px;background:${c.ok==='green'?'#f0fdf4':c.ok==='orange'?'#fffbeb':'#fef2f2'};border-radius:8px;border:1px solid ${c.ok==='green'?'#bbf7d0':c.ok==='orange'?'#fde68a':'#fecaca'}">
                    <span style="width:8px;height:8px;border-radius:50%;background:${colors[c.ok]};flex-shrink:0"></span>
                    <span style="font-size:12.5px;font-weight:500;color:${c.ok==='green'?'#166534':c.ok==='orange'?'#92400e':'#991b1b'}">${c.text}</span>
                </div>`
            ).join('');
        }

        // Overall score dot
        const dot = document.getElementById('wzSeoScoreDot');
        if (dot) {
            const greens = checks.filter(c => c.ok === 'green').length;
            const reds = checks.filter(c => c.ok === 'red').length;
            const ratio = checks.length ? greens / checks.length : 0;
            dot.style.background = reds > 0 ? (ratio >= 0.5 ? '#f59e0b' : '#ef4444') : '#10b981';
        }
    };

    // Run on load
    setTimeout(wzSeoAnalyze, 200);

})();
</script>
@endpush
