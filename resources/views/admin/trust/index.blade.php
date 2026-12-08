@extends('admin.layouts.app')
@section('title','Opinie i wydania')
@section('content')
<style>
.tr-card{background:#fff;border:1px solid var(--border-l,#eef1f6);border-radius:14px;padding:20px 22px;margin-bottom:14px}
.tr-card h2{font-size:15.5px;font-weight:800;margin:0 0 4px;display:flex;align-items:center;gap:8px}
.tr-card .sub{font-size:13px;color:var(--text-3,#6b7280);line-height:1.5;margin-bottom:16px;max-width:760px}
.tr-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:0 14px}
.tr-actions{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
.tr-photos{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:14px;margin-top:18px}
.tr-photo{border:1px solid #e5edfa;border-radius:12px;overflow:hidden;background:#f8fafc}
.tr-photo img{display:block;width:100%;aspect-ratio:4/5;object-fit:cover}
.tr-photo.ukryte img{opacity:.35}
.tr-photo-body{padding:10px}
.tr-photo-body .field{margin-bottom:8px}
.tr-reviews{display:grid;gap:12px;margin-top:18px}
.tr-review{border:1px solid #e5edfa;border-radius:12px;padding:14px;background:#f8fafc}
.tr-review.ukryte{opacity:.6}
.tr-check{display:inline-flex;align-items:center;gap:6px;font-size:12.5px;color:var(--text-2,#374151)}
.tr-badge{display:inline-block;font-size:11px;font-weight:700;border-radius:999px;padding:2px 8px;background:#f3f4f6;color:#6b7280;margin-left:6px}
.tr-move{display:inline-flex;gap:4px}
.tr-move form{display:inline}
</style>

<div class="tr-card">
    <h2><i data-lucide="star"></i> Ocena Google i linki</h2>
    <div class="sub">Ocena i liczba opinii pokazują się na stronie głównej pod przyciskiem „Przeglądaj ofertę” i przy opiniach. Przepisz je z wizytówki Google. Pusty link do Facebooka = przycisk „Zobacz więcej na Facebooku” się nie pokazuje.</div>
    <form method="POST" action="{{ route('admin.trust.settings') }}">@csrf
        <div class="tr-row">
            <div class="field"><label for="google_rating">Ocena Google</label><input id="google_rating" name="google_rating" inputmode="decimal" value="{{ old('google_rating', isset($settings['google_rating']) ? str_replace('.', ',', $settings['google_rating']) : '') }}" placeholder="np. 5,0"></div>
            <div class="field"><label for="google_count">Liczba opinii</label><input id="google_count" name="google_count" inputmode="numeric" value="{{ old('google_count', $settings['google_count'] ?? '') }}" placeholder="np. 17"></div>
        </div>
        <div class="tr-row">
            <div class="field"><label for="google_url">Link do wizytówki Google</label><input id="google_url" name="google_url" type="url" value="{{ old('google_url', $settings['google_url'] ?? '') }}" placeholder="https://www.google.com/maps/…"></div>
            <div class="field"><label for="facebook_url">Link do Facebooka</label><input id="facebook_url" name="facebook_url" type="url" value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}" placeholder="https://www.facebook.com/…"></div>
        </div>
        @if($errors->hasAny(['google_rating','google_count','google_url','facebook_url']))<p style="color:#b91c1c;font-size:13px;margin:0 0 10px">{{ $errors->first() }}</p>@endif
        <button class="btn btn-blue btn-sm"><i data-lucide="check"></i> Zapisz</button>
        <a href="{{ route('home') }}#opinie" target="_blank" rel="noopener" class="btn btn-outline btn-sm"><i data-lucide="external-link"></i> Zobacz na stronie</a>
    </form>
</div>

<div class="tr-card">
    <h2><i data-lucide="camera"></i> Zdjęcia z wydań aut <span class="tr-badge">na stronie {{ min(6, $handovers->where('is_visible', true)->count()) }} z 6</span></h2>
    <div class="sub">Strona główna pokazuje 6 pierwszych widocznych zdjęć, nowe dodaje się na początek. Najlepiej zdjęcie pionowe (4:5). Przed wgraniem zasłoń albo rozmaż tablicę rejestracyjną. Podpis jest opcjonalny, np. „Ford Kuga · listopad 2026”.</div>
    <form method="POST" action="{{ route('admin.trust.handovers.store') }}" enctype="multipart/form-data" class="tr-actions">@csrf
        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required>
        <input type="text" name="caption" maxlength="80" placeholder="Podpis (opcjonalnie)" style="flex:1;min-width:220px;max-width:360px;padding:9px 13px;border:1px solid var(--border,#e5e7eb);border-radius:9px;font-size:13px">
        <button class="btn btn-blue btn-sm"><i data-lucide="upload"></i> Dodaj zdjęcie</button>
    </form>
    @error('photo')<p style="color:#b91c1c;font-size:13px;margin:8px 0 0">{{ $message }}</p>@enderror

    <div class="tr-photos">
        @foreach($handovers as $h)
            <div class="tr-photo {{ $h->is_visible ? '' : 'ukryte' }}">
                <img src="{{ $h->url }}" alt="" loading="lazy">
                <div class="tr-photo-body">
                    <form method="POST" action="{{ route('admin.trust.handovers.update', $h) }}">@csrf @method('PATCH')
                        <div class="field"><input name="caption" value="{{ $h->caption }}" maxlength="80" placeholder="Podpis (opcjonalnie)" aria-label="Podpis zdjęcia"></div>
                        <div class="tr-actions">
                            <label class="tr-check"><input type="checkbox" name="is_visible" value="1" @checked($h->is_visible)> Widoczne</label>
                            <button class="btn btn-outline btn-sm">Zapisz</button>
                        </div>
                    </form>
                    <div class="tr-actions" style="margin-top:8px">
                        <span class="tr-move">
                            <form method="POST" action="{{ route('admin.trust.handovers.move', $h) }}">@csrf<input type="hidden" name="kierunek" value="gora"><button class="btn btn-outline btn-sm" title="Wyżej" aria-label="Przesuń wyżej" @disabled($loop->first)><i data-lucide="arrow-left"></i></button></form>
                            <form method="POST" action="{{ route('admin.trust.handovers.move', $h) }}">@csrf<input type="hidden" name="kierunek" value="dol"><button class="btn btn-outline btn-sm" title="Niżej" aria-label="Przesuń niżej" @disabled($loop->last)><i data-lucide="arrow-right"></i></button></form>
                        </span>
                        <form method="POST" action="{{ route('admin.trust.handovers.destroy', $h) }}" onsubmit="return confirm('Usunąć to zdjęcie?')" style="margin-left:auto">@csrf @method('DELETE')<button class="btn btn-ghost-red btn-sm" aria-label="Usuń zdjęcie"><i data-lucide="trash-2"></i></button></form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="tr-card">
    <h2><i data-lucide="message-square-quote"></i> Opinie z Google <span class="tr-badge">na stronie {{ min(6, $reviews->where('is_visible', true)->count()) }} z 6</span></h2>
    <div class="sub">Przepisuj tylko prawdziwe opinie z wizytówki Google, bez zmian w treści. Autora podpisz tak jak w Google albo imieniem i pierwszą literą nazwiska. Strona główna pokazuje 6 pierwszych widocznych.</div>
    <form method="POST" action="{{ route('admin.trust.reviews.store') }}">@csrf
        <div class="tr-row">
            <div class="field"><label for="author">Autor</label><input id="author" name="author" maxlength="80" value="{{ old('author') }}" placeholder="np. Anna K." required></div>
            <div class="field"><label for="rating">Ocena</label><select id="rating" name="rating">@for($g = 5; $g >= 1; $g--)<option value="{{ $g }}" @selected((int) old('rating', 5) === $g)>{{ $g }} ★</option>@endfor</select></div>
        </div>
        <div class="field"><label for="body">Treść opinii</label><textarea id="body" name="body" maxlength="2000" required>{{ old('body') }}</textarea></div>
        @if($errors->hasAny(['author','rating','body']))<p style="color:#b91c1c;font-size:13px;margin:0 0 10px">{{ $errors->first() }}</p>@endif
        <button class="btn btn-blue btn-sm"><i data-lucide="plus"></i> Dodaj opinię</button>
    </form>

    <div class="tr-reviews">
        @foreach($reviews as $r)
            <div class="tr-review {{ $r->is_visible ? '' : 'ukryte' }}">
                <form method="POST" action="{{ route('admin.trust.reviews.update', $r) }}">@csrf @method('PATCH')
                    <div class="tr-row">
                        <div class="field"><label>Autor</label><input name="author" maxlength="80" value="{{ $r->author }}" required></div>
                        <div class="field"><label>Ocena</label><select name="rating">@for($g = 5; $g >= 1; $g--)<option value="{{ $g }}" @selected($r->rating === $g)>{{ $g }} ★</option>@endfor</select></div>
                    </div>
                    <div class="field"><label>Treść opinii</label><textarea name="body" maxlength="2000" required>{{ $r->body }}</textarea></div>
                    <div class="tr-actions">
                        <label class="tr-check"><input type="checkbox" name="is_visible" value="1" @checked($r->is_visible)> Widoczna</label>
                        <button class="btn btn-outline btn-sm">Zapisz</button>
                    </div>
                </form>
                <div class="tr-actions" style="margin-top:8px">
                    <span class="tr-move">
                        <form method="POST" action="{{ route('admin.trust.reviews.move', $r) }}">@csrf<input type="hidden" name="kierunek" value="gora"><button class="btn btn-outline btn-sm" title="Wyżej" aria-label="Przesuń wyżej" @disabled($loop->first)><i data-lucide="arrow-up"></i></button></form>
                        <form method="POST" action="{{ route('admin.trust.reviews.move', $r) }}">@csrf<input type="hidden" name="kierunek" value="dol"><button class="btn btn-outline btn-sm" title="Niżej" aria-label="Przesuń niżej" @disabled($loop->last)><i data-lucide="arrow-down"></i></button></form>
                    </span>
                    <form method="POST" action="{{ route('admin.trust.reviews.destroy', $r) }}" onsubmit="return confirm('Usunąć tę opinię?')" style="margin-left:auto">@csrf @method('DELETE')<button class="btn btn-ghost-red btn-sm" aria-label="Usuń opinię"><i data-lucide="trash-2"></i></button></form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
