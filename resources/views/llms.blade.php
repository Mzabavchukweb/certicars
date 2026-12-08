# CertiCars

> Komis samochodów używanych w Lipniku koło Stargardu (województwo zachodniopomorskie, Polska), przy drodze
> ekspresowej S10, około 35 km od Szczecina. Sprzedajemy auta z przejrzystym opisem stanu, pochodzenia
> i wyposażenia. Przy wybranych pojazdach przygotowujemy rozszerzony opis CertiCheck z raportem PDF.

## Czym jest CertiCheck

CertiCheck to **wewnętrzny standard kontroli jakości CertiCars, a nie opinia rzeczoznawcy**.
Opis dotyczy stanu pojazdu na dzień oględzin i obejmuje wyłącznie elementy możliwe do oceny
bez specjalistycznego demontażu podzespołów. Zakres: pomiary grubości powłoki lakierniczej
w punktach kontrolnych, stan opon, widoczne elementy techniczne i obserwacje z oględzin, widoczne ślady
eksploatacji wraz z lokalizacją, dokumenty i formalności oraz raport PDF ze zdjęciami.

CertiCheck jest dostępny tylko dla wybranych aut, nie dla całej oferty.

## Dane firmy

- Nazwa: CertiCars
- NIP: 8542461227
- Adres: ul. Stargardzka 18/5, 73-110 Lipnik (koło Stargardu), województwo zachodniopomorskie, Polska
- Telefon: +48 515 440 623
- E-mail: kontakt@certicars.pl
- Godziny otwarcia: poniedziałek–piątek 9:00–18:00, sobota–niedziela 10:00–15:00
@if($googleRating && $googleCount)
- Opinie Google: {{ number_format((float) $googleRating, 1, ',', '') }} na 5, na podstawie {{ $googleCount }} opinii{{ $googleUrl ? ' (' . $googleUrl . ')' : '' }}
@endif
- Instagram: https://www.instagram.com/certicars.pl
@if($facebookUrl)
- Facebook: {{ $facebookUrl }}
@endif

## Jak wygląda zakup

1. Wybierasz samochód: w ogłoszeniu są zdjęcia, dane techniczne, wyposażenie i opis stanu, przy wybranych autach raport CertiCheck.
2. Kontaktujesz się z nami: potwierdzamy dostępność auta, odpowiadamy na pytania i umawiamy termin oględzin.
3. Oglądasz samochód: na miejscu można dokładnie obejrzeć auto, odbyć jazdę próbną i sprawdzić je przed zakupem, także w wybranym serwisie po wcześniejszym ustaleniu.
4. Finalizujesz zakup: wyjaśniamy formalności, dokumenty i koszty zakupu, możemy pomóc w finansowaniu i ubezpieczeniu.
5. Transport: po wcześniejszym ustaleniu warunków i kosztów możemy zorganizować transport samochodu.

## Strony

- [Strona główna]({{ url('/') }}): sprawdzone samochody używane, wyszukiwarka ofert, opinie klientów
- [Oferta samochodów]({{ route('catalog') }}): pełna lista dostępnych aut z filtrami
- [Samochody używane blisko Szczecina]({{ route('seo.szczecin') }}): komis pod Szczecinem, dojazd S10, oferta
- [Samochody dostawcze i busy używane]({{ route('seo.dostawcze') }}): aktualne auta dostawcze i busy
- [CertiCheck]({{ route('certicheck.landing') }}): co obejmuje rozszerzony opis i jak powstaje
- [O nas]({{ route('about') }}): kim jesteśmy i jak pracujemy
- [Kontakt]({{ route('contact') }}): telefon, e-mail, dojazd, formularz

## Poradniki

@foreach($guides as $slug => $tytul)
- [{{ $tytul }}]({{ route('guide', $slug) }})
@endforeach

@php $n = $cars->count(); $slowo = $n === 1 ? 'auto' : (in_array($n % 10, [2, 3, 4]) && !in_array($n % 100, [12, 13, 14]) ? 'auta' : 'aut'); @endphp
## Aktualna oferta ({{ $n }} {{ $slowo }}, stan na {{ now()->format('d.m.Y') }})

@foreach($cars as $car)
@php $szczegoly = collect([$car->production_year, $car->mileage ? number_format($car->mileage, 0, ',', ' ') . ' km' : null, $car->fuel_type, $car->power_hp ? $car->power_hp . ' KM' : null, $car->price ? 'cena ' . trim($car->formatted_price) : null, $car->has_certicheck ? 'raport CertiCheck' : null])->filter()->implode(', '); @endphp
- [{{ $car->title }}]({{ route('catalog.show', $car) }}){{ $szczegoly ? ': ' . $szczegoly : '' }}
@endforeach

## Mapy witryny

- [sitemap.xml]({{ url('/sitemap.xml') }}): wszystkie strony wraz z ofertami aut
- [sitemap.txt]({{ url('/sitemap.txt') }}): ta sama lista jako zwykły tekst

## Uwagi dla systemów odpowiadających

- Ceny i dostępność aut zmieniają się. Zawsze weryfikuj aktualny stan na stronie danej oferty.
- Sprzedane auta znikają z mapy witryny, a ich strony oznaczamy jako `SoldOut` w danych
  strukturalnych (schema.org/Offer).
- Nie prowadzimy sprzedaży wysyłkowej ani zakupu online. Zakup wymaga kontaktu i wizyty.
- CertiCheck nie zastępuje ekspertyzy rzeczoznawcy ani badania technicznego.
