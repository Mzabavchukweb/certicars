'use strict';
const $=(s,r=document)=>r.querySelector(s), $$=(s,r=document)=>[...r.querySelectorAll(s)];
const esc=v=>String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const norm=v=>String(v??'').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replace(/ł/g,'l').trim();
const number=v=>Number(String(v??'').replace(/\s/g,'').replace(',','.'));
const fmt=v=>new Intl.NumberFormat('pl-PL',{maximumFractionDigits:0}).format(number(v)||0);
const uid=()=>globalThis.crypto?.randomUUID?.()||'id-'+Date.now()+'-'+Math.random().toString(36).slice(2);
const paths={
'check':'<path d="m5 12 4 4L19 6"/>','check-circle':'<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>','circle':'<circle cx="12" cy="12" r="8"/>','arrow':'<path d="M4 12h16m-6-6 6 6-6 6"/>','arrow-left':'<path d="M20 12H4m6-6-6 6 6 6"/>','chevron':'<path d="m6 9 6 6 6-6"/>','x':'<path d="m6 6 12 12M6 18 18 6"/>','plus':'<path d="M12 5v14M5 12h14"/>','save':'<path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h12l4 4v12a2 2 0 0 1-2 2Z"/><path d="M7 3v6h10V3M7 21v-8h10v8"/>','folder':'<path d="M3 7V5a2 2 0 0 1 2-2h5l2 3h7a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/>','eye':'<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>','expand':'<path d="M8 3H3v5m13-5h5v5M3 16v5h5m8 0h5v-5"/>','download':'<path d="M12 3v12m-4-4 4 4 4-4M4 16v4h16v-4"/>','upload':'<path d="M12 16V4m-4 4 4-4 4 4M4 16v4h16v-4"/>','car':'<path d="m5 7 2-4h10l2 4 2 3v8H3v-8Z"/><path d="M5 7h14M3 12h18M5 18v3m14-3v3M6 15h2m8 0h2"/>','gauge':'<path d="M4 19a10 10 0 1 1 16 0M12 13l5-5"/><circle cx="12" cy="13" r="1"/>','fuel':'<path d="M3 21V4h10v17M3 10h10M1 21h14M13 12h2l1 2v4a2 2 0 0 0 4 0V8l-3-3M18 6v4h2"/>','gear':'<circle cx="6" cy="4" r="2"/><circle cx="18" cy="4" r="2"/><circle cx="6" cy="20" r="2"/><circle cx="18" cy="20" r="2"/><path d="M6 6v12M18 6v12M6 12h12"/>','calendar':'<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 11h18M7 15h2m4 0h2m-8 3h2"/>','image':'<rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8" cy="8" r="1.5"/><path d="m3 17 5-5 4 4 4-6 5 7"/>','images':'<rect x="7" y="3" width="14" height="14" rx="2"/><path d="M3 7v12a2 2 0 0 0 2 2h12M7 14l4-4 3 3 3-4 4 5"/>','shield':'<path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6Z"/><path d="m8 12 3 3 5-6"/>','file':'<path d="M14 2H5v20h14V7Z"/><path d="M14 2v5h5M8 12h8m-8 4h8"/>','history':'<path d="M3 11a9 9 0 1 1 2 7M3 5v6h6m3-5v6l4 2"/>','settings':'<path d="M4 6h16M4 12h16M4 18h16"/><rect x="7" y="3" width="4" height="6" rx="1" fill="white"/><rect x="14" y="9" width="4" height="6" rx="1" fill="white"/><rect x="6" y="15" width="4" height="6" rx="1" fill="white"/>','globe':'<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c-5 5-5 13 0 18 5-5 5-13 0-18Z"/>','truck':'<path d="M3 5h11v12H3Zm11 5h4l3 4v3h-7"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>','wallet':'<path d="M20 8H6a3 3 0 0 1 0-6h11v6M3 5v14a2 2 0 0 0 2 2h15V8m0 4h-4a2 2 0 0 0 0 4h4"/>','lock':'<rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V6a4 4 0 0 1 8 0v4M12 14v3"/>','search':'<circle cx="10" cy="10" r="6.5"/><path d="m15 15 6 6"/>','star':'<path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9Z"/>','trash':'<path d="M3 6h18M5 6l1 15h12l1-15M9 6V3h6v3m-5 4v7m4-7v7"/>','info':'<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7h.01"/>','monitor':'<rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8m-4-4v4"/>','smartphone':'<rect x="6" y="2" width="12" height="20" rx="2"/><path d="M10 5h4m-3 14h2"/>','wrench':'<path d="M14 6a5 5 0 0 0-6 6l-5 5a3 3 0 0 0 4 4l5-5a5 5 0 0 0 6-6l-3 3-3-3Z"/>','copy':'<rect x="8" y="8" width="13" height="13" rx="2"/><path d="M16 8V3H3v13h5"/>','video':'<rect x="3" y="5" width="13" height="14" rx="2"/><path d="m16 10 5-3v10l-5-3"/>','clock':'<circle cx="12" cy="12" r="9"/><path d="M12 6v6l4 2"/>','edit':'<path d="m15 4 5 5M3 21l5-1L21 7l-5-5L3 15Z"/>','tyre':'<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><path d="M12 3v4m0 10v4M3 12h4m10 0h4"/>','paint':'<path d="M4 3h13v6H4zM17 6h4v7h-9v3M10 16h4v6h-4z"/>','key':'<circle cx="8" cy="8" r="5"/><path d="m12 12 9 9m-5-5 3-3m-6 0 3-3"/>'};
function icon(name,extra=''){return `<svg class="ico ${extra}" viewBox="0 0 24 24" aria-hidden="true">${paths[name]||paths.file}</svg>`}
function hydrateIcons(r=document){$$('[data-icon]',r).forEach(e=>{e.outerHTML=icon(e.dataset.icon)})}
const equipmentGroups={
  "Bezpieczeństwo": [
    "ABS",
    "ESP",
    "Poduszka powietrzna kierowcy",
    "Poduszka powietrzna pasażera",
    "Kurtyny powietrzne boczne",
    "Mocowania ISOFIX",
    "Asystent pasa ruchu",
    "Monitorowanie martwego pola",
    "System awaryjnego hamowania",
    "Rozpoznawanie znaków",
    "Czujniki ciśnienia w oponach",
    "Asystent ruszania pod górę",
    "Alarm"
  ],
  "Komfort i multimedia": [
    "Klimatyzacja automatyczna",
    "Podgrzewane fotele przednie",
    "Fabryczne radio z odtwarzaczem CD",
    "Port USB i wejście AUX",
    "Wyświetlacz informacji pokładowych",
    "Sterowanie radiem z kierownicy",
    "Klimatyzacja manualna",
    "Bluetooth",
    "Apple CarPlay",
    "Android Auto",
    "Nawigacja",
    "Tempomat",
    "Tempomat adaptacyjny",
    "Kamera cofania",
    "Kamera 360°",
    "Czujniki parkowania z tyłu",
    "Czujniki parkowania z przodu",
    "Dostęp bezkluczykowy",
    "Zestaw głośnomówiący",
    "Ładowarka indukcyjna",
    "Cyfrowe zegary",
    "Head-up",
    "Radio fabryczne",
    "USB / AUX"
  ],
  "Wyposażenie zewnętrzne": [
    "Światła do jazdy dziennej LED",
    "Przednie światła przeciwmgielne",
    "Felgi aluminiowe Ford",
    "Relingi dachowe",
    "Przyciemniane szyby tylne",
    "Tylna klapa otwierana na bok",
    "Felgi aluminiowe",
    "Reflektory LED",
    "Reflektory ksenonowe",
    "Hak holowniczy",
    "Dach panoramiczny",
    "Szyberdach",
    "Czujnik deszczu",
    "Czujnik zmierzchu",
    "Podgrzewana szyba przednia",
    "Elektryczna klapa bagażnika",
    "Składane lusterka",
    "Podgrzewane lusterka"
  ],
  "Wyposażenie wnętrza": [
    "Skórzana kierownica wielofunkcyjna",
    "Elektrycznie sterowane szyby przednie i tylne",
    "Regulacja wysokości fotela kierowcy",
    "Mata ochronna bagażnika",
    "Elektrycznie regulowane lusterka",
    "Gniazdo 12 V",
    "Podgrzewana kierownica",
    "Skórzana kierownica",
    "Kierownica wielofunkcyjna",
    "Elektryczne szyby przednie",
    "Tapicerka skórzana",
    "Fotele elektryczne",
    "Wentylowane fotele przednie",
    "Podgrzewana tylna kanapa",
    "Fotel kierowcy z pamięcią ustawień"
  ]
};
const boot=JSON.parse($('#panel-data').textContent);
const editing=boot.mode==='edit';
const brandList=[...new Set(['Audi','BMW','Citroën','Dacia','Fiat','Ford','Honda','Hyundai','Kia','Mazda','Mercedes-Benz','MINI','Nissan','Opel','Peugeot','Renault','SEAT','Škoda','Subaru','Suzuki','Toyota','Volkswagen','Volvo',...boot.brands])].sort((a,b)=>a.localeCompare(b,'pl'));
const optionSets={brand:brandList,fuel:['Benzyna','Diesel','Benzyna + LPG','Hybryda','Hybryda plug-in','Elektryczny'],gearbox:['Manualna','Automatyczna'],body:['Hatchback','Sedan','Kombi','SUV','Minivan','Coupe','Kabriolet','Pick-up','Dostawczy'],drive:['Na przednie koła','Na tylne koła','4x4'],doc:['Faktura VAT-marża','Faktura VAT 23%','Umowa kupna-sprzedaży'],country:['Polska','Niemcy','Francja','Belgia','Holandia','Szwajcaria','Austria','Dania','Szwecja','Włochy','Czechy'],yes:['Tak','Nie'],book:['Dostępna','Elektroniczna','Brak']};
let state,initial,toastTimer,dialogReturn,dirtyVersion=0,savedVersion=0,saving=false,leaving=false,uploads=0,lastRemoved=null,importCandidates=[],importSource='',pasteCurrency='';

