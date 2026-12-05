@extends('admin.layouts.app')
@section('title','Prezentacja 360°')
@section('content')
<style>
.sh-card{background:#fff;border:1px solid var(--border-l,#eef1f6);border-radius:14px;padding:20px 22px;margin-bottom:14px}
.sh-card h2{font-size:15.5px;font-weight:800;margin:0 0 4px;display:flex;align-items:center;gap:8px}
.sh-card .sub{font-size:13px;color:var(--text-3,#6b7280);line-height:1.5;margin-bottom:14px;max-width:760px}
.sh-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:14px}
.sh-state{display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:700;border-radius:999px;padding:4px 10px;margin-bottom:12px}
.sh-state.ok{background:#f0fdf6;color:#047857}.sh-state.wait{background:#eff6ff;color:#1d4ed8}.sh-state.bad{background:#fef2f2;color:#b91c1c}.sh-state.none{background:#f3f4f6;color:#4b5563}
.sh-prev{aspect-ratio:16/10;border-radius:10px;background:#f6f8fc;border:1px solid #e5edfa;overflow:hidden;display:grid;place-items:center;margin-bottom:12px;color:#94a3b8;font-size:12.5px}
.sh-prev img{width:100%;height:100%;object-fit:cover;display:block}
.sh-actions{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
.sh-bar{height:6px;background:#eef2f7;border-radius:99px;overflow:hidden;margin-top:10px;display:none}
.sh-bar span{display:block;height:100%;width:0;background:#0066ff;transition:width .2s}
.sh-msg{font-size:12.5px;color:#4b5563;margin-top:8px;min-height:18px}
.sh-msg.bad{color:#b91c1c}
.sh-hint{font-size:12px;color:#6b7280;margin-top:10px;line-height:1.5}
.sh-file{position:absolute;width:1px;height:1px;opacity:0;pointer-events:none}
</style>

@php
    $stan = function ($side) use ($s) {
        $st = $s->{$side . '_frames_status'};
        if ($st === 'ready') return ['ok', 'Gotowe: ' . (int) $s->{$side . '_frames_count'} . ' klatek'];
        if (in_array($st, ['pending', 'processing'], true)) return ['wait', 'Przetwarzanie filmu…'];
        if ($st === 'failed') return ['bad', 'Błąd przetwarzania'];
        return null;
    };
    $zew = $stan('exterior');
    $wew = $stan('interior') ?? ($s->interior_pano_path ? ['ok', 'Gotowe: panorama 360°'] : null);
    $plakat = $s->poster();
    $plakatWew = $s->hasFrames('interior') ? ($s->frameUrls('interior')[0] ?? null) : ($s->interior_pano_path ? route('panorama.showcase') . '?v=' . $s->updated_at?->timestamp : null);
@endphp

<div class="sh-card">
    <h2><i data-lucide="rotate-3d"></i> Prezentacja 360° na stronach „O nas” i „CertiCheck”</h2>
    <div class="sub">Widok 360° z zewnątrz i wnętrza dla tych dwóch stron wgrywasz tutaj, osobno od ogłoszeń. Usunięcie albo zmiana ogłoszenia go nie rusza.
        Dopóki pole jest puste, strona pokazuje 360° z ogłoszenia, tak jak dotąd.</div>
    <form method="POST" action="{{ route('admin.showcase.label') }}" class="sh-actions" style="margin-bottom:12px">@csrf
        <input type="text" name="label" value="{{ $s->label }}" maxlength="80" placeholder="Podpis pod widokiem, np. BMW 216d" style="flex:1;min-width:240px;max-width:420px;padding:9px 13px;border:1px solid var(--border,#e5e7eb);border-radius:9px;font-size:13px">
        <button class="btn btn-outline btn-sm"><i data-lucide="check"></i> Zapisz podpis</button>
    </form>
    <div class="sh-actions">
        <a href="{{ route('about') }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm"><i data-lucide="external-link"></i> Strona „O nas”</a>
        <a href="{{ route('certicheck.landing') }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm"><i data-lucide="external-link"></i> Strona „CertiCheck”</a>
    </div>
</div>

<div class="sh-grid">
    <div class="sh-card" data-box="exterior">
        <h2><i data-lucide="car"></i> Z zewnątrz</h2>
        <div class="sub">Film z obejścia auta dookoła (MP4, MOV, WebM, do 500 MB). Z filmu powstają klatki do obracania, jak w ogłoszeniach.</div>
        @if($zew)<span class="sh-state {{ $zew[0] }}" data-state>{{ $zew[1] }}</span>@else<span class="sh-state none" data-state>Brak, strony pokazują 360° z ogłoszenia</span>@endif
        @if($s->exterior_frames_error)<div class="sh-msg bad">{{ $s->exterior_frames_error }}</div>@endif
        <div class="sh-prev">@if($plakat)<img src="{{ $plakat }}" alt="Pierwsza klatka widoku z zewnątrz">@else Brak podglądu @endif</div>
        <div class="sh-actions">
            <label class="btn btn-dark btn-sm"><i data-lucide="upload"></i> {{ $zew ? 'Zmień film' : 'Wgraj film' }}
                <input class="sh-file" type="file" accept="video/mp4,video/quicktime,video/webm,video/x-msvideo,video/x-matroska" data-field="exterior_video_file"></label>
            @if($zew)
            <form method="POST" action="{{ route('admin.showcase.clear') }}" onsubmit="return confirm('Usunąć widok z zewnątrz? Strony wrócą do 360° z ogłoszenia.')">@csrf<input type="hidden" name="side" value="exterior">
                <button class="btn btn-outline btn-sm" style="color:#dc2626;border-color:#fecaca"><i data-lucide="trash-2"></i> Usuń</button></form>
            @endif
        </div>
        <div class="sh-bar"><span></span></div><div class="sh-msg" data-msg></div>
    </div>

    <div class="sh-card" data-box="interior">
        <h2><i data-lucide="armchair"></i> Wnętrze</h2>
        <div class="sub">Panorama 360° wnętrza (zdjęcie sferyczne JPG, proporcje 2:1, do 25 MB) albo film z obrotu w środku auta. Nowy plik zastępuje poprzedni.</div>
        @if($wew)<span class="sh-state {{ $wew[0] }}" data-state>{{ $wew[1] }}</span>@else<span class="sh-state none" data-state>Brak, strony pokazują 360° z ogłoszenia</span>@endif
        @if($s->interior_frames_error)<div class="sh-msg bad">{{ $s->interior_frames_error }}</div>@endif
        <div class="sh-prev">@if($plakatWew)<img src="{{ $plakatWew }}" alt="Podgląd wnętrza">@else Brak podglądu @endif</div>
        <div class="sh-actions">
            <label class="btn btn-dark btn-sm"><i data-lucide="image-up"></i> Wgraj panoramę
                <input class="sh-file" type="file" accept="image/jpeg,image/png,image/webp" data-field="pano360_image"></label>
            <label class="btn btn-outline btn-sm"><i data-lucide="video"></i> Wgraj film
                <input class="sh-file" type="file" accept="video/mp4,video/quicktime,video/webm,video/x-msvideo,video/x-matroska" data-field="interior_video_file"></label>
            @if($wew)
            <form method="POST" action="{{ route('admin.showcase.clear') }}" onsubmit="return confirm('Usunąć widok wnętrza? Strony wrócą do 360° z ogłoszenia.')">@csrf<input type="hidden" name="side" value="interior">
                <button class="btn btn-outline btn-sm" style="color:#dc2626;border-color:#fecaca"><i data-lucide="trash-2"></i> Usuń</button></form>
            @endif
        </div>
        <div class="sh-bar"><span></span></div><div class="sh-msg" data-msg></div>
        <div class="sh-hint">Na stronie wnętrze wczytuje się razem ze stroną, więc po przełączeniu na „Wnętrze” jest od razu gotowe.</div>
    </div>
</div>

<script>
(function(){
 var CSRF = document.querySelector('meta[name="csrf-token"]').content, CHUNK = 5 * 1024 * 1024;
 var LIMIT = { exterior_video_file: 500, interior_video_file: 500, pano360_image: 25 };
 function post(url, fd, onProgress){
  return new Promise(function(ok, fail){
   var x = new XMLHttpRequest(); x.open('POST', url); x.setRequestHeader('X-CSRF-TOKEN', CSRF); x.setRequestHeader('Accept', 'application/json');
   if(onProgress) x.upload.onprogress = function(e){ if(e.lengthComputable) onProgress(e.loaded / e.total); };
   x.onload = function(){ var j = {}; try { j = JSON.parse(x.responseText); } catch(e){} ok({ status: x.status, json: j }); };
   x.onerror = function(){ fail(new Error('Brak połączenia z serwerem.')); };
   x.send(fd);
  });
 }
 async function upload(file, field, box){
  var bar = box.querySelector('.sh-bar'), fill = bar.querySelector('span'), msg = box.querySelector('[data-msg]');
  msg.className = 'sh-msg'; bar.style.display = 'block';
  if(file.size > LIMIT[field] * 1024 * 1024){ msg.className = 'sh-msg bad'; msg.textContent = 'Plik jest za duży. Maksymalnie ' + LIMIT[field] + ' MB.'; return; }
  var id = 'sh' + Date.now().toString(36) + Math.random().toString(36).slice(2, 10), offset = 0, path = null, tries = 0;
  while(path === null){
   var end = Math.min(offset + CHUNK, file.size), fd = new FormData();
   fd.append('upload_id', id); fd.append('kind', field); fd.append('offset', offset); fd.append('size', file.size); fd.append('name', file.name);
   fd.append('chunk', file.slice(offset, end), 'chunk.bin');
   msg.textContent = 'Wysyłam: ' + Math.round(offset / file.size * 100) + '%';
   var r;
   try { r = await post('{{ route('admin.uploads.chunk') }}', fd, function(f){ fill.style.width = ((offset + f * (end - offset)) / file.size * 100) + '%'; }); }
   catch(e){ if(++tries > 5){ msg.className = 'sh-msg bad'; msg.textContent = e.message; return; } await new Promise(function(t){ setTimeout(t, 2000); }); continue; }
   if(r.status === 409 && r.json.resume_from != null){ offset = r.json.resume_from; continue; }
   if(r.status >= 400 || !r.json.success){ msg.className = 'sh-msg bad'; msg.textContent = r.json.message || ('Błąd ' + r.status); return; }
   tries = 0;
   if(r.json.done && r.json.path){ path = r.json.path; break; }
   offset = r.json.received != null ? r.json.received : end;
  }
  fill.style.width = '100%'; msg.textContent = 'Zapisuję…';
  var fd2 = new FormData(); fd2.append('field', field); fd2.append('path', path);
  var a = await post('{{ route('admin.showcase.attach') }}', fd2);
  if(!a.json.success){ msg.className = 'sh-msg bad'; msg.textContent = a.json.message || 'Nie udało się zapisać pliku.'; return; }
  if(field === 'pano360_image'){ location.reload(); return; }
  msg.textContent = 'Wgrane. Przetwarzam film na klatki, to trwa zwykle 1–3 minuty…';
  poll(field === 'interior_video_file' ? 'interior' : 'exterior', msg);
 }
 function poll(side, msg){
  setTimeout(async function(){
   var r = await fetch('{{ route('admin.showcase.status') }}', { headers: { Accept: 'application/json' } }).then(function(x){ return x.json(); }).catch(function(){ return null; });
   var st = r && r[side] && r[side].status;
   if(st === 'ready'){ location.reload(); return; }
   if(st === 'failed'){ msg.className = 'sh-msg bad'; msg.textContent = 'Nie udało się przetworzyć filmu: ' + (r[side].error || 'nieznany błąd'); return; }
   poll(side, msg);
  }, 4000);
 }
 document.querySelectorAll('.sh-file').forEach(function(inp){
  inp.addEventListener('change', function(){ if(inp.files[0]) upload(inp.files[0], inp.getAttribute('data-field'), inp.closest('[data-box]')); inp.value = ''; });
 });
 @foreach(['exterior','interior'] as $side)
  @if($s->isProcessing($side)) poll('{{ $side }}', document.querySelector('[data-box="{{ $side }}"] [data-msg]')); @endif
 @endforeach
})();
</script>
@endsection