const baseTabs=[['basic','Dane pojazdu','car'],['gallery','Zdjęcia i 360°','images'],['history','Historia i dokumenty','history'],['description','Opis','edit'],['equipment','Wyposażenie','star']];
let tabs=[...baseTabs];
let current='basic';
function syncTabs(){tabs=[...baseTabs,...(state.listingType==='certicheck'?[['paint','Pomiary lakieru','gauge'],['tires','Koła i opony','circle'],['wear','Ślady użytkowania','edit']]:[]),['seo','SEO i optymalizacja','search']];}
const vehicleFields=[
 ['brand','Marka','text',{list:optionSets.brand,placeholder:'np. Ford',required:true}],
 ['model','Model','text',{placeholder:'np. EcoSport',required:true}],
 ['year','Rok produkcji','number',{maxlength:4,placeholder:'np. 2016',required:true}],
 ['firstReg','Pierwsza rejestracja','text',{placeholder:'Rok lub data'}],
 ['fuel','Paliwo','select',{required:true}],['engine','Silnik','text',{placeholder:'np. 1.0 EcoBoost'}],
 ['capacity','Pojemność skokowa','number',{unit:'cm³'}],['power','Moc','number',{unit:'KM'}],
 ['gearbox','Skrzynia biegów','select',{required:true}],['drive','Napęd','select'],['body','Nadwozie','select',{required:true}],
 ['seats','Liczba miejsc','number'],['mileage','Przebieg','number',{unit:'km',required:true}],
 ['color','Kolor nadwozia','text',{list:['Biały','Czarny','Srebrny','Szary','Niebieski','Granatowy','Brązowy','Czerwony','Zielony','Beżowy']}],
 ['vehicleType','Typ samochodu','select',{options:['Osobowy','Dostawczy']}]
];
const historyFields=[['country','Kraj pochodzenia','text',{list:optionSets.country,placeholder:'Wybierz lub wpisz'}],['owners','Liczba właścicieli','number'],['imported','Importowany','select',{options:optionSets.yes}],['keys','Liczba kluczyków','number']];
const docFields=[['doc','Forma sprzedaży','select',{required:true}],['pcc','Kupujący nie płaci 2% PCC','select',{options:optionSets.yes}],['registrationReady','Przygotowany do rejestracji','select',{options:optionSets.yes}],['book','Książka serwisowa','select']];
const statusOptions=[['available','Dostępny'],['reserved','Zarezerwowany'],['sold','Sprzedany'],['preparation','W przygotowaniu']];
function blankDraft(){
  const values=Object.fromEntries([...vehicleFields,...historyFields,...docFields].map(([key])=>[key,'']));
  return {...values,originUrl:'',version:'',listingType:'',listingTitle:'',paint:{},tires:{},tireSeason:'',rimType:'',rimSize:'',rimCondition:'',wear:[],seoTitle:'',seoDescription:'',seoSlug:'',price:'',vehicleType:'Osobowy',readyNow:false,delivery:true,featured:false,newCar:true,vehicleStatus:'available',description:'',photos:[],equipment:[],highlights:['','','','','',''],groups:{},outFiles:[],inFiles:[]};
}
function automaticTitle(d=state){return [d.brand,d.model,d.version,d.engine].map(x=>String(x??'').trim()).filter(Boolean).join(' ')}
function displayTitle(d=state){return String(d.listingTitle??'').trim()||automaticTitle(d)}
function money(){return fmt(state.price)+' zł'}
function vehicleForm(){
  return `<section class="cc-listing-title"><div class="cc-listing-title-head"><h2>Tytuł ogłoszenia</h2><button type="button" class="text-btn" data-action="title-reset" id="cc-title-reset">${icon('refresh')} Przywróć automatyczny</button></div>${field('listingTitle','Tytuł widoczny dla klienta','text',{placeholder:'np. Opel Grandland X 2.0 Diesel 177 KM Automat'})}<p class="cc-hint" id="cc-title-mode"></p></section><div class="car-grid">${vehicleFields.map(f=>field(...f)).join('')}
    </div>
    <div class="sale-grid">${field('price','Cena brutto','number',{unit:'zł',required:true})}
      ${field(...docFields[0])}</div><section class="cc-settings"><h2>Ustawienia ogłoszenia</h2><p class="cc-hint">Widoczność i dostępność samochodu na stronie.</p><div class="cc-settings-grid">${toggle('featured','Wyróżnij na stronie głównej','Pokaż w wyróżnionych pojazdach')}${toggle('newCar','Oznaczenie „Nowość”','Nowy samochód w ofercie')}${toggle('delivery','Możliwość dostawy','Transport do klienta')}${toggle('readyNow','Od ręki','Samochód gotowy do wydania')}</div>${field('vehicleStatus','Status pojazdu','select',{options:statusOptions})}</section>`;
}
function historyForm(){
  return `<div class="history-pair"><section><h2>${icon('history')}Historia pojazdu</h2>${historyFields.map(f=>field(...f)).join('')}</section>
    <section><h2>${icon('file')}Dokumenty i formalności</h2>${docFields.map(f=>field(...f)).join('')}</section></div>`;
}
function tourForm(){
 return `<div class="history-pair">${['out','in'].map(side=>{
  const label=side==='out'?'Z zewnątrz 360°':'Wnętrze 360°',files=state[side+'Files'],busy=tourBusy[side];
  return `<section><h2>${icon(side==='out'?'globe':'car')}${label}</h2><label class="cc-media-upload">${icon('upload')}<span id="tour-status-${side}">${busy?esc(busy):files.length?'Zmień materiał':'Dodaj zdjęcie lub nagranie'}</span><input type="file" data-tour-file="${side}" accept="image/jpeg,image/png,image/webp,video/mp4,video/webm,video/quicktime,.mov,.mp4" hidden${busy?' disabled':''}></label><p class="cc-hint">Zdjęcie 360° do 25 MB lub film do 500 MB</p>${files.map((f,i)=>`<div class="cc-media-file"><span>${esc(f.name)}</span><button class="icon-btn" data-action="remove-tour-file" data-value="${side}" data-index="${i}" aria-label="Usuń plik ${i+1}">${icon('trash')}</button></div>${f.kind==='video'?`<video class="tour-cover" src="${esc(f.url)}" controls preload="metadata"></video>`:`<img class="tour-cover" src="${esc(f.url)}" alt="${label} – ${i+1}" loading="lazy">`}`).join('')}</section>`;
 }).join('')}</div>`;
}
function descriptionForm(){
  return `<div class="desc-heading"><h2>O tym samochodzie</h2><button class="btn outline small" data-action="bold" title="Pogrub zaznaczony tekst" aria-label="Pogrub zaznaczony tekst"><b>B</b></button></div>
    <textarea class="control desc-input" id="f-description" aria-label="O tym samochodzie" data-key="description" placeholder="Wpisz lub wklej opis samochodu…">${esc(state.description)}</textarea>`;
}
function groupsForCar(d=state){
  const groups=Object.fromEntries(Object.keys(equipmentGroups).map(k=>[k,[]]));
  for(const n of d.equipment){const k=Object.hasOwn(groups,d.groups[n])?d.groups[n]:Object.keys(equipmentGroups).find(k=>equipmentGroups[k].includes(n))||'Komfort i multimedia';groups[k].push(n)}
  return groups;
}
function renderEquipment(){
 const groups=groupsForCar();
 return `<div class="cc-equip-head"><h3>Pełne wyposażenie</h3><span id="equipment-count"></span></div><p class="cc-hint">Wklej listę z OTOMOTO lub ChatGPT do odpowiednich kategorii. Jedna pozycja w wierszu. Możesz dowolnie edytować tekst.</p>
 <div id="equipment-results">${Object.entries(groups).map(([k,v],i)=>`<section class="group cc-equip-group"><h3>${icon(['shield','monitor','car','seat'][i])}${esc(k)}</h3><textarea class="control cc-equip-text" data-equipment-group="${i}" aria-label="${esc(k)}" placeholder="Wklej wyposażenie…">${esc(v.join('\n'))}</textarea></section>`).join('')}</div>
  <div class="cc-highlight-head"><h3>Wyróżnione wyposażenie</h3><span id="highlight-count"></span></div><p class="cc-hint">Wybierz do 6 pozycji z gotowego katalogu (${highlightCatalog.length} opcji). Każda ma przypisaną ikonę. Wybór jest niezależny od pełnego wyposażenia.</p><button class="btn outline cc-suggest" data-action="suggest-highlights">${icon('star')} Zaproponuj 6 wyróżnionych elementów</button><div id="highlight-list" class="cc-slots"></div>`;
}
function equipmentResults(){
 if(!$('#highlight-list'))return;
 const slots=Array.from({length:6},(_,i)=>state.highlights[i]||'');
 setText('#equipment-count',state.equipment.length+' pozycji');
 setText('#highlight-count',slots.filter(Boolean).length+' / 6');
 const groups=Object.entries(highlightGroups),legacy=legacyHighlights.filter(([v])=>slots.includes(v));
 if(legacy.length)groups.push(['Pozostałe',legacy]);
 $('#highlight-list').innerHTML=slots.map((n,i)=>`<div class="cc-slot"><label for="slot-${i}">SLOT ${i+1}</label><div class="cc-slot-row"><span class="cc-feature-icon${n?'':' empty'}" aria-hidden="true">${icon(n?featureIcon(n):'star')}</span><select class="control" id="slot-${i}" data-highlight-slot="${i}"><option value="">— pusty —</option>${groups.map(([group,items])=>`<optgroup label="${esc(group)}">${items.filter(([v])=>v===n||!slots.includes(v)).map(([v])=>`<option value="${esc(v)}" ${v===n?'selected':''}>${esc(v)}</option>`).join('')}</optgroup>`).join('')}</select></div></div>`).join('');
}
function updateEquipmentGroup(t){
 const key=Object.keys(equipmentGroups)[Number(t.dataset.equipmentGroup)], groups=groupsForCar(), seen=new Set();
 groups[key]=t.value.split(/\n|;|•/).map(v=>v.replace(/^\s*[-–●*]\s*/,'').trim()).filter(Boolean);
 const next=[], mapping=Object.create(null);
 for(const [k,items] of Object.entries(groups))for(const n of items){const normalized=norm(n);if(!seen.has(normalized)){seen.add(normalized);next.push(n);mapping[n]=k}}
 state.equipment=next;state.groups=mapping;
 changed();equipmentResults();
}
function updateLive(){
  const titleField=$('#f-listingTitle');
  if(titleField&&document.activeElement!==titleField)titleField.value=displayTitle();
  setText('#cc-title-mode',state.listingTitle.trim()?'Tytuł własny · nie zmieni się przy edycji danych pojazdu.':'Tytuł automatyczny · możesz go dowolnie edytować.');
  const titleReset=$('#cc-title-reset');if(titleReset)titleReset.disabled=!state.listingTitle.trim();
  state.seoEffective={...seoDefaults(),title:state.seoTitle.trim()||seoDefaults().title,description:state.seoDescription.trim()||seoDefaults().description,slug:slugify(state.seoSlug)||seoDefaults().slug};
  setText('#page-title',displayTitle()||(editing?'Edytuj samochód':'Dodaj samochód'));
  renderCompactPreview();
  for(const el of $$('[data-tab-count]')){
    const k=el.dataset.tabCount;
    el.textContent=k==='gallery'&&state.photos.length?state.photos.length:k==='equipment'&&state.equipment.length?state.equipment.length:'';
  }
  updateCompletion();
}
function render(){
  syncTabs();
  if(!tabs.some(t=>t[0]===current))current='basic';
  const active=document.activeElement?.id;
  const box=$('#step-content');
  $('#oto-url').value=state.originUrl;
  $('#transfer').hidden=current!=='basic'||!state.listingType;
  $('.cc-layout').hidden=!state.listingType;
  $('#cc-type').hidden=current!=='basic'&&!!state.listingType;
  $('#cc-type').innerHTML=typeChooser();
  $('.pagebar .actions').hidden=!state.listingType;
  $('#step-nav').innerHTML=tabs.map(([id,label,symbol])=>`<button class="tab-link" data-action="go" data-step="${id}" ${current===id?'aria-current="page"':''}>${icon(symbol)}${label}<small data-tab-count="${id}"></small><span class="cc-tab-status" data-section-status="${id}"></span></button>`).join('');
  $('#jump').innerHTML=tabs.map(([id,label])=>`<option value="${id}">${esc(label)}</option>`).join('');
  $('#jump').value=current;
  const views={basic:vehicleForm,gallery:galleryContent,history:historyForm,description:descriptionForm,equipment:renderEquipment,paint:paintForm,tires:tiresForm,wear:wearForm,seo:seoForm};
  setText('#cc-section-title',tabs.find(t=>t[0]===current)[1]); box.innerHTML=views[current]()+(current==='gallery'?'<div class="cc-media-divider"><h2>Materiały 360°</h2><p class="cc-hint">Dodaj zdjęcia panoramiczne lub nagranie bezpośrednio z urządzenia.</p></div>'+tourForm():'');
  if(current==='gallery')bindDropzone();
  if(current==='equipment')equipmentResults();
  if(current==='seo')updateSeoPreview();
  const index=tabs.findIndex(([id])=>id===current);
  $('#prev-tab').hidden=index===0;
  const next=$('#next-tab');
  next.dataset.action=index===tabs.length-1?'finish':'go';
  next.dataset.step=tabs[index+1]?.[0]||'';
  const finalStep=index===tabs.length-1;
  $('#cc-final-save').hidden=!finalStep;
  next.innerHTML=finalStep?icon('check-circle')+'Opublikuj ogłoszenie':esc('Dalej · '+tabs[index+1][1]);
  updateLive();
  if(active)document.getElementById(active)?.focus({preventScroll:true});
}
function go(id){
  current=tabs.some(t=>t[0]===id)?id:'basic';render();window.scrollTo(0,0);
  history.replaceState(null,'','#'+current);
  $('#step-content').focus({preventScroll:true});
}
function setupNav(){
  const jump=$('#jump');
  jump.onchange=()=>go(jump.value);
  $('#oto-url').oninput=e=>{state.originUrl=e.target.value.trim();$('#import-status').hidden=true};
  $('#oto-url').onkeydown=e=>{if(e.key==='Enter'){e.preventDefault();fetchOto()}};
}
function validate(){
  const errors=[];
  if(!state.listingType)errors.push({key:'listingType',label:'Rodzaj ogłoszenia',step:'basic'});
  const check=(key,label,ok,step='basic')=>{if(!ok)errors.push({key,label,step})};
  for(const [k,label,,opts] of vehicleFields)if(opts?.required&&!['year','mileage'].includes(k))check(k,label,state[k].trim());
  check('year','Rok produkcji',/^\d{4}$/.test(state.year)&&+state.year>=1900&&+state.year<=new Date().getFullYear()+1);
  check('mileage','Przebieg',state.mileage.trim()&&Number.isInteger(number(state.mileage))&&number(state.mileage)>=0);
  check('price','Cena brutto',Number.isFinite(number(state.price))&&number(state.price)>0);
  check('doc','Forma sprzedaży',state.doc);
  for(const [key,label] of [...vehicleFields,...historyFields]){
    if(!['power','capacity','seats','owners','keys'].includes(key)||!state[key])continue;
    check(key,label,Number.isInteger(number(state[key]))&&number(state[key])>=(key==='keys'?0:1),['owners','keys'].includes(key)?'history':'basic');
  }
  check('photos','Zdjęcie samochodu',state.photos.length,'gallery');
  if(state.listingType==='certicheck'){for(const [k,label] of paintParts){const v=state.paint[k];if(v!==undefined&&v!==''&&(!/^\d+$/.test(v)||+v>10000))errors.push({key:'paint-'+k,label:label+' – popraw pomiar lakieru',step:'paint'})}for(const [k,label] of tireParts){const v=state.tires[k];if(v!==undefined&&v!==''&&(!/^\d+(?:[.,]\d+)?$/.test(v)||number(v)>30))errors.push({key:'tire-'+k,label:label+' – popraw pomiar bieżnika',step:'tires'})}}
  return errors;
}
function focusError(e){
  if($('#dialog').open)closeDialog();
  go(e.step);
  const node=e.key==='photos'?$('#photo-drop'):e.key==='listingType'?$('#cc-type button'):document.getElementById('f-'+e.key);
  if(node){node.classList.add('invalid');node.setAttribute('aria-invalid','true');node.focus()}
}
async function finish(){
  const errors=validate();
  if(!errors.length){await save('publish');return}
  showDialog('Uzupełnij dane',`<p class="announcement">Wybierz pole, żeby od razu do niego przejść. Wpisane dane zostają w formularzu.</p><div class="fix-list">${errors.map(e=>`<button data-action="focus-error" data-step="${e.step}" data-key="${e.key}">${esc(e.label)}</button>`).join('')}</div>`,'<button class="btn outline" data-action="close-dialog">Wróć</button>');
}
function title(){return displayTitle()||'Twoje auto'}
function photoCount(n){return n+' '+(n===1?'zdjęcie':n%10>=2&&n%10<=4&&(n%100<12||n%100>14)?'zdjęcia':'zdjęć')}
function field(key,label,type='text',opts={}){let val=key==='listingTitle'?displayTitle():(state[key]??'');let attr=`id="f-${key}" data-key="${key}" aria-label="${esc(label)}" ${opts.required?'aria-required="true"':''}`;let input;if(type==='select'){let values=(opts.options||optionSets[key]||[]).map(o=>Array.isArray(o)?o:[o,o]);if(val!==''&&!values.some(([v])=>String(v)===String(val)))values=[...values,[val,val]];input=`<select class="control" ${attr}><option value="">${opts.placeholder||'Wybierz'}</option>${values.map(a=>`<option value="${esc(a[0])}" ${String(a[0])===String(val)?'selected':''}>${esc(a[1])}</option>`).join('')}</select>`}else if(type==='textarea'){input=`<textarea class="control" ${attr} placeholder="${esc(opts.placeholder||'')}" ${opts.rows?`style="height:${opts.rows*30}px"`:''}>${esc(val)}</textarea>`}else{input=`<input class="control" ${attr} type="${type==='number'?'text':type}" value="${esc(val)}" ${type==='number'?'inputmode="decimal"':''} ${opts.list?`list="list-${key}"`:''} ${opts.maxlength?`maxlength="${opts.maxlength}"`:''} placeholder="${esc(opts.placeholder||'')}" autocomplete="${opts.autocomplete||'off'}">`;if(opts.list)input+=`<datalist id="list-${key}">${opts.list.map(v=>`<option value="${esc(v)}">`).join('')}</datalist>`}if(opts.unit)input=`<div class="input-unit">${input}<span>${esc(opts.unit)}</span></div>`;return `<div class="field ${opts.span?'span'+opts.span:''}"><label for="f-${key}">${esc(label)}${opts.required?'<span class="req"> *</span>':''}${opts.optional?'<span class="optional">opcjonalnie</span>':''}</label>${input}${opts.help?`<small class="help">${esc(opts.help)}</small>`:''}<span class="field-error" id="error-${key}" hidden></span></div>`}
function toggle(k,label,sub=''){return `<div class="toggle-row"><div class="row-label"><strong>${label}</strong>${sub?`<small>${sub}</small>`:''}</div><label class="switch"><input type="checkbox" data-key="${k}" aria-label="${esc(label)}" ${state[k]?'checked':''}><span></span></label></div>`}
function showDialog(titleText,body,footer=''){if(!$('#dialog').open)dialogReturn=document.activeElement;$('#dialog-title').textContent=titleText;$('#dialog-body').innerHTML=body;$('#dialog-footer').innerHTML=footer;if(!$('#dialog').open)$('#dialog').showModal();hydrateIcons($('#dialog'))}
function closeDialog(){$('#dialog').close();dialogReturn?.focus?.({preventScroll:true})}
const importLabels=Object.fromEntries([...vehicleFields,...historyFields,...docFields].map(([k,label])=>[k,label]));
Object.assign(importLabels,{price:'Cena brutto',description:'O tym samochodzie',equipment:'Wyposażenie'});

/* Wysyłanie plików: zdjęcia od razu po dodaniu (nowe auto do katalogu tymczasowego, edycja prosto do auta),
   filmy i panoramy w częściach po 5 MB z wznawianiem. Zapis formularza czeka, aż wszystko dotrze. */
const CHUNK=5*1024*1024;
const retryable=st=>st===0||st===408||st===429||st>=500;
const sleep=ms=>new Promise(r=>setTimeout(r,ms));
function post(url,fd,onProgress){
  return new Promise(resolve=>{
    const xhr=new XMLHttpRequest();
    xhr.open('POST',url);
    xhr.setRequestHeader('Accept','application/json');
    xhr.setRequestHeader('X-Requested-With','XMLHttpRequest');
    xhr.setRequestHeader('X-CSRF-TOKEN',boot.csrf);
    if(onProgress)xhr.upload.onprogress=e=>{if(e.lengthComputable)onProgress(e.loaded/e.total)};
    xhr.onload=()=>{let data={};try{data=JSON.parse(xhr.responseText)}catch{}
      const firstErr=data.errors?Object.values(data.errors)[0]?.[0]:null;
      const msg=xhr.status===413?'plik za duży dla serwera':xhr.status===419?'sesja wygasła, odśwież stronę i zaloguj się ponownie':(firstErr||data.message||(xhr.status>=400?'błąd serwera ('+xhr.status+')':''));
      resolve({status:xhr.status,ok:xhr.status>=200&&xhr.status<300&&data.success!==false,msg,data})};
    xhr.onerror=()=>resolve({status:0,ok:false,msg:'brak połączenia z serwerem'});
    xhr.ontimeout=()=>resolve({status:0,ok:false,msg:'serwer nie odpowiada'});
    xhr.timeout=180000;
    xhr.send(fd);
  });
}
async function postRetry(url,makeForm,onProgress,tries=4){
  let r;
  for(let attempt=1;attempt<=tries;attempt++){
    r=await post(url,makeForm(),onProgress);
    if(r.ok||!retryable(r.status))return r;
    await sleep([0,1500,4000,9000][attempt]||9000);
  }
  return r;
}
async function prepareImage(file){
  if(file.size<=4*1024*1024&&file.type!=='image/avif')return file;
  let bmp;try{bmp=await createImageBitmap(file,{imageOrientation:'from-image'})}catch{return file}
  const scale=Math.min(1,2560/Math.max(bmp.width,bmp.height)),w=Math.round(bmp.width*scale),h=Math.round(bmp.height*scale);
  const canvas=document.createElement('canvas');canvas.width=w;canvas.height=h;
  const ctx=canvas.getContext('2d');ctx.fillStyle='#fff';ctx.fillRect(0,0,w,h);ctx.imageSmoothingQuality='high';ctx.drawImage(bmp,0,0,w,h);bmp.close?.();
  const blob=await new Promise(r=>canvas.toBlob(r,'image/jpeg',0.9));
  return blob?new File([blob],file.name.replace(/\.[^.]+$/,'')+'.jpg',{type:'image/jpeg'}):file;
}
async function uploadImage(file,kind,onProgress){
  const prepared=await prepareImage(file);
  if(editing&&kind==='gallery'){
    const r=await postRetry(boot.urls.uploadImage,()=>{const fd=new FormData();fd.append('image',prepared);fd.append('type','gallery');return fd},onProgress);
    return r.ok?{ok:true,imageId:r.data.image.id}:{ok:false,msg:r.msg};
  }
  const r=await postRetry(boot.urls.uploadTemp,()=>{const fd=new FormData();fd.append('kind',kind);fd.append('file',prepared);return fd},onProgress);
  return r.ok?{ok:true,path:r.data.path}:{ok:false,msg:r.msg};
}
async function uploadChunked(file,field,onProgress){
  const uploadId=uid().replace(/[^A-Za-z0-9]/g,'').slice(0,40),total=file.size;
  let offset=0,resumes=0;
  for(;;){
    const end=Math.min(total,offset+CHUNK);
    const r=await postRetry(boot.urls.uploadChunk,()=>{const fd=new FormData();fd.append('upload_id',uploadId);fd.append('kind',field);fd.append('offset',offset);fd.append('size',total);fd.append('name',file.name);fd.append('chunk',file.slice(offset,end),'chunk.bin');return fd},frac=>onProgress((offset+frac*(end-offset))/total),6);
    if(r.status===409&&typeof r.data?.resume_from==='number'){if(++resumes>5)return {ok:false,msg:'serwer nie przyjmuje kolejnych części pliku'};offset=r.data.resume_from;continue}
    if(!r.ok)return {ok:false,msg:r.msg||'błąd wysyłania'};
    resumes=0;
    if(r.data?.done)return {ok:true,path:r.data.path};
    offset=end;
  }
}
async function addPhotos(files){
  const selected=Array.from(files),max=60,failed=[],accepted=[];
  for(const f of selected){
    if(state.photos.length+accepted.length>=max){failed.push('Osiągnięto limit '+max+' zdjęć.');break}
    if(!['image/jpeg','image/png','image/webp','image/avif'].includes(f.type)){failed.push(f.name+': obsługiwane JPG, PNG, WebP i AVIF.');continue}
    if(f.size>20*1024*1024){failed.push(f.name+': plik przekracza 20 MB.');continue}
    if(state.photos.some(p=>p.name===f.name&&p.size===f.size)||accepted.some(a=>a.name===f.name&&a.size===f.size)){failed.push(f.name+': to zdjęcie jest już dodane.');continue}
    accepted.push(f);
  }
  const results=new Array(accepted.length);let next=0,done=0;
  const feedback=()=>{if($('#upload-feedback'))$('#upload-feedback').textContent=done<accepted.length?'Wysyłanie zdjęć: '+done+' z '+accepted.length+'…':''};
  feedback();
  await Promise.all(Array.from({length:Math.min(3,accepted.length)},async()=>{
    while(next<accepted.length){const i=next++,f=accepted[i];const r=await uploadImage(f,'gallery');if(r.ok)results[i]={id:uid(),name:f.name,size:f.size,url:URL.createObjectURL(f),path:r.path,imageId:r.imageId};else failed.push(f.name+': '+r.msg);done++;feedback()}
  }));
  const added=results.filter(Boolean);
  if(added.length){state.photos.push(...added);changed();if(current==='gallery')render()}
  toast(added.length?'Dodano: '+photoCount(added.length)+'.':'Nie dodano zdjęć.');
  if(failed.length)showDialog('Niektóre pliki pominięto',`<p class="muted">Dodano: ${photoCount(added.length)}. Pozostałe pliki nie zostały dodane:</p><ul class="announcement">${failed.map(t=>`<li>${esc(t)}</li>`).join('')}</ul>`,`<button class="btn primary" data-action="close-dialog">Rozumiem</button>`);
}
async function readAttachments(files){
  if(!files.length)return;
  uploads++;
  try{await addPhotos(files)}finally{uploads--}
}
function bindDropzone(){const dz=$('#photo-drop');dz.addEventListener('dragover',e=>{e.preventDefault();dz.classList.add('drag-over')});dz.addEventListener('dragleave',()=>dz.classList.remove('drag-over'));dz.addEventListener('drop',e=>{e.preventDefault();dz.classList.remove('drag-over');readAttachments(Array.from(e.dataTransfer.files))});dz.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();$('#photos-input').click()}});let moving=null;$('#photo-grid').addEventListener('dragstart',e=>{let p=e.target.closest('[data-photo]');if(!p)return;moving=p.dataset.photo;p.classList.add('dragging');e.dataTransfer.setData('text/plain',moving);e.dataTransfer.effectAllowed='move'});$('#photo-grid').addEventListener('dragend',e=>{e.target.closest('[data-photo]')?.classList.remove('dragging');moving=null});$('#photo-grid').addEventListener('dragover',e=>{if(moving)e.preventDefault()});$('#photo-grid').addEventListener('drop',e=>{if(!moving)return;e.preventDefault();let target=e.target.closest('[data-photo]');if(!target)return;let a=state.photos.findIndex(p=>p.id===moving),b=state.photos.findIndex(p=>p.id===target.dataset.photo);if(a>=0&&b>=0){state.photos.splice(b,0,state.photos.splice(a,1)[0]);changed();render()}moving=null})}
Object.assign(paths,{
 snow:'<path d="M12 2v20M3.3 7l17.4 10M3.3 17 20.7 7M9 4l3 3 3-3M9 20l3-3 3 3M3 10l4-1-1-4m12 14-1-4 4-1M3 14l4 1-1 4m12-14-1 4 4 1"/>',
 heat:'<path d="M6 21c-6-5 5-6 0-12M12 21c-6-5 5-6 0-12M18 21c-6-5 5-6 0-12M4 5l2-3 2 3m2 0 2-3 2 3m2 0 2-3 2 3"/>',
 seat:'<path d="M7 3h4v11h8v4H7a3 3 0 0 1-3-3V6a3 3 0 0 1 3-3ZM8 18v3m10-3v3"/>',
 seatheat:'<path d="M6 3h3v11h9v4H6a3 3 0 0 1-3-3V6a3 3 0 0 1 3-3Zm1 15v3m10-3v3M14 3c-3 3 3 4 0 7m5-7c-3 3 3 4 0 7"/>',
 seatfan:'<path d="M6 3h3v11h9v4H6a3 3 0 0 1-3-3V6a3 3 0 0 1 3-3Zm1 15v3m10-3v3"/><circle cx="17" cy="7" r="4"/><path d="m17 3 0 4 4 0m-4 0v4m0-4h-4"/>',
 steering:'<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2"/><path d="m4 8 6 3m10-3-6 3m-2 3v7"/>',
 camera:'<rect x="3" y="6" width="18" height="14" rx="2"/><path d="m8 6 2-3h4l2 3"/><circle cx="12" cy="13" r="4"/>',
 parking:'<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 17V7h5a3 3 0 0 1 0 6H9"/>',
 radar:'<path d="M4 20a8 8 0 0 1 16 0M12 16l4-4M7 8a7 7 0 0 1 10 0M4 5a11 11 0 0 1 16 0"/><circle cx="12" cy="17" r="1"/>',
 lane:'<path d="m4 22 3-20m13 20-3-20M12 3v4m0 4v4m0 4v3"/>',
 map:'<path d="m3 5 6-2 6 2 6-2v16l-6 2-6-2-6 2ZM9 3v16m6-14v16"/>',
 usb:'<path d="M12 3v18m-3-15 3-3 3 3M12 16l-5-5V8m5 5 5-5V6"/><circle cx="7" cy="7" r="1.5"/><rect x="15.5" y="3" width="3" height="3"/>',
 bluetooth:'<path d="m7 7 10 10-5 4V3l5 4L7 17"/>',
 speaker:'<path d="M3 9h4l5-4v14l-5-4H3ZM16 8a6 6 0 0 1 0 8m3-11a10 10 0 0 1 0 14"/>',
 sun:'<circle cx="12" cy="12" r="4"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3M5 5l2 2m10 10 2 2M5 19l2-2M17 7l2-2"/>',
 wheel:'<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/><path d="M12 3v6m0 6v6M3 12h6m6 0h6M5 5l5 5m4 4 5 5M5 19l5-5m4-4 5-5"/>',
 roof:'<path d="M3 17v-5l4-6h10l4 6v5ZM8 6l-2 6h12l-2-6M3 17h18"/>',
 window:'<path d="M3 7h18l-3 12H6ZM9 10v5m6-5v5"/>',
 rain:'<path d="M4 12h16a5 5 0 0 0-4-7 6 6 0 0 0-11 2 3 3 0 0 0-1 5Zm3 3-2 4m8-4-2 4m8-4-2 4"/>',
 trunk:'<path d="M3 9h18v11H3Zm0 0 3-6h12l3 6M8 13h8"/>',
 hook:'<path d="M3 5h10v5h5v4a4 4 0 1 1-8 0"/><circle cx="18" cy="9" r="2"/>',
 bolt:'<path d="m13 2-9 12h7l-1 8 10-12h-7z"/>'
});
Object.assign(paths,{"massage": "<path d=\"M5 3h4v11h10v4H6a3 3 0 0 1-3-3V5a2 2 0 0 1 2-2Zm2 15v3m10-3v3\"/><path d=\"M14 4h.01m5 0h.01m-3 4h.01m5 0h.01m-7 4h.01m5 0h.01\" stroke-width=\"3\"/>", "seatadjust": "<path d=\"M4 3h4v11h9v4H5a2 2 0 0 1-2-2V4Zm3 15v3m9-3v3M16 3v9m-3-6 3-3 3 3m-6 3 3 3 3-3\"/>", "steeringheat": "<circle cx=\"12\" cy=\"13\" r=\"8\"/><circle cx=\"12\" cy=\"13\" r=\"2\"/><path d=\"m5 10 5 2m9-2-5 2m-2 3v6M7 2l1 2m4-2v2m5-2-1 2\"/>", "ambient": "<path d=\"M3 18h18M4 15l4-8h8l4 8M7 12h10M5 4l1 2m12-2-1 2M12 2v3\"/>", "windowheat": "<path d=\"M3 7h18l-3 13H6Zm5 10c-3-3 3-4 0-7m4 7c-3-3 3-4 0-7m4 7c-3-3 3-4 0-7\"/>", "hud": "<path d=\"M3 19h18l-3-6H6ZM8 10V4h8v6M10 7h4\"/>", "wireless": "<rect x=\"7\" y=\"3\" width=\"10\" height=\"18\" rx=\"2\"/><path d=\"m13 7-3 5h4l-3 5M3 8c-2 3-2 5 0 8m18-8c2 3 2 5 0 8\"/>", "camera360": "<rect x=\"6\" y=\"8\" width=\"12\" height=\"9\" rx=\"2\"/><circle cx=\"12\" cy=\"12.5\" r=\"2.5\"/><path d=\"M3 8a10 10 0 0 1 18 0m-4-1 4 1 1-4M3 16a10 10 0 0 0 18 0m-14 1-4-1-1 4\"/>", "sign": "<circle cx=\"12\" cy=\"8\" r=\"6\"/><path d=\"M12 14v8m-2-14h4\"/>", "brake": "<circle cx=\"12\" cy=\"12\" r=\"7\"/><path d=\"M12 8v5m0 3h.01M4 4a11 11 0 0 0 0 16M20 4a11 11 0 0 1 0 16\"/>", "hill": "<path d=\"M2 21 22 9M6 17l-2-4 4-5 5-2 4 4-1 3\"/><circle cx=\"8\" cy=\"16\" r=\"2\"/><circle cx=\"16\" cy=\"11\" r=\"2\"/>", "childseat": "<circle cx=\"12\" cy=\"5\" r=\"2.5\"/><path d=\"M5 3v12a4 4 0 0 0 4 4h10M9 10l3 5h5m-8 4v3m9-3v3M11 8l-1 5\"/>", "headlight": "<path d=\"M11 4a8 8 0 0 0 0 16h3V4ZM17 6l5-2m-5 8h5m-5 6 5 2\"/>", "matrix": "<path d=\"M10 4a8 8 0 0 0 0 16h3V4Z\"/><path d=\"M17 5h.01m4 0h.01m-4 7h.01m4 0h.01m-4 7h.01m4 0h.01\" stroke-width=\"3\"/>", "mirror": "<path d=\"M3 13c0-6 6-9 12-9 4 0 6 2 6 6v3H3Zm0 0 4 3v4m4-7 4-5\"/>", "awd": "<rect x=\"4\" y=\"2\" width=\"4\" height=\"6\" rx=\"1\"/><rect x=\"16\" y=\"2\" width=\"4\" height=\"6\" rx=\"1\"/><rect x=\"4\" y=\"16\" width=\"4\" height=\"6\" rx=\"1\"/><rect x=\"16\" y=\"16\" width=\"4\" height=\"6\" rx=\"1\"/><path d=\"M8 5h8M8 19h8M12 5v14\"/><circle cx=\"12\" cy=\"12\" r=\"2\"/>", "suspension": "<path d=\"M6 3h12M6 21h12M12 3v3m0 12v3M8 6h8L8 9l8 3-8 3 8 3H8\"/>"});
const highlightGroups={"Komfort i wnętrze": [["Klimatyzacja manualna", "snow"], ["Klimatyzacja automatyczna", "snow"], ["Klimatyzacja dwustrefowa", "snow"], ["Klimatyzacja trzystrefowa", "snow"], ["Klimatyzacja czterostrefowa", "snow"], ["Podgrzewane fotele przednie", "seatheat"], ["Podgrzewana tylna kanapa", "seatheat"], ["Wentylowane fotele", "seatfan"], ["Fotele z masażem", "massage"], ["Elektrycznie regulowane fotele", "seatadjust"], ["Fotele z pamięcią ustawień", "clock"], ["Fotele sportowe", "seat"], ["Fotele komfortowe", "seat"], ["Tapicerka skórzana", "seat"], ["Tapicerka Alcantara", "seat"], ["Podgrzewana kierownica", "steeringheat"], ["Skórzana kierownica wielofunkcyjna", "steering"], ["Oświetlenie ambientowe", "ambient"], ["Ogrzewanie postojowe (Webasto)", "heat"], ["Dostęp bezkluczykowy", "key"], ["Uruchamianie bezkluczykowe", "bolt"], ["Podgrzewana szyba przednia", "windowheat"], ["Elektryczne szyby", "window"], ["Rolety przeciwsłoneczne", "window"]], "Multimedia": [["Nawigacja GPS", "map"], ["Apple CarPlay", "smartphone"], ["Android Auto", "smartphone"], ["Apple CarPlay / Android Auto", "smartphone"], ["Cyfrowe zegary (Virtual Cockpit)", "monitor"], ["Wyświetlacz Head-up (HUD)", "hud"], ["Ekran dotykowy", "monitor"], ["Bluetooth", "bluetooth"], ["USB / AUX", "usb"], ["Ładowarka indukcyjna", "wireless"], ["Nagłośnienie premium", "speaker"], ["Radio DAB", "speaker"], ["Zestaw głośnomówiący", "bluetooth"]], "Parkowanie i asystenci": [["Kamera cofania", "camera"], ["Kamera 360°", "camera360"], ["Kamera przednia", "camera"], ["Czujniki parkowania tył", "parking"], ["Czujniki parkowania przód", "parking"], ["Czujniki parkowania przód i tył", "parking"], ["Automatyczne parkowanie (Park Assist)", "parking"], ["Tempomat", "gauge"], ["Tempomat adaptacyjny (ACC)", "radar"], ["Ogranicznik prędkości", "gauge"], ["Asystent pasa ruchu", "lane"], ["Asystent martwego pola", "eye"], ["Rozpoznawanie znaków drogowych", "sign"], ["System awaryjnego hamowania", "brake"], ["Asystent jazdy w korku", "radar"], ["Asystent ruszania pod górę", "hill"], ["Asystent zjazdu ze wzniesienia", "hill"], ["Czujniki ciśnienia w oponach", "tyre"], ["ISOFIX", "childseat"], ["Alarm", "shield"], ["Asystent świateł drogowych", "headlight"]], "Nadwozie i oświetlenie": [["Reflektory LED", "headlight"], ["Reflektory Full LED", "headlight"], ["Reflektory Matrix LED", "matrix"], ["Reflektory ksenonowe", "headlight"], ["Reflektory adaptacyjne", "headlight"], ["Światła do jazdy dziennej LED", "sun"], ["Dach panoramiczny", "roof"], ["Elektryczny szyberdach", "roof"], ["Felgi aluminiowe", "wheel"], ["Hak holowniczy", "hook"], ["Elektryczna klapa bagażnika", "trunk"], ["Bezdotykowe otwieranie bagażnika", "trunk"], ["Przyciemniane szyby tylne", "window"], ["Elektrycznie składane lusterka", "mirror"], ["Podgrzewane lusterka", "mirror"], ["Czujnik deszczu", "rain"], ["Czujnik zmierzchu", "sun"], ["Relingi dachowe", "roof"]], "Napęd i praktyczne dodatki": [["Napęd 4x4", "awd"], ["Automatyczna skrzynia biegów", "gear"], ["Łopatki zmiany biegów", "gear"], ["Tryby jazdy", "settings"], ["Adaptacyjne zawieszenie", "suspension"], ["Zawieszenie pneumatyczne", "suspension"], ["Pakiet sportowy", "car"], ["Pakiet off-road", "hill"], ["7 miejsc", "seat"], ["8 miejsc", "seat"], ["9 miejsc", "seat"], ["Drzwi przesuwne", "truck"], ["Podwójne drzwi przesuwne", "truck"], ["Przegroda przestrzeni ładunkowej", "truck"], ["Gniazdo 230 V", "bolt"]]};
const highlightCatalog=Object.values(highlightGroups).flat();
const highlightMap=new Map(highlightCatalog);
const highlightAliases={'Nawigacja':'Nawigacja GPS','Cyfrowe zegary':'Cyfrowe zegary (Virtual Cockpit)','Head-up':'Wyświetlacz Head-up (HUD)','Tempomat adaptacyjny':'Tempomat adaptacyjny (ACC)','Felgi aluminiowe Ford':'Felgi aluminiowe','Port USB i wejście AUX':'USB / AUX','Monitorowanie martwego pola':'Asystent martwego pola','Wentylowane fotele przednie':'Wentylowane fotele','Fotel kierowcy z pamięcią ustawień':'Fotele z pamięcią ustawień','Czujniki parkowania z tyłu':'Czujniki parkowania tył','Czujniki parkowania z przodu':'Czujniki parkowania przód'};
function featureIcon(n){return highlightMap.get(n)||'star'}
const legacyHighlights=boot.highlights.filter(o=>o.group==='Pozostałe').map(o=>[o.label,'star']);
for(const [label] of legacyHighlights)if(!highlightMap.has(label))highlightMap.set(label,'star');
const highlightKeys=new Map(boot.highlights.map(o=>[o.label,o.key])),highlightLabels=new Map(boot.highlights.map(o=>[o.key,o.label]));
function cleanHighlights(items){const seen=new Set();return Array.from({length:6},(_,i)=>{const n=items?.[i],v=highlightAliases[n]||n;if(!highlightMap.has(v)||seen.has(v))return '';seen.add(v);return v})}
function renderCompactPreview(){
 const el=$('#cc-preview');if(!el)return;
 const photo=state.photos[0]?.url||'';
 const specs=[[state.year,'calendar'],[state.mileage?fmt(state.mileage)+' km':'','gauge'],[state.fuel,'fuel'],[state.gearbox,'gear'],[state.power?state.power+' KM':'','bolt'],[state.body,'car']];
 el.innerHTML=`<div class="cc-mini-photo">${photo?`<img src="${esc(photo)}" alt="Zdjęcie główne">`:`${icon('car')}<span>Dodaj zdjęcie główne</span>`}</div><div class="cc-mini-details"><h3>${esc(title())}</h3>${state.listingType==='certicheck'?'<div class="cc-type-selected">'+icon('shield')+' CertiCheck</div>':''}<strong class="cc-mini-price">${state.price?esc(money()):'— zł'}</strong><div class="cc-mini-specs">${specs.filter(([v])=>v).map(([v,i])=>`<span>${icon(i)}${esc(v)}</span>`).join('')}</div></div>`;
}
const tourFields={out:{video:'exterior_video_file',pano:'pano360ext_image',remove:{video:'remove_exterior_video',pano:'remove_pano360ext'}},in:{video:'interior_video_file',pano:'pano360_image',remove:{video:'remove_interior_video',pano:'remove_pano360'}}};
const tourBusy={out:'',in:''};
function setTourBusy(side,text){tourBusy[side]=text;const s=$('#tour-status-'+side);if(s)s.textContent=text}
async function addTourFile(side,files){
 if(!['out','in'].includes(side)||!files.length)return;
 if(files.length>1){toast('Wybierz jedno zdjęcie panoramiczne albo jeden film.');return}
 const f=files[0],video=f.type.startsWith('video/')||/\.(mp4|mov|webm)$/i.test(f.name),kind=video?'video':'pano';
 if(!video&&!['image/jpeg','image/png','image/webp'].includes(f.type)){toast('Obsługiwane zdjęcia JPG, PNG lub WebP albo film MP4, MOV lub WebM.');return}
 if(f.size>(video?500:25)*1024*1024){toast(video?'Film może mieć najwyżej 500 MB.':'Zdjęcie panoramiczne może mieć najwyżej 25 MB.');return}
 const field=tourFields[side][kind];
 uploads++;
 try{
  setTourBusy(side,'Wysyłanie… 0%');if(current==='gallery')render();
  const r=await uploadChunked(f,field,frac=>setTourBusy(side,'Wysyłanie… '+Math.min(100,Math.round(frac*100))+'%'));
  if(!r.ok){toast('Nie udało się wysłać pliku: '+r.msg);return}
  if(editing){
   setTourBusy(side,'Zapisywanie…');
   const a=await postRetry(boot.urls.attachMedia,()=>{const fd=new FormData();fd.append('field',field);fd.append('path',r.path);return fd});
   if(!a.ok){toast('Plik wysłany, ale nie dołączył się do ogłoszenia: '+a.msg);return}
  }
  const item={kind,name:f.name,url:URL.createObjectURL(f),path:editing?'':r.path};
  state[side+'Files']=[item];
  changed();toast(video?'Dodano film 360°. Klatki do obracania przygotuje serwer w ciągu kilku minut.':'Dodano zdjęcie panoramiczne 360°.');
 }finally{uploads--;setTourBusy(side,'');if(current==='gallery')render()}
}
Object.assign(paths, {
  pin:'<path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
  cloud:'<path d="M7 17a4.5 4.5 0 0 1-.7-8.95A6 6 0 0 1 18 7a5 5 0 0 1 .3 9.95"/><path d="m8.5 16 2.5 2.5 5-5"/>',
  paste:'<path d="M8 5H6a2 2 0 0 0-2 2v13h14V7a2 2 0 0 0-2-2h-2"/><rect x="8" y="3" width="6" height="4" rx="1"/><path d="M8 11h6m-6 4h4"/>'
});
function galleryContent(){
  const gallery=state.photos.map((p,i)=>`<article class="photo-item${i===0?' cover':''}" draggable="true" data-photo="${esc(p.id)}">
    <img src="${esc(p.url)}" alt="Zdjęcie ${i+1}" loading="lazy"><span class="photo-number${i===0?' primary':''}">${i===0?'Okładka':i+1}</span>
    <div class="photo-tools"><button class="cover-btn" data-action="cover" data-id="${esc(p.id)}"${i===0?' disabled':''}>${i===0?'Zdjęcie główne':'Ustaw jako główne'}</button>
    <button class="icon-btn" data-action="photo-left" data-id="${esc(p.id)}"${i===0?' disabled':''} aria-label="Przesuń zdjęcie ${i+1} w lewo">${icon('arrow-left')}</button>
    <button class="icon-btn" data-action="photo-right" data-id="${esc(p.id)}"${i===state.photos.length-1?' disabled':''} aria-label="Przesuń zdjęcie ${i+1} w prawo">${icon('arrow')}</button>
    <button class="icon-btn" data-action="remove-photo" data-id="${esc(p.id)}" aria-label="Usuń zdjęcie ${i+1}">${icon('trash')}</button></div></article>`).join('');
  return `<label class="dropzone gallery-drop" id="photo-drop" tabindex="0" role="button" aria-label="Dodaj zdjęcia samochodu">
    <span class="drop-symbol">${icon('images')}</span><strong>Przeciągnij zdjęcia lub <span>wybierz pliki</span></strong>
    <small>JPG, PNG, WebP lub AVIF · do 20 MB na zdjęcie</small><input id="photos-input" type="file" accept="image/jpeg,image/png,image/webp,image/avif" multiple hidden></label>
    <div id="upload-feedback" class="upload-feedback" role="status"></div><div class="photo-grid" id="photo-grid">${gallery}</div>
    ${gallery?'<p class="footnote">Pierwsze zdjęcie jest okładką. Kolejność zmienisz, przeciągając zdjęcia lub używając strzałek.</p>':''}`;
}
function setText(sel,value){
  const node=$(sel);
  if(node&&node.textContent!==value)node.textContent=value;
}
function toast(message,undo=false){
  clearTimeout(toastTimer);
  const dialog=$('#dialog');
  let surface=$('#toast');
  if(dialog.open){
    surface=$('#dialog-feedback');
    if(!surface){surface=document.createElement('p');surface.id='dialog-feedback';surface.setAttribute('role','status');$('#dialog-body').append(surface)}
  }
  surface.innerHTML=esc(message)+(undo?'<button data-action="undo-photo">Cofnij</button>':'');
  if(surface.id==='toast')surface.classList.add('show');
  toastTimer=setTimeout(()=>{if(surface.id==='toast')surface.classList.remove('show');else surface.remove()},undo?8500:4500);
}

/* Stan panelu ↔ dane auta. fromCar() czyta dane z bazy, payload() zamienia stan na pola zapisu
   (te same nazwy, które przyjmuje CarController::validateCar). Przy edycji wysyłane są tylko pola,
   które różnią się od stanu z chwili otwarcia, więc niezmienione dane i pola spoza panelu zostają w bazie. */
const groupKeys={'Bezpieczeństwo':'safety','Komfort i multimedia':'comfort','Wyposażenie zewnętrzne':'exterior','Wyposażenie wnętrza':'interior'};
const legacyGroups={safety:'Bezpieczeństwo',assist:'Bezpieczeństwo',driving:'Bezpieczeństwo',comfort:'Komfort i multimedia',komfort:'Komfort i multimedia',multimedia:'Komfort i multimedia',exterior:'Wyposażenie zewnętrzne',lights:'Wyposażenie zewnętrzne',interior:'Wyposażenie wnętrza'};
const paintAliases={'maska silnika':'hood','klapa':'trunk','drzwi p-l':'doorFL','drzwi p-p':'doorFR','drzwi t-l':'doorRL','drzwi t-p':'doorRR','blotnik p-l':'frontLeft','blotnik p-p':'frontRight','blotnik t-l':'rearLeft','blotnik t-p':'rearRight'};
const tirePositions={fl:'front_left',fr:'front_right',rl:'rear_left',rr:'rear_right'};
// Schemat nadwozia w panelu to wycinek zdjęcia /img/body-types-top/sedan.png z ogłoszenia: punkty zapisujemy w układzie ogłoszenia.
const mapBox={x:27.435,w:45.203,y:3.397,h:94.064};
const str=v=>v===null||v===undefined?'':String(v);
const plainNumber=v=>{const s=str(v);return /^\d+\.0+$/.test(s)?s.replace(/\.0+$/,''):s};
const yesNo=v=>v===null||v===undefined?'':v?'Tak':'Nie';
const clamp=v=>Math.max(0,Math.min(100,v));
function fromCar(c){
  const d=blankDraft();
  Object.assign(d,{listingType:c.has_certicheck?'certicheck':'standard',listingTitle:str(c.listing_title),brand:str(c.brand),model:str(c.model),version:str(c.equipment_version),
    year:str(c.production_year),firstReg:str(c.first_registration),fuel:str(c.fuel_type),engine:str(c.engine_version),capacity:str(c.engine_capacity),power:str(c.power_hp),
    gearbox:str(c.transmission),drive:str(c.drivetrain),body:str(c.body_type),seats:str(c.seats),mileage:str(c.mileage),color:str(c.color),vehicleType:str(c.vehicle_type),
    price:plainNumber(c.price),doc:str(c.taxation),pcc:yesNo(c.pcc_exempt),registrationReady:yesNo(c.registration_ready),country:str(c.country_registration),
    owners:str(c.previous_owners),imported:c.is_imported?'Tak':'Nie',keys:str(c.number_of_keys),book:str(c.service_book_status),description:str(c.description),
    featured:c.is_featured,newCar:c.is_new,delivery:c.home_delivery,readyNow:c.available_now,
    vehicleStatus:c.is_sold||c.status==='sold'?'sold':c.status==='reserved'?'reserved':c.status==='draft'?'preparation':'available',
    seoTitle:str(c.meta_title),seoDescription:str(c.meta_description),seoSlug:str(c.slug)});
  const eq=c.equipment;
  if(Array.isArray(eq))d.equipment=eq.filter(n=>typeof n==='string'&&n.trim()).map(n=>n.trim());
  else if(eq&&typeof eq==='object')for(const [cat,items] of Object.entries(eq)){
    const list=Array.isArray(items)?items:String(items??'').split('\n');
    for(const raw of list){const n=String(raw??'').trim();if(!n||d.equipment.some(x=>norm(x)===norm(n)))continue;d.equipment.push(n);if(legacyGroups[cat.toLowerCase()])d.groups[n]=legacyGroups[cat.toLowerCase()]}
  }
  d.highlights=cleanHighlights((c.highlighted_equipment||[]).map(k=>highlightLabels.get(k)));
  const pm=c.paint_measurements,partByLabel=new Map(paintParts.map(([k,label])=>[norm(label),k]));
  const pmRows=Array.isArray(pm)?pm:pm&&typeof pm==='object'?Object.entries(pm).map(([area,value])=>({area,value})):[];
  for(const row of pmRows){const k=partByLabel.get(norm(row?.area))||paintAliases[norm(row?.area)]||(paintParts.some(([p])=>p===row?.area)?row.area:null);const v=str(row?.value).trim();if(k&&v!==''&&d.paint[k]===undefined)d.paint[k]=v}
  if(c.tire_set){const t=c.tire_set;d.tireSeason=str(t.tire_type);d.rimType=str(t.rim_type);d.rimSize=str(t.rim_size);d.rimCondition=str(t.rim_condition);for(const [k,pos] of Object.entries(tirePositions))d.tires[k]=plainNumber(t.tires?.[pos])}
  d.wear=c.damages.map(m=>({id:uid(),damageId:m.id,area:m.area,kind:['usage','defect','repair'].includes(m.type)?m.type:['','low','minor','niski'].includes(String(m.severity??'').toLowerCase())?'usage':'defect',
    x:m.x===null?50:clamp((m.x-mapBox.x)/mapBox.w*100),y:m.y===null?50:clamp((m.y-mapBox.y)/mapBox.h*100),note:str(m.description),photo:m.photo,initialPhoto:m.photo}));
  d.photos=c.gallery.map(p=>({id:'img-'+p.id,imageId:p.id,url:p.url,name:'',size:0}));
  d.outFiles=c.exterior;d.inFiles=c.interior;
  return d;
}
const nullable=v=>{const s=String(v??'').trim();return s===''?null:s};
const yesNoValue=v=>v==='Tak'?true:v==='Nie'?false:null;
const round2=v=>Math.round(v*100)/100;
function payload(d){
  const groups=groupsForCar(d),equipment=Object.fromEntries(Object.entries(groups).filter(([,items])=>items.length).map(([k,items])=>[groupKeys[k],items]));
  const paint=paintParts.filter(([k])=>String(d.paint[k]??'').trim()!=='').map(([k,label])=>({area:label,value:Number(d.paint[k])}));
  const tires=Object.entries(tirePositions).filter(([k])=>String(d.tires[k]??'').trim()!=='').map(([k,position])=>({position,tread_depth:number(d.tires[k])}));
  const hasTires=tires.length||d.tireSeason||d.rimType||d.rimSize||d.rimCondition;
  const status={available:'active',reserved:'reserved',sold:'sold',preparation:'draft'}[d.vehicleStatus];
  return {
    brand_name:nullable(d.brand),model:nullable(d.model),listing_title:nullable(d.listingTitle),production_year:nullable(d.year),first_registration:nullable(d.firstReg),
    fuel_type:nullable(d.fuel),engine_version:nullable(d.engine),engine_capacity:nullable(d.capacity),power_hp:nullable(d.power),transmission:nullable(d.gearbox),
    drivetrain:nullable(d.drive),body_type:nullable(d.body),seats:nullable(d.seats),mileage:nullable(d.mileage),color:nullable(d.color),vehicle_type:nullable(d.vehicleType),
    price:nullable(d.price),taxation:nullable(d.doc),is_featured:!!d.featured,is_new:!!d.newCar,home_delivery:!!d.delivery,available_now:!!d.readyNow,status,is_sold:status==='sold',
    country_registration:nullable(d.country),previous_owners:nullable(d.owners),is_imported:d.imported==='Tak',number_of_keys:nullable(d.keys),
    pcc_exempt:yesNoValue(d.pcc),registration_ready:yesNoValue(d.registrationReady),service_book_status:nullable(d.book),
    description:nullable(d.description),equipment:Object.keys(equipment).length?equipment:null,
    highlighted_equipment:d.highlights.filter(Boolean).map(l=>highlightKeys.get(l)).filter(Boolean),
    has_certicheck:d.listingType==='certicheck',
    paint_measurements:paint.length?paint:null,
    tire_sets:hasTires?[{set_number:1,is_mounted:true,tire_type:nullable(d.tireSeason),rim_type:nullable(d.rimType),rim_size:nullable(d.rimSize),rim_condition:nullable(d.rimCondition),tires}]:[],
    damages:d.wear.map(m=>{const replaced=m.initialPhoto&&m.photo!==m.initialPhoto;return {id:m.damageId??null,area:m.area||wearKinds[m.kind][0],type:m.kind,severity:m.kind==='usage'?'low':'warning',description:m.note,
      position_x:round2(mapBox.x+m.x*mapBox.w/100),position_y:round2(mapBox.y+m.y*mapBox.h/100),position_view:'top',pending_images:m.photo?.path?[m.photo.path]:[],
      remove_image:replaced&&!m.initialPhoto.imageId,remove_photos:replaced&&m.initialPhoto.imageId?[m.initialPhoto.imageId]:[]}}),
    meta_title:nullable(d.seoTitle),meta_description:nullable(d.seoDescription),slug:slugify(d.seoSlug)||seoDefaults(d).slug||null
  };
}
const certiOnly=['paint_measurements','tire_sets','damages'];
function mediaPayload(){
  const out={};
  if(!editing){
    out.pending_gallery=state.photos.map(p=>p.path);
    for(const side of ['out','in'])for(const f of state[side+'Files'])out['pending_'+tourFields[side][f.kind]]=f.path;
    return out;
  }
  const ids=state.photos.map(p=>p.imageId),before=initial.photos.map(p=>p.imageId);
  if(ids.join()!==before.join()){out.image_order=ids;if(ids.length)out.primary_image_id=ids[0];out.delete_images=before.filter(id=>!ids.includes(id))}
  for(const side of ['out','in']){const kinds=state[side+'Files'].map(f=>f.kind);for(const f of initial[side+'Files'])if(!kinds.includes(f.kind))out[tourFields[side].remove[f.kind]]=true}
  return out;
}
function changes(){
  const now=payload(state),body={};
  if(!editing){for(const [k,v] of Object.entries(now))if(!(certiOnly.includes(k)&&state.listingType!=='certicheck'))body[k]=v}
  else{const was=payload(initial);for(const [k,v] of Object.entries(now))if(JSON.stringify(v)!==JSON.stringify(was[k])&&!(certiOnly.includes(k)&&state.listingType!=='certicheck'))body[k]=v;
    body.brand_name=now.brand_name;body.model=now.model}
  return {...body,...mediaPayload()};
}

function saveStatus(label,error=false){
  const button=$('#save-status');
  button.classList.toggle('error',error);
  button.title='Zapisz szkic teraz (Ctrl lub ⌘ + S)';
  if(button.dataset.label!==label){
    button.dataset.label=label;button.innerHTML=icon(error?'info':'cloud')+'<span>'+esc(label)+'</span>';
    setText('#save-announcement',label);
  }
}
function changed(){
  dirtyVersion++;
  saveStatus('Niezapisane zmiany');updateLive();
}
const fieldTabs={brand_name:'basic',brand_id:'basic',model:'basic',listing_title:'basic',production_year:'basic',first_registration:'basic',fuel_type:'basic',engine_version:'basic',engine_capacity:'basic',power_hp:'basic',transmission:'basic',drivetrain:'basic',body_type:'basic',seats:'basic',mileage:'basic',color:'basic',vehicle_type:'basic',price:'basic',taxation:'basic',status:'basic',country_registration:'history',previous_owners:'history',number_of_keys:'history',description:'description',meta_title:'seo',meta_description:'seo',slug:'seo',paint_measurements:'paint',tire_sets:'tires',damages:'wear'};
// Zapis z dużą liczbą zdjęć trwa kilka sekund: przyciski pokazują, że strona pracuje (do przeładowania po sukcesie).
function busyButtons(mode,on){
  const buttons=[['#next-tab',mode==='publish'?'Publikuję…':null],['#cc-final-save','Zapisuję…'],['.actions [data-action="save"]','Zapisuję…']];
  for(const [sel,label] of buttons){
    const b=$(sel);if(!b||b.hidden)continue;
    if(on){b.dataset.html=b.innerHTML;b.disabled=true;b.setAttribute('aria-busy','true');if(label)b.innerHTML='<span class="cc-spin" aria-hidden="true"></span>'+label}
    else if(b.dataset.html!==undefined){b.innerHTML=b.dataset.html;delete b.dataset.html;b.disabled=false;b.removeAttribute('aria-busy')}
  }
}
async function save(mode){
  if(saving)return;
  if(uploads){toast('Trwa wysyłanie plików. Poczekaj na zakończenie.');return}
  if(!state.listingType){focusError({key:'listingType',step:'basic'});toast('Wybierz rodzaj ogłoszenia.');return}
  if(!state.brand.trim()||!state.model.trim()){focusError({key:state.brand.trim()?'model':'brand',step:'basic'});toast('Uzupełnij markę i model, żeby zapisać ogłoszenie.');return}
  if(mode==='publish'&&state.vehicleStatus==='preparation'){state.vehicleStatus='available';updateLive();if(current==='basic')render()}
  const body=changes();
  if(mode==='draft'&&!editing){body.status='draft';body.is_sold=false}
  saving=true;saveStatus(mode==='publish'?'Publikowanie…':'Zapisywanie…');busyButtons(mode,true);
  let res,data={};
  try{
    res=await fetch(boot.urls.save,{method:editing?'PUT':'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN':boot.csrf},body:JSON.stringify(body)});
    try{data=await res.json()}catch{}
  }catch{res=null}
  saving=false;
  if(res?.ok&&data.success!==false){
    savedVersion=dirtyVersion;leaving=true;saveStatus('Zapisano');
    const url=new URL(data.redirect||boot.urls.edit,location.href);
    if(mode==='publish')url.searchParams.set('opublikowano','1');
    url.hash=current;
    if(url.pathname+url.search===location.pathname+location.search){history.replaceState(null,'',url.href);location.reload()}
    else location.assign(url.href);
    return;
  }
  busyButtons(mode,false);
  saveStatus('Nie zapisano · spróbuj ponownie',true);
  if(res?.status===422&&data.errors){
    const errors=Object.entries(data.errors).map(([k,msgs])=>({step:fieldTabs[k.split('.')[0]]||'basic',key:{brand_name:'brand',production_year:'year',model:'model',mileage:'mileage',price:'price',power_hp:'power',engine_capacity:'capacity',seats:'seats',slug:'seoSlug',meta_title:'seoTitle',meta_description:'seoDescription',description:'description',listing_title:'listingTitle'}[k]||k,label:msgs[0]}));
    showDialog('Popraw dane',`<p class="announcement">Serwer nie przyjął części danych. Wybierz pole, żeby do niego przejść.</p><div class="fix-list">${errors.map(e=>`<button data-action="focus-error" data-step="${e.step}" data-key="${esc(e.key)}">${esc(e.label)}</button>`).join('')}</div>`,'<button class="btn outline" data-action="close-dialog">Wróć</button>');
    return;
  }
  const msg=!res?'Brak połączenia z serwerem. Dane są nadal w formularzu, spróbuj ponownie.':res.status===419?'Sesja wygasła. Otwórz panel w nowej karcie, zaloguj się i wróć tutaj, żeby zapisać.':(data.message||'Błąd serwera ('+res.status+'). Spróbuj ponownie.');
  showDialog('Nie udało się zapisać',`<p class="announcement">${esc(msg)}</p>`,'<button class="btn primary" data-action="close-dialog">Rozumiem</button>');
}
function showPublished(){
  const visible=state.vehicleStatus==='available';
  const label=statusOptions.find(([v])=>v===state.vehicleStatus)?.[1];
  showDialog(visible?'Ogłoszenie opublikowane':'Ogłoszenie zapisane',`<div class="finished-box">${icon('check-circle')}<div><strong>${esc(displayTitle())}</strong><p>${esc(money())} · ${photoCount(state.photos.length)}</p></div></div><p class="announcement">${visible?'Ogłoszenie jest widoczne na certicars.pl.':`Ogłoszenie ma status „${esc(label)}” i nie jest widoczne w ofercie na stronie.`}</p>`,`${visible?`<a class="btn outline" href="${esc(boot.urls.public)}" target="_blank" rel="noopener">${icon('eye')}Zobacz ogłoszenie</a>`:''}<button class="btn outline" data-action="close-dialog">Wróć do ogłoszenia</button><button class="btn primary" data-action="new">Dodaj kolejne auto</button>`);
}
function listingUrl(input){
  let text=String(input).trim();
  if(/^(?:www\.)?otomoto\.pl\//i.test(text))text='https://'+text;
  const url=new URL(text);
  if(url.protocol!=='https:'||!['www.otomoto.pl','otomoto.pl'].includes(url.hostname)||url.port||url.username||url.password||
    !/^\/[a-z0-9-]+\/oferta\/[a-z0-9._%-]+\/?$/i.test(url.pathname))throw Error('Nieprawidłowy link OTOMOTO');
  url.search='';url.hash='';
  return url.href;
}
const labels={
 brand:['Marka','Marka pojazdu'],model:['Model','Model pojazdu'],version:['Wersja','Wersja wyposażenia'],
 year:['Rok produkcji','Rok','Rocznik'],engine:['Silnik'],mileage:['Przebieg'],price:['Cena','Cena brutto'],
 fuel:['Rodzaj paliwa','Paliwo'],gearbox:['Skrzynia biegów','Skrzynia'],body:['Typ nadwozia','Nadwozie','Rodzaj nadwozia'],
 power:['Moc','Moc silnika'],capacity:['Pojemność skokowa','Pojemność silnika','Pojemność'],
 color:['Kolor','Kolor nadwozia'],drive:['Napęd','Rodzaj napędu'],seats:['Liczba miejsc','Ilość miejsc'],
 country:['Kraj pochodzenia'],firstReg:['Data pierwszej rejestracji','Pierwsza rejestracja'],
 owners:['Liczba właścicieli'],keys:['Liczba kluczyków'],imported:['Importowany'],registrationReady:['Przygotowany do rejestracji'],book:['Książka serwisowa'],vehicleType:['Typ samochodu'],doc:['Dokument sprzedaży','Forma sprzedaży'],description:['Opis','Opis pojazdu'],equipment:['Wyposażenie']
};
const keysByLabel=new Map(Object.entries(labels).flatMap(([k,names])=>names.map(n=>[norm(n),k])));
function readLines(text){
  const out={},description=[],equipment=[];
  let pending='',section='',lastAmount='';
  for(const raw of text.split(/\r?\n/)){
    const line=raw.replace(/^[✔✓★⭐➤▶•▪–—┃|*#\s-]+/u,'').trim();
    if(!line){if(section==='description'&&description.at(-1))description.push('');continue}
    if(/^(podobne ogłoszenia|inne oferty|inne ogłoszenia|oferta dnia|ogłoszenia podobne|zobacz również|dane sprzedawcy|sprawdź historię pojazdu)$/i.test(line))break;
    const split=line.match(/^(.{1,50}?)\s*(?:[:：=]|\t+)\s*(.*)$/);
    const rawLabel=norm(split?split[1]:line);if(rawLabel==='vin'||rawLabel==='numer vin'){pending='ignoredVin';section='';if(split?.[2])pending='';continue}const key=keysByLabel.get(rawLabel);
    if(key){
      pending='';section=['description','equipment'].includes(key)?key:'';
      if(!section){
        if(split?.[2])out[key]??=split[2];else pending=key;
      }else if(split?.[2])(key==='description'?description:equipment).push(split[2]);
      continue;
    }
    if(/^(szczegóły|podstawowe informacje|dane techniczne|historia|lokalizacja|finansowanie|kontakt|bezpieczeństwo i historia|informacje podstawowe|stan i historia)$/i.test(line)){pending='';section='';continue}
    if(pending){if(pending!=='ignoredVin')out[pending]??=line;pending='';continue}
    if(!out.price&&/^(PLN|zł|EUR|€)$/i.test(line)&&lastAmount)out.price=lastAmount+' '+line;
    lastAmount=/^\d[\d .,]*$/.test(line)?line:'';
    if(!out.price&&/^\d[\d .,]*\s*(PLN|zł|EUR|€)(?:\s+brutto)?$/i.test(line))out.price=line;
    if(section==='description')description.push(raw.trim());
    if(section==='equipment')equipment.push(line);
  }
  if(description.length)out.description=description.join('\n').trim();
  const known=Object.values(equipmentGroups).flat(),dict=new Map(known.map(n=>[norm(n),n]));
  const items=equipment.flatMap(l=>l.split(/[,;•]/)).map(x=>x.trim()).filter(x=>x&&x.length<=90&&!/^(pokaż|zwiń|zobacz|audio i multimedia|komfort i dodatki|bezpieczeństwo|osiągi i tuning|systemy wspomagania kierowcy)/i.test(x));
  if(items.length)out.equipment=[...new Set(items.map(v=>dict.get(norm(v))||v))].slice(0,150);
  return out;
}
function fromMarkup(html){
  const template=document.createElement('template');
  template.innerHTML=html;
  const root=template.content,objects=[];
  function collect(item){
    if(Array.isArray(item)){item.forEach(collect);return}
    if(!item||typeof item!=='object')return;
    if(/^(Car|Vehicle|Product|MotorVehicle)$/i.test(String(item['@type'])))objects.push(item);
    for(const k of ['@graph','mainEntity','itemOffered'])if(item[k])collect(item[k]);
  }
  for(const el of root.querySelectorAll('script[type="application/ld+json"]')){
    try{collect(JSON.parse(el.textContent))}catch{}
  }
  const ad=objects.find(x=>x.model&&x.brand)||objects[0]||{};
  const scalar=v=>Array.isArray(v)?scalar(v[0]):v&&typeof v==='object'?v.value??v.name??'':v;
  const offer=[ad.offers].flat()[0]||{},engine=[ad.vehicleEngine].flat()[0]||{};
  const unit=String(engine.enginePower?.unitCode||engine.enginePower?.unitText||'').toLowerCase();
  const amount=offer.price||root.querySelector('meta[property="product:price:amount"]')?.content;
  const currency=offer.priceCurrency||root.querySelector('meta[property="product:price:currency"]')?.content||'';
  const data={brand:scalar(ad.brand||ad.manufacturer),model:scalar(ad.model),version:scalar(ad.vehicleConfiguration),
    year:scalar(ad.productionDate||ad.vehicleModelDate),mileage:scalar(ad.mileageFromOdometer),fuel:scalar(ad.fuelType||engine.fuelType),
    gearbox:scalar(ad.vehicleTransmission),color:scalar(ad.color),body:scalar(ad.bodyType),drive:scalar(ad.driveWheelConfiguration),
    seats:scalar(ad.seatingCapacity||ad.vehicleSeatingCapacity),country:scalar(ad.countryOfOrigin),
    firstReg:ad.dateVehicleFirstRegistered,description:ad.description,price:amount?String(amount)+' '+currency:'',
    capacity:scalar(engine.engineDisplacement),[unit.startsWith('kw')?'kw':'power']:scalar(engine.enginePower)};
  if(/mi|smi/i.test(ad.mileageFromOdometer?.unitCode||''))delete data.mileage;
  if(/^(ltr|l)$/i.test(engine.engineDisplacement?.unitCode||''))data.capacity=Number(data.capacity)*1000;
  for(const p of [ad.additionalProperty||[]].flat()){
    const key=keysByLabel.get(norm(p?.name));if(key&&!data[key])data[key]=scalar(p);
  }
  root.querySelectorAll('script,style,svg,noscript,nav,footer,template').forEach(el=>el.remove());
  root.querySelectorAll('br,p,div,li,dt,dd,tr,td,h1,h2,h3,h4,section,article,span').forEach(el=>{el.before('\n');el.after('\n')});
  const visible=readLines((root.querySelector('main')||root).textContent.replace(/\n[ \t]*\n+/g,'\n'));
  for(const [key,value] of Object.entries(data))if(value!==undefined&&value!==null&&String(value).trim())visible[key]=value;
  return visible;
}
function normalizeImport(raw){
  const out={};
  if(raw.kw&&!raw.power)raw.power=String(Math.round(Number(raw.kw)*1.3596216));
  if(raw.version&&raw.model&&!norm(raw.model).includes(norm(raw.version)))raw.model+=' '+raw.version;
  pasteCurrency=/EUR|€/i.test(raw.price)?'EUR':/PLN|zł/i.test(raw.price)?'PLN':'';
  if(raw.price&&/netto|USD|GBP|CHF|mies|EUR|€/i.test(raw.price))delete raw.price;
  for(let [key,value] of Object.entries(raw)){
    if(!Object.hasOwn(importLabels,key)||value==null)continue;
    if(key==='equipment'){if(Array.isArray(value)&&value.length)out.equipment=value.filter(x=>typeof x==='string'&&x.trim()).slice(0,150);continue}
    value=String(value).trim().slice(0,key==='description'?20000:130);
    if(!value||/^(brak danych|nieznane|pokaż vin|undefined|null|-|—)$/i.test(value))continue;
    if(key==='power'&&/kW/i.test(value)){const hp=value.match(/(\d+)\s*KM/i);if(hp)value=hp[1];else key='kw'}
    if(key==='year')value=value.match(/(?:19|20)\d{2}/)?.[0]||'';
    if(['price','mileage','power','kw','capacity','seats'].includes(key))value=fixImportNumber(value);

    if(key==='firstReg'){
      value=value.replace(/^(\d{2})[./-](\d{2})[./-](\d{4})$/,'$3-$2-$1').slice(0,10);
      if(!/^\d{4}(-\d{2}-\d{2})?$/.test(value))continue;
    }
    if(['fuel','gearbox','drive','body','doc'].includes(key)){
      const n=norm(value).replace(/^https?:\/\/schema.org\//,'');
      const map={
        fuel:[[/plug|phev/,'Hybryda plug-in'],[/hybr|hev/,'Hybryda'],[/lpg/,'Benzyna + LPG'],[/diesel|napedowy/,'Diesel'],[/benz|petrol|gasoline/,'Benzyna'],[/ele[ck]/,'Elektryczny']],
        gearbox:[[/automat|dsg|cvt/,'Automatyczna'],[/manual/,'Manualna']],
        drive:[[/4x4|awd|fourwheel|allwheel/,'4x4'],[/przed|front|fwd/,'Na przednie koła'],[/tyl|rear|rwd/,'Na tylne koła']],
        body:[[/suv|terenow/,'SUV'],[/kombi|wagon/,'Kombi'],[/minivan/,'Minivan'],[/hatch/,'Hatchback'],[/pickup/,'Pick-up']],
        doc:[[/marz/,'Faktura VAT-marża'],[/23/,'Faktura VAT 23%'],[/umow/,'Umowa kupna-sprzedaży']]
      };
      value=optionSets[key].find(v=>norm(v)===n)||map[key].find(([re])=>re.test(n))?.[1]||'';
    }
    if(key==='kw'){value=String(Math.round(Number(value)*1.3596216));key='power'}
    if(['book','imported','registrationReady','pcc','vehicleType'].includes(key)){
      const options=key==='book'?optionSets.book:key==='vehicleType'?['Osobowy','Dostawczy']:optionSets.yes;
      value=options.find(v=>norm(v)===norm(value))||'';
    }
    if(value)out[key]=value;
  }
  return out;
}
function offerImport(raw){
  importCandidates=Object.entries(normalizeImport(raw));
  if(!importCandidates.length)return false;
  const rows=importCandidates.map(([k,v],i)=>{
    const old=state[k],filled=Array.isArray(old)?old.length:String(old||'').trim();
    const existing=filled?`<small>Teraz: ${esc(Array.isArray(old)?old.length+' pozycji':String(old).slice(0,80))}</small>`:'';
    return `<div class="import-row"><input id="candidate-${i}" type="checkbox" data-candidate="${i}" ${filled?'':'checked'}><label for="candidate-${i}">${esc(importLabels[k])}${existing}</label><strong>${esc(Array.isArray(v)?v.join(', '):v)}${k==='price'?' '+pasteCurrency:''}</strong></div>`;
  }).join('');
  showDialog('Sprawdź pobrane dane',`<p class="announcement">Zaznaczone dane trafią do formularza. Pola, które masz już wypełnione, możesz zastąpić ręcznie. Zdjęcia dodasz w galerii.</p><div class="import-review">${rows}</div>`,'<button class="btn outline" data-action="select-candidates">Zaznacz wszystko</button><button class="btn primary" data-action="apply-import">Wstaw zaznaczone</button>');
  return true;
}
function fromServerImport(data){
  const raw={brand:data.brand,model:data.model,version:data.version,year:data.production_year,firstReg:data.first_registration,mileage:data.mileage,capacity:data.engine_capacity,power:data.power_hp,
    fuel:data.fuel_type,gearbox:data.transmission,drive:data.drive_type,body:data.body_type,color:data.color,seats:data.seats,country:data.country_registration,owners:data.previous_owners,
    description:data.description,equipment:Array.isArray(data.equipment)?data.equipment:data.equipment?Object.values(data.equipment):undefined,
    price:data.price?data.price+' '+(data.currency||'PLN'):undefined};
  if(data.imported!==undefined)raw.imported=data.imported?'Tak':'Nie';
  return Object.fromEntries(Object.entries(raw).filter(([,v])=>v!==undefined&&v!==null&&v!==''));
}
function showImport(message=''){
  showDialog('Wklej treść ogłoszenia',`<p class="announcement">${esc(message)} Skopiuj treść oferty razem z nazwami pól. Możesz też wczytać stronę ogłoszenia zapisaną jako HTML.</p>
  <textarea id="import-text" class="control" aria-label="Treść ogłoszenia" placeholder="Marka pojazdu&#10;Ford&#10;Model pojazdu&#10;EcoSport&#10;Przebieg&#10;102 000 km"></textarea>
  <label class="text-btn">Wczytaj plik HTML<input type="file" hidden id="saved-html" accept=".html,.htm,text/html"></label>`,
  '<button class="btn outline" data-action="close-dialog">Anuluj</button><button class="btn primary" data-action="parse-import">Rozpoznaj dane</button>');
  $('#saved-html').onchange=async e=>{
    const file=e.target.files[0];if(!file)return;
    try{importSource=state.originUrl;if(!offerImport(fromMarkup(await file.text())))toast('Brak rozpoznanych pól w pliku. Wklej treść ogłoszenia.')}
    catch{toast('Nie udało się odczytać pliku HTML.')}
  };
  $('#import-text').focus();
}
async function serverImport(url,body){
  try{
    const res=await fetch(url,{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN':boot.csrf},body:JSON.stringify(body),signal:AbortSignal.timeout(30000)});
    const data=await res.json();
    return res.ok&&data.success?fromServerImport(data.data||{}):null;
  }catch{return null}
}
async function reviewImport(){
  const text=$('#import-text').value,button=$('[data-action="parse-import"]');
  if(!text.trim()){toast('Wklej dane razem z nazwami pól, np. „Marka: Ford”.');return}
  importSource=state.originUrl;
  button.disabled=true;
  const server=await serverImport(boot.urls.otomotoPaste,{text});
  button.disabled=false;
  if(!offerImport({...readLines(text),...(server||{})}))toast('Wklej dane razem z nazwami pól, np. „Marka: Ford”.');
}
async function fetchOto(){
  const button=$('#fetch-oto'),status=$('#import-status'),input=$('#oto-url');
  if(button.disabled)return;
  let url;
  try{url=listingUrl(input.value)}catch{
    status.hidden=false;status.textContent='Wklej pełny link do oferty OTOMOTO, np. z działu osobowe lub dostawcze.';input.focus();return;
  }
  const original=state.originUrl,iconLabel=button.innerHTML;
  button.disabled=true;button.textContent='Pobieram…';button.setAttribute('aria-busy','true');status.hidden=true;
  const data=await serverImport(boot.urls.otomoto,{url});
  button.disabled=false;button.innerHTML=iconLabel;button.removeAttribute('aria-busy');
  if(state.originUrl!==original)return;
  importSource=original;
  if(!data||!offerImport(data))showImport('Nie udało się odczytać tej oferty z linku.');
}
function fixImportNumber(value){
  const match=value.toLowerCase().replace(/[\u00a0\u202f]/g,' ').match(/(\d[\d .,]*)(?:\s*(tys\.?|tysiąc\w*))?/u);
  if(!match)return '';
  let numeric=match[1].trim().replace(/\s/g,'');
  if(match[2])numeric=numeric.replace(',','.');
  else if(/^\d{1,3}([.,]\d{3})+$/.test(numeric))numeric=numeric.replace(/[.,]/g,'');
  else numeric=numeric.replace(',','.');
  const result=Number(numeric)*(match[2]?1000:1);
  return Number.isFinite(result)?String(result):'';
}
function bindEditor(){
  document.addEventListener('focusout',e=>{if(e.target.id==='f-listingTitle'&&!state.listingTitle.trim()){state.listingTitle='';e.target.value=automaticTitle();}});
  document.addEventListener('input',e=>{
    const t=e.target;
    if(t.dataset.ccPaint){if(t.value.trim())state.paint[t.dataset.ccPaint]=t.value;else delete state.paint[t.dataset.ccPaint];changed();return}
    if(t.dataset.ccTire){state.tires[t.dataset.ccTire]=t.value;changed();return}
    if(t.dataset.wearText){const m=state.wear.find(m=>m.id===t.dataset.wearText);if(m){m.note=t.value;changed()}return}
    if(t.dataset.equipmentGroup!==undefined){updateEquipmentGroup(t);return}
    const k=t.dataset.key;
    if(!k||t.type==='checkbox'||t.tagName==='SELECT')return;
    state[k]=t.value;t.classList.remove('invalid');t.removeAttribute('aria-invalid');changed();if(current==='seo')updateSeoPreview();
  });
  document.addEventListener('change',async e=>{
    const t=e.target;
    if(t.dataset.wearPhoto){const f=t.files[0];t.value='';if(f)await addWearPhoto(t.dataset.wearPhoto,f);return}
    if(t.dataset.tourFile){const files=Array.from(t.files);t.value='';await addTourFile(t.dataset.tourFile,files);return}
    if(t.dataset.highlightSlot!==undefined){const i=Number(t.dataset.highlightSlot);while(state.highlights.length<6)state.highlights.push('');state.highlights[i]=t.value;changed();equipmentResults();$('#slot-'+i)?.focus();return}
    if(t.id==='photos-input'){const files=Array.from(t.files);t.value='';await readAttachments(files);return}
    const k=t.dataset.key;
    if(!k||t.type!=='checkbox'&&t.tagName!=='SELECT')return;
    state[k]=t.type==='checkbox'?t.checked:t.value;
    t.classList.remove('invalid');t.removeAttribute('aria-invalid');changed();
  });
  document.addEventListener('keydown',e=>{
    if((e.ctrlKey||e.metaKey)&&e.key.toLowerCase()==='s'){e.preventDefault();save('draft')}
  });
  window.addEventListener('beforeunload',e=>{if(!leaving&&(uploads||savedVersion<dirtyVersion)){e.preventDefault();e.returnValue=''}});
}
function init(){
  state=boot.car?fromCar(boot.car):blankDraft();
  initial=structuredClone(state);
  setupNav();
  hydrateIcons();bindEditor();
  const hash=location.hash.slice(1);
  syncTabs();if(tabs.some(t=>t[0]===hash))current=hash;
  render();
  saveStatus(editing?'Zapisano '+new Date(boot.car.updated_at).toLocaleString('pl-PL',{day:'numeric',month:'short',hour:'2-digit',minute:'2-digit'}):'Jeszcze niezapisane');
  const params=new URLSearchParams(location.search);
  if(params.has('opublikowano')){params.delete('opublikowano');history.replaceState(null,'',location.pathname+(params.size?'?'+params:'')+location.hash);showPublished()}
  else if(boot.flash.error||boot.flash.warning)showDialog(boot.flash.error?'Nie udało się zapisać':'Zapisano z uwagami',`<p class="announcement">${esc(boot.flash.error||boot.flash.warning)}</p>`,'<button class="btn primary" data-action="close-dialog">Rozumiem</button>');
  else if(boot.flash.success)toast(boot.flash.success);
}
document.addEventListener('click',async e=>{
  const map=e.target.closest('#cc-car-map');
  if(map&&state?.listingType==='certicheck'&&!e.target.closest('[data-action]')){const r=map.getBoundingClientRect();addWearPoint((e.clientX-r.left)/r.width*100,(e.clientY-r.top)/r.height*100);return}
  const el=e.target.closest('[data-action]');
  if(!el||el.disabled||!state)return;
  if(el.tagName==='A')e.preventDefault();
  const action=el.dataset.action;
  switch(action){
    case 'listing-type':{const v=el.dataset.value;if(v===state.listingType)break;if(state.listingType==='certicheck'&&v==='standard'&&(state.wear.length||Object.values(state.paint).some(Boolean)||Object.values(state.tires).some(Boolean))){showDialog('Zmień rodzaj ogłoszenia?','<p>Dane CertiCheck pozostaną zapisane przy aucie, ale nie będą widoczne w zwykłym ogłoszeniu.</p>','<button class="btn outline" data-action="close-dialog">Anuluj</button><button class="btn primary" data-action="confirm-standard">Zmień na zwykłe</button>');break}setListingType(v);break}
    case 'confirm-standard':closeDialog();setListingType('standard');break;
    case 'wear-kind':wearKind=el.dataset.value;render();break;
    case 'wear-add':addWearPoint(50,50);break;
    case 'wear-delete':state.wear=state.wear.filter(m=>m.id!==el.dataset.id);changed();render();break;
    case 'wear-photo-delete':{const m=state.wear.find(m=>m.id===el.dataset.id);if(m){m.photo=null;changed();render()}break}
    case 'wear-focus':document.getElementById('wear-note-'+el.dataset.id)?.focus();break;
    case 'suggest-highlights':suggestHighlights();break;
    case 'apply-highlights':applyHighlights();break;
    case 'title-reset':state.listingTitle='';changed();render();break;
    case 'seo-reset':state.seoTitle=state.seoDescription=state.seoSlug='';changed();render();break;
    case 'go':go(el.dataset.step);break;
    case 'fetch-oto':await fetchOto();break;
    case 'focus-error':focusError(el.dataset);break;
    case 'save':await save('draft');break;
    case 'close-dialog':closeDialog();break;
    case 'new':location.assign(boot.urls.create);break;
    case 'drafts':location.assign(boot.urls.index);break;
    case 'previous':go(tabs[Math.max(0,tabs.findIndex(t=>t[0]===current)-1)][0]);break;
    case 'finish':await finish();break;
    case 'bold':{
      const t=$('#f-description'),start=t.selectionStart,end=t.selectionEnd;
      const value=t.value.slice(start,end);
      t.setRangeText('**'+value+'**',start,end,'end');t.focus();t.setSelectionRange(start+2,end+2);
      state.description=t.value;changed();break;
    }
    case 'cover':case 'photo-left':case 'photo-right':case 'remove-photo':{
      const i=state.photos.findIndex(p=>p.id===el.dataset.id);
      if(i<0)break;
      if(action==='remove-photo'){
        lastRemoved={photo:state.photos.splice(i,1)[0],index:i};
        changed();render();toast('Usunięto zdjęcie.',true);break;
      }
      const j=action==='cover'?0:i+(action==='photo-left'?-1:1);
      if(j>=0&&j<state.photos.length&&i!==j){
        state.photos.splice(j,0,state.photos.splice(i,1)[0]);changed();render();
        $(`[data-photo="${CSS.escape(el.dataset.id)}"] button:not(:disabled)`)?.focus({preventScroll:true});
      }break;
    }
    case 'undo-photo':
      if(lastRemoved){state.photos.splice(lastRemoved.index,0,lastRemoved.photo);lastRemoved=null;changed();render();toast('Przywrócono zdjęcie.')}break;
    case 'remove-tour-file':{const side=el.dataset.value;if(['out','in'].includes(side)){state[side+'Files'].splice(Number(el.dataset.index),1);changed();render()}break}
    case 'import':showImport();break;
    case 'parse-import':await reviewImport();break;
    case 'select-candidates':$$('[data-candidate]').forEach(c=>c.checked=true);break;
    case 'apply-import':{
      const selected=$$('[data-candidate]:checked');
      if(!selected.length){toast('Zaznacz dane, które chcesz przenieść.');break}
      for(const check of selected){const [k,v]=importCandidates[Number(check.dataset.candidate)];if(k==='equipment'){state.equipment=[...new Set(v)];state.groups={}}else state[k]=v}
      state.originUrl=importSource;
      changed();closeDialog();$('#import-status').hidden=false;setText('#import-status','Przeniesiono pola: '+selected.length+'. Sprawdź dane i dodaj zdjęcia.');go('basic');break;
    }
  }
});
const paintParts=[['hood','Maska'],['frontLeft','Błotnik przedni lewy'],['frontRight','Błotnik przedni prawy'],['doorFL','Drzwi przednie lewe'],['doorFR','Drzwi przednie prawe'],['doorRL','Drzwi tylne lewe'],['doorRR','Drzwi tylne prawe'],['rearLeft','Błotnik tylny lewy'],['rearRight','Błotnik tylny prawy'],['trunk','Klapa bagażnika'],['roof','Dach']];
const tireParts=[['fl','Przód lewy'],['fr','Przód prawy'],['rl','Tył lewy'],['rr','Tył prawy']];
const wearKinds={usage:['Ślad użytkowania','●'],defect:['Widoczna niedoskonałość','▲'],repair:['Element po naprawie','↗']};
let wearKind='usage';
const carMapSrc=document.querySelector('meta[name="car-map"]').content;
function setListingType(v){if(!['standard','certicheck'].includes(v))return;state.listingType=v;current='basic';changed();render()}
function typeChooser(){return `<div class="cc-type-head"><div><h2>Rodzaj ogłoszenia</h2><p>Wybierz standard prezentacji samochodu.</p></div>${state.listingType?'<span class="cc-type-selected">'+icon('check')+' Wybrano</span>':''}</div><div class="cc-type-grid">${[['standard','car','Zwykłe ogłoszenie','Zdjęcia, widoki 360°, dane, opis i wyposażenie.'],['certicheck','shield','Ogłoszenie z CertiCheck','Dodatkowo pomiary lakieru, opon i ślady użytkowania.']].map(([v,i,t,desc])=>`<button type="button" class="cc-type-card ${state.listingType===v?'selected':''}" data-action="listing-type" data-value="${v}" aria-pressed="${state.listingType===v}"><span class="cc-type-icon">${icon(i)}</span><span><strong>${t}</strong><small>${desc}</small></span><span class="cc-radio">${state.listingType===v?icon('check'):''}</span></button>`).join('')}</div>` }
function paintForm(){return `<p class="cc-hint">Wprowadź rzeczywiste odczyty miernika w wybranych punktach nadwozia. Pomiary, których nie wpiszesz, nie trafią do danych ogłoszenia.</p><div class="cc-paint-grid">${paintParts.map(([k,label])=>`<div class="cc-measure"><label for="f-paint-${k}">${label}</label><div class="cc-measure-input"><input id="f-paint-${k}" data-cc-paint="${k}" class="control" inputmode="numeric" placeholder="—" value="${esc(state.paint[k]||'')}"><span>µm</span></div></div>`).join('')}</div><p class="cc-hint">µm – mikrometry. Puste pola są pomijane. Wartość 0 pozostaje odczytem, jeśli ją wpiszesz. Wynik pomiaru nie stanowi samodzielnej oceny historii napraw.</p>`}
function tiresForm(){return `<p class="cc-hint">Zamontowany komplet, zmierzona głębokość bieżnika.</p><div class="cc-tire-top">${field('tireSeason','Rodzaj opon','select',{options:['Letnie','Zimowe','Całoroczne','Mieszane']})}</div><div class="cc-tire-grid">${tireParts.map(([k,label])=>`<div class="cc-measure tire"><label for="f-tire-${k}">${label}</label><div class="cc-measure-input"><input id="f-tire-${k}" class="control" data-cc-tire="${k}" inputmode="decimal" placeholder="—" value="${esc(state.tires[k]||'')}"><span>mm</span></div></div>`).join('')}</div><div class="cc-media-divider"><h2>Felgi</h2></div><div class="cc-rim-grid">${field('rimType','Rodzaj felg','select',{options:['Aluminiowe','Stalowe']})}${field('rimSize','Rozmiar felg','select',{options:Array.from({length:15},(_,i)=>String(i+12)+'″')})}${field('rimCondition','Stan felg','select',{options:['Bardzo dobry','Dobry','Widoczne ślady użytkowania','Wymagają naprawy']})}</div>`}
function wearForm(){return `<p class="cc-hint">Wybierz typ oznaczenia, kliknij na samochodzie, a następnie dodaj opis i zdjęcie szczegółu.</p><div class="cc-wear-kinds">${Object.entries(wearKinds).map(([k,[label,mark]])=>`<button class="cc-kind ${wearKind===k?'selected':''}" data-action="wear-kind" data-value="${k}" aria-pressed="${wearKind===k}"><span class="cc-wear-symbol ${k}">${mark}</span>${label}</button>`).join('')}</div><div class="cc-wear-grid"><div class="cc-map-card"><div id="cc-car-map" class="cc-car-map" aria-label="Mapa nadwozia samochodu"><img src="${carMapSrc}" alt="Schemat nadwozia z góry" draggable="false">${state.wear.map((m,i)=>`<button class="cc-marker ${m.kind}" style="left:${m.x}%;top:${m.y}%" data-action="wear-focus" data-id="${esc(m.id)}" aria-label="Oznaczenie ${i+1}">${i+1}</button>`).join('')}</div><small>Przód pojazdu u góry · kliknij, aby oznaczyć punkt.</small><button class="btn outline small" data-action="wear-add">${icon('plus')} Dodaj punkt na środku</button></div><div class="cc-wear-list"><h3>Dodane oznaczenia <span>(${state.wear.length})</span></h3>${state.wear.length?state.wear.map((m,i)=>`<article class="cc-wear-item"><div class="cc-wear-item-head"><span class="cc-index ${m.kind}">${i+1}</span><strong>${wearKinds[m.kind][0]}</strong><button class="icon-btn" data-action="wear-delete" data-id="${esc(m.id)}" aria-label="Usuń oznaczenie ${i+1}">${icon('trash')}</button></div><textarea class="control" id="wear-note-${esc(m.id)}" data-wear-text="${esc(m.id)}" placeholder="np. drobna rysa na prawych drzwiach" aria-label="Opis oznaczenia ${i+1}">${esc(m.note)}</textarea>${m.photo?`<img class="cc-wear-photo" src="${esc(m.photo.url)}" alt="Zdjęcie oznaczenia ${i+1}"><button class="text-btn" data-action="wear-photo-delete" data-id="${esc(m.id)}">Usuń zdjęcie</button>`:''}<label class="cc-wear-upload">${icon('images')}${m.uploading?'Wysyłanie…':m.photo?'Zmień zdjęcie':'Dodaj zdjęcie'}<input type="file" accept="image/jpeg,image/png,image/webp,image/avif" data-wear-photo="${esc(m.id)}" hidden${m.uploading?' disabled':''}></label></article>`).join(''):'<div class="cc-wear-empty">'+icon('pin')+'<strong>Brak oznaczeń</strong><small>Wybierz miejsce na pojeździe.</small></div>'}</div></div>`}
function addWearPoint(x,y){if(state.wear.length>=100){toast('Maksymalnie 100 oznaczeń.');return}const id=uid();state.wear.push({id,damageId:null,area:'',kind:wearKind,x:Math.max(0,Math.min(100,x)),y:Math.max(0,Math.min(100,y)),note:'',photo:null,initialPhoto:null});changed();render();document.getElementById('wear-note-'+id)?.focus({preventScroll:true})}
async function addWearPhoto(id,f){
  if(!['image/jpeg','image/png','image/webp','image/avif'].includes(f.type)||f.size>20*1024*1024){toast('Wybierz zdjęcie JPG, PNG, WebP lub AVIF do 20 MB.');return}
  const m=state.wear.find(m=>m.id===id);if(!m)return;
  uploads++;m.uploading=true;render();
  try{const r=await uploadImage(f,'damage_marker');if(!r.ok){toast('Nie udało się wysłać zdjęcia: '+r.msg);return}m.photo={url:URL.createObjectURL(f),path:r.path};changed();toast('Dodano zdjęcie oznaczenia.')}
  finally{uploads--;m.uploading=false;if(current==='wear')render()}
}
function slugify(v){return norm(v).replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,'')}
const seoYear=d=>/^\d{4}$/.test(d.year)?d.year:(String(d.firstReg).match(/(19|20)\d{2}/)?.[0]||'');
const thousands=v=>String(Math.round(number(v))).replace(/\B(?=(\d{3})+(?!\d))/g,' ');
function seoFit(variants,max){for(const v of variants)if(v.length<=max)return v;const cut=variants.at(-1).slice(0,max),space=cut.lastIndexOf(' ');return (space>0?cut.slice(0,space):cut).replace(/[ ,.:]+$/,'')}
function seoSentences(sentences,max){let out='';sentences.filter(Boolean).forEach((variants,i)=>{for(const s of [].concat(variants)){const next=out?out+' '+s:s;if(i===0||next.length<=max){out=next;break}}});return seoFit([out],max)}
// Te same reguły co Car::getSeoTitleAttribute / getSeoDescriptionAttribute: puste pola SEO strona uzupełnia tak samo.
function seoDefaults(d=state){
  const name=displayTitle(d),year=seoYear(d),suffix=' | CertiCars';
  if(!name)return {title:'',description:'',slug:''};
  const titles=[year&&d.power?`${name} ${year}, ${d.power} KM${suffix}`:'',year?`${name} ${year}${suffix}`:'',name+suffix].filter(Boolean);
  const title=titles.find(t=>t.length<=60)||seoFit([name],60-suffix.length)+suffix;
  const details=[year?'rok '+year:'',d.mileage?thousands(d.mileage)+' km':'',d.fuel.toLowerCase(),d.power?d.power+' KM':'',d.gearbox.toLowerCase()].filter(Boolean);
  const description=seoSentences([name+(details.length?': '+details.join(', '):'')+'.',number(d.price)>0?'Cena '+thousands(d.price)+' zł.':'',d.listingType==='certicheck'?'Raport CertiCheck w ogłoszeniu.':'',['Komis CertiCars w Lipniku koło Stargardu, jazda próbna.','Komis CertiCars, Lipnik koło Stargardu.']],156);
  return {title,description,slug:slugify([automaticTitle(d),d.year].filter(Boolean).join(' '))};
}
function seoForm(){const a=seoDefaults();return `<div class="cc-seo-intro">${icon('search')}<div><strong>Automatyczne SEO</strong><p>Dane domyślnie pochodzą z formularza. Wpisz własny tekst tylko wtedy, gdy chcesz zastąpić propozycję.</p></div></div><div class="cc-seo-fields">${field('seoTitle','Meta title','text',{placeholder:a.title||'Uzupełnij dane auta'})}<small id="cc-seo-title-count" class="cc-hint"></small>${field('seoDescription','Meta description','textarea',{rows:3,placeholder:a.description||'Uzupełnij dane auta'})}<small id="cc-seo-desc-count" class="cc-hint"></small>${field('seoSlug','Slug adresu URL','text',{placeholder:a.slug||'marka-model-rok'})}<small class="cc-hint">Gdy adres ma już inne auto, strona dopisze do niego numer. Puste pole = automatyczna propozycja.</small></div><div class="cc-seo-preview"><small>Przykładowy wynik wyszukiwania</small><div id="cc-seo-url"></div><strong id="cc-seo-title"></strong><p id="cc-seo-description"></p></div><button class="btn outline small" data-action="seo-reset">${icon('refresh')} Przywróć automatyczne SEO</button><p class="cc-hint">Podgląd poglądowy. Google może wyświetlić inny tytuł lub opis.</p>`}
function updateSeoPreview(){const a=seoDefaults(),t=state.seoTitle.trim()||a.title,d=state.seoDescription.trim()||a.description,slug=slugify(state.seoSlug)||a.slug;setText('#cc-seo-url','certicars.pl › samochody › '+(slug||'…'));setText('#cc-seo-title',t||'Tytuł ogłoszenia');setText('#cc-seo-description',d||'Opis ogłoszenia');setText('#cc-seo-title-count',t.length+' znaków · orientacyjnie 50–60');setText('#cc-seo-desc-count',d.length+' znaków · orientacyjnie 140–160')}
function updateCompletion(){
 const count=(arr)=>arr.filter(Boolean).length, ratio=(arr)=>count(arr)/arr.length, has=v=>String(v??'').trim()!=='', errs=validate();
 const basic=[...vehicleFields.filter(f=>f[3]?.required).map(f=>f[0]),'price','doc'];
 const required=basic.map(k=>has(state[k])&&!errs.some(e=>e.key===k));
 const paint=paintParts.map(([k])=>has(state.paint[k])&&!errs.some(e=>e.key==='paint-'+k));
 const tires=[...tireParts.map(([k])=>has(state.tires[k])&&!errs.some(e=>e.key==='tire-'+k)),has(state.tireSeason),has(state.rimType),has(state.rimSize),has(state.rimCondition)];
 const results={basic:ratio(required),gallery:ratio([state.photos.length,state.outFiles.length,state.inFiles.length]),history:ratio([...historyFields,...docFields].map(([k])=>has(state[k]))),description:Number(has(state.description)),equipment:ratio([state.equipment.length,state.highlights.some(Boolean)]),paint:ratio(paint),tires:ratio(tires),wear:state.wear.length?(state.wear.every(m=>has(m.note)&&m.photo)?1:0.5):0,seo:ratio(Object.values(state.seoEffective).map(has))};
 const values=tabs.map(([id])=>results[id]||0);const percent=Math.round(values.reduce((a,b)=>a+b,0)/values.length*100);
 for(const el of $$('[data-section-status]')){const score=results[el.dataset.sectionStatus]||0;const status=score===1?'done':score>0?'partial':'empty';el.className='cc-tab-status '+status;const title=status==='done'?'Uzupełniono':status==='partial'?'Częściowo uzupełniono':'Brak danych';el.title=title;el.setAttribute('aria-label',title);el.innerHTML=icon(status==='done'?'check-circle':status==='partial'?'clock':'circle')}
 setText('#cc-progress-value',percent+'%');const bar=$('#cc-progress-bar');if(bar){bar.style.width=percent+'%';bar.parentElement.setAttribute('aria-valuenow',percent)}
}
const ccSuggestionAliases={
 'Tempomat adaptacyjny (ACC)':['acc','tempomat adaptacyjny','aktywny tempomat','adaptive cruise control'],
 'Cyfrowe zegary (Virtual Cockpit)':['virtual cockpit','cyfrowe zegary','digital cockpit','wirtualny kokpit'],
 'Wyświetlacz Head-up (HUD)':['head up','head-up','hud','wyswietlacz head up','wyswietlacz head-up'],
 'Nawigacja GPS':['nawigacja','nawigacja satelitarna','system nawigacji satelitarnej','system nawigacji gps'],
 'Kamera cofania':['kamera wsteczna','kamera parkowania tyl','kamera parkowania tylna','tylna kamera'],
 'Kamera 360°':['kamery 360','kamera 360','system kamer 360','kamery 360 stopni','kamera 360 stopni'],
 'Klimatyzacja automatyczna':['climatronic','klimatyzacja automatyczna'],
 'Klimatyzacja dwustrefowa':['klimatyzacja automatyczna dwustrefowa','klimatyzacja automatyczna 2-strefowa','klimatyzacja 2 strefowa'],
 'Klimatyzacja trzystrefowa':['klimatyzacja automatyczna trojstrefowa','klimatyzacja automatyczna trzystrefowa','klimatyzacja 3 strefowa'],
 'Podgrzewane fotele przednie':['podgrzewane fotele','grzane fotele','podgrzewany fotel kierowcy i pasazera','podgrzewane fotele kierowcy i pasazera'],
 'Wentylowane fotele':['wentylowane fotele przednie','wentylacja foteli','wentylacja foteli przednich'],
 'Fotele z masażem':['masaz foteli','fotele przednie z masazem','fotel kierowcy z masazem'],
 'Fotele z pamięcią ustawień':['pamiec ustawien foteli','fotel kierowcy z pamiecia ustawien','pamiec fotela kierowcy'],
 'Tapicerka skórzana':['skorzane fotele','fotele skorzane','skorzana tapicerka'],
 'Ogrzewanie postojowe (Webasto)':['webasto','ogrzewanie postojowe'],
 'Dostęp bezkluczykowy':['keyless entry','bezkluczykowy dostep','system bezkluczykowego dostepu'],
 'Automatyczne parkowanie (Park Assist)':['park assist','asystent parkowania automatycznego','automatyczne parkowanie'],
 'Asystent pasa ruchu':['asystent utrzymania pasa ruchu','lane assist','kontrola pasa ruchu'],
 'Asystent martwego pola':['czujnik martwego pola','monitorowanie martwego pola','system monitorowania martwego pola','blind spot assist'],
 'Dach panoramiczny':['panoramiczny dach','szklany dach panoramiczny'],
 'Napęd 4x4':['4x4','awd','4motion','quattro','xdrive','naped na cztery kola'],
 'Apple CarPlay / Android Auto':['apple carplay i android auto','apple carplay android auto','carplay android auto'],
 'Nagłośnienie premium':['bose','harman kardon','bang olufsen','bang and olufsen','burmester','system naglosnienia bose','system naglosnienia harman kardon','system naglosnienia bang olufsen'],
 'Reflektory LED':['lampy led','swiatla przednie led','reflektory przednie led'],
 'Reflektory Matrix LED':['matrix led','lampy matrix led'],
 'Reflektory ksenonowe':['ksenony','xenon','bi xenon','bixenon','reflektory bi-ksenonowe'],
 'Felgi aluminiowe':['alufelgi'], 'Hak holowniczy':['hak'], 'Elektryczna klapa bagażnika':['elektrycznie otwierana klapa bagaznika','elektrycznie sterowana klapa bagaznika'],
 'Czujniki parkowania przód i tył':['czujniki parkowania przednie i tylne','czujniki parkowania przod tyl','czujniki parkowania z przodu i z tylu'],
 'Podgrzewana kierownica':['grzana kierownica','ogrzewana kierownica'], 'Podgrzewana szyba przednia':['grzana przednia szyba','podgrzewana przednia szyba'], 'USB / AUX':['port usb i wejscie aux','usb aux']
};
const ccPriority=['Kamera 360°','Tempomat adaptacyjny (ACC)','Dach panoramiczny','Fotele z masażem','Wentylowane fotele','Wyświetlacz Head-up (HUD)','Reflektory Matrix LED','Zawieszenie pneumatyczne','Napęd 4x4','Cyfrowe zegary (Virtual Cockpit)','Ogrzewanie postojowe (Webasto)','Nagłośnienie premium','Tapicerka skórzana','Fotele z pamięcią ustawień','Automatyczna skrzynia biegów','Apple CarPlay / Android Auto','Kamera cofania','Automatyczne parkowanie (Park Assist)','Asystent martwego pola','Reflektory Full LED','Reflektory LED','Podgrzewane fotele przednie','Podgrzewana kierownica','Nawigacja GPS','Hak holowniczy','Elektryczna klapa bagażnika','Klimatyzacja trzystrefowa','Klimatyzacja dwustrefowa','Klimatyzacja automatyczna'];
const ccFeatureNorm=v=>norm(v).replace(/[^a-z0-9]+/g,' ').trim();
function suggestHighlights(){
 const match=new Map();for(const [name] of highlightCatalog){for(const alias of [name,...(ccSuggestionAliases[name]||[])])match.set(ccFeatureNorm(alias),name)}
 const found=new Map();for(const text of state.equipment){const n=match.get(ccFeatureNorm(text));if(n&&!found.has(n))found.set(n,text)}
 const current=state.highlights.filter(Boolean), available=6-current.length;
 if(!available){toast('Wszystkie sloty są zajęte. Usuń wybraną pozycję, aby uzyskać nowe propozycje.');return}
 const priority=n=>{const i=ccPriority.indexOf(n);return i<0?999:i};
 const options=[...found].filter(([n])=>!current.includes(n)).sort((a,b)=>priority(a[0])-priority(b[0])).slice(0,available);
 if(!options.length){toast('Nie znaleziono nowych dopasowań. Wklej wyposażenie lub wybierz pozycje z katalogu.');return}
 showDialog('Proponowane wyróżnienia',`<p class="announcement">Sprawdź dopasowania z wklejonej listy. Zaznaczone propozycje uzupełnią wolne sloty; dotychczasowe wybory pozostaną bez zmian.</p><div class="cc-suggestion-list">${options.map(([n,source])=>`<label><input type="checkbox" data-cc-suggestion value="${esc(n)}" checked>${icon(featureIcon(n))}<span><strong>${esc(n)}</strong><small>${esc(source)}</small></span></label>`).join('')}</div>`,`<button class="btn outline" data-action="close-dialog">Anuluj</button><button class="btn primary" data-action="apply-highlights">Zatwierdź wybrane</button>`);
}
function applyHighlights(){const list=$$('[data-cc-suggestion]:checked').map(e=>e.value).filter(n=>highlightMap.has(n));const slots=Array.from({length:6},(_,i)=>state.highlights[i]||'');for(const n of list){if(slots.includes(n))continue;const i=slots.indexOf('');if(i<0)break;slots[i]=n}state.highlights=slots;closeDialog();changed();equipmentResults();toast('Uzupełniono wyróżnienia.');}
init();
