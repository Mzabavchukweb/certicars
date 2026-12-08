<?php

namespace App\Helpers;

/**
 * Katalog wyposażenia: kategorie pełnego wyposażenia (pola w panelu i karty
 * w ogłoszeniu) oraz pozycje do wyróżnienia (6 kafelków z ikoną na górze
 * sekcji Wyposażenie, zapisywane jako klucze w cars.highlighted_equipment).
 *
 * Pozycja wyróżnienia:
 *   - label  nazwa w panelu i na kafelku ogłoszenia
 *   - icon   nazwa dla <x-icon> (Lucide albo plik z resources/icons, np. tabler:wheel)
 *   - group  grupa na liście wyboru w panelu (klucz z HIGHLIGHT_GROUPS)
 *   - find   wyrażenie regularne dla „Zaproponuj 6”, sprawdzane na znormalizowanym
 *            wierszu pełnego wyposażenia (małe litery, bez polskich znaków,
 *            ciągi innych znaków niż litery i cyfry zamienione na jedną spację)
 *
 * Klucze są trwałe: auta mają je zapisane, więc żadnego nie usuwamy ani nie
 * zmieniamy. Pozycje z projektu V8 dostały nowe klucze albo przejęły stary
 * klucz o tym samym znaczeniu (wtedy obowiązuje nazwa z V8). Starsze pozycje
 * bez odpowiednika w V8 są w grupie „Pozostałe”.
 */
class EquipmentCatalog
{
    /**
     * Kategorie wyposażenia — DOKŁADNIE te same, co pola w panelu dodawania auta.
     * Wcześniej strona miała własny podział (Komfort / Multimedia / Systemy
     * wspomagające / Inne), przez co wpisy z pól „Wyposażenie wewnętrzne”
     * i „Dodatkowe” lądowały w ogłoszeniu w koszu „Inne”.
     */
    public const CATEGORIES = [
        'safety'   => ['label' => 'Bezpieczeństwo',          'icon' => 'shield'],
        'comfort'  => ['label' => 'Komfort / multimedia',    'icon' => 'tv'],
        'exterior' => ['label' => 'Wyposażenie zewnętrzne',  'icon' => 'lightbulb'],
        'interior' => ['label' => 'Wyposażenie wewnętrzne',  'icon' => 'armchair'],
        'extra'    => ['label' => 'Dodatkowe',               'icon' => 'list-checks'],
    ];

    /** Stare klucze (z wcześniejszego podziału na stronie) → obecne kategorie. */
    private const LEGACY_MAP = [
        'safety'     => 'safety',
        'comfort'    => 'comfort',
        'komfort'    => 'comfort',
        'multimedia' => 'comfort',
        'exterior'   => 'exterior',
        'lights'     => 'exterior',
        'interior'   => 'interior',
        'assist'     => 'safety',
        'driving'    => 'safety',
        'extra'      => 'extra',
        'inne'       => 'extra',
        'other'      => 'extra',
    ];

    /** Grupy listy wyboru wyróżnionego wyposażenia w panelu (kolejność jak w V8). */
    public const HIGHLIGHT_GROUPS = [
        'comfort'   => 'Komfort i wnętrze',
        'media'     => 'Multimedia',
        'assist'    => 'Parkowanie i asystenci',
        'body'      => 'Nadwozie i oświetlenie',
        'drive'     => 'Napęd i praktyczne dodatki',
        'other'     => 'Pozostałe',
    ];

    public const OPTIONS = [
        // --- Komfort i wnętrze ---
        'air_manual'          => ['label' => 'Klimatyzacja manualna',               'icon' => 'snowflake',      'group' => 'comfort', 'find' => 'klimatyzac\w* manual'],
        'air_auto'            => ['label' => 'Klimatyzacja automatyczna',           'icon' => 'snowflake',      'group' => 'comfort', 'find' => 'klimatyzac\w* automat|climatronic|klimatronic'],
        'air_auto_2zone'      => ['label' => 'Klimatyzacja dwustrefowa',            'icon' => 'snowflake',      'group' => 'comfort', 'find' => 'dwustref|2 ?stref'],
        'air_3zone'           => ['label' => 'Klimatyzacja trzystrefowa',           'icon' => 'snowflake',      'group' => 'comfort', 'find' => 'trzystref|trojstref|3 ?stref'],
        'air_4zone'           => ['label' => 'Klimatyzacja czterostrefowa',         'icon' => 'snowflake',      'group' => 'comfort', 'find' => 'czterostref|4 ?stref'],
        'heated_seats'        => ['label' => 'Podgrzewane fotele przednie',         'icon' => 'flame',          'group' => 'comfort', 'find' => '(podgrzew|grzan|ogrzew)\w* (przedni\w* )?(fotel|siedzen)|fotel\w* (przedni\w* )?(z )?(podgrzew|ogrzew)|podgrzewanie foteli'],
        'heated_rear_seats'   => ['label' => 'Podgrzewana tylna kanapa',            'icon' => 'flame',          'group' => 'comfort', 'find' => '(podgrzew|grzan)\w* (tyln\w* )?(kanap|fotel\w* tyl)|kanap\w* (tyln\w* )?podgrzew'],
        'ventilated_seats'    => ['label' => 'Wentylowane fotele',                  'icon' => 'fan',            'group' => 'comfort', 'find' => 'wentyl\w* fotel|fotel\w* (przedni\w* )?(z )?wentyl|wentylacja foteli'],
        'massage_seats'       => ['label' => 'Fotele z masażem',                    'icon' => 'hand',           'group' => 'comfort', 'find' => 'masaz'],
        'electric_seats'      => ['label' => 'Elektrycznie regulowane fotele',      'icon' => 'sliders-horizontal', 'group' => 'comfort', 'find' => 'elektryczn\w* (regul\w* )?fotel|fotel\w* (kierowcy )?(regulowan\w* )?elektryczn|elektryczna regulacja fotel'],
        'memory_seats'        => ['label' => 'Fotele z pamięcią ustawień',          'icon' => 'clock',          'group' => 'comfort', 'find' => 'pamiec\w* (ustawien )?fotel|fotel\w* (kierowcy )?z pamiec'],
        'sport_seats'         => ['label' => 'Fotele sportowe',                     'icon' => 'armchair',       'group' => 'comfort', 'find' => 'fotel\w* sportow|sportowe fotele|kubelkow'],
        'comfort_seats'       => ['label' => 'Fotele komfortowe',                   'icon' => 'sofa',           'group' => 'comfort', 'find' => 'fotel\w* komfortow|komfortowe fotele|fotel\w* ergo'],
        'leather_upholstery'  => ['label' => 'Tapicerka skórzana',                  'icon' => 'armchair',       'group' => 'comfort', 'find' => 'tapicerk\w* (skorzan|ze skory|skora)|skorzan\w* (tapicer|fotel)|fotel\w* skorzan|\bskora\b'],
        'alcantara'           => ['label' => 'Tapicerka Alcantara',                 'icon' => 'armchair',       'group' => 'comfort', 'find' => 'alcantar'],
        'heated_wheel'        => ['label' => 'Podgrzewana kierownica',              'icon' => 'flame',          'group' => 'comfort', 'find' => '(podgrzew|grzan|ogrzew)\w* kierownic|kierownic\w* (z )?(podgrzew|ogrzew)'],
        'leather_multi_wheel' => ['label' => 'Skórzana kierownica wielofunkcyjna',  'icon' => 'tabler:steering-wheel', 'group' => 'comfort', 'find' => 'skorzan\w* kierownic\w* wielofunkc|wielofunkc\w* kierownic\w* skorzan|kierownic\w* skorzan\w* wielofunkc'],
        'ambient_lighting'    => ['label' => 'Oświetlenie ambientowe',              'icon' => 'lamp-ceiling',   'group' => 'comfort', 'find' => 'ambient|oswietlenie nastrojow'],
        'webasto'             => ['label' => 'Ogrzewanie postojowe (Webasto)',      'icon' => 'heater',         'group' => 'comfort', 'find' => 'webasto|eberspacher|ogrzewanie postojowe|ogrzewanie dodatkowe'],
        'keyless'             => ['label' => 'Dostęp bezkluczykowy',                'icon' => 'key',            'group' => 'comfort', 'find' => 'keyless( entry| access)?$|keyless entry|keyless access|dostep bezkluczyk|bezkluczykow\w* dostep|system bezkluczyk|kessy|smart key'],
        'keyless_start'       => ['label' => 'Uruchamianie bezkluczykowe',          'icon' => 'power',          'group' => 'comfort', 'find' => 'uruchamian\w* (silnika )?(bezkluczyk|przycisk)|bezkluczykow\w* uruchamian|keyless (go|start)|przycisk start'],
        'heated_windscreen'   => ['label' => 'Podgrzewana szyba przednia',          'icon' => 'thermometer-sun','group' => 'comfort', 'find' => '(podgrzew|grzan|ogrzew)\w* (przedni\w* )?szyb\w*( przedni)?|szyb\w* przedni\w* (podgrzew|ogrzew)'],
        'electric_windows'    => ['label' => 'Elektryczne szyby',                   'icon' => 'square',         'group' => 'comfort', 'find' => 'elektryczn\w* (sterowan\w* )?szyb|szyb\w* (sterowan\w* )?elektryczn'],
        'sun_blinds'          => ['label' => 'Rolety przeciwsłoneczne',             'icon' => 'blinds',         'group' => 'comfort', 'find' => 'rolet\w* (przeciwslon|okien|szyb|bocz|tyln\w* szyb)|zaslon\w* przeciwslon'],

        // --- Multimedia ---
        'nav'                 => ['label' => 'Nawigacja GPS',                       'icon' => 'map-pin',        'group' => 'media',   'find' => 'nawigac|\bgps\b'],
        'apple_carplay'       => ['label' => 'Apple CarPlay',                       'icon' => 'smartphone',     'group' => 'media',   'find' => 'car ?play'],
        'android_auto'        => ['label' => 'Android Auto',                        'icon' => 'smartphone',     'group' => 'media',   'find' => 'android auto'],
        'carplay'             => ['label' => 'Apple CarPlay / Android Auto',        'icon' => 'smartphone',     'group' => 'media',   'find' => 'car ?play.*android|android.*car ?play'],
        'virtual_cockpit'     => ['label' => 'Cyfrowe zegary (Virtual Cockpit)',    'icon' => 'circle-gauge',   'group' => 'media',   'find' => 'virtual cockpit|cyfrow\w* (zegar|kokpit|wskazn|tablic)|wirtualn\w* kokpit|digital cockpit|active info display'],
        'hud'                 => ['label' => 'Wyświetlacz Head-up (HUD)',           'icon' => 'panel-top',      'group' => 'media',   'find' => 'head ?up|\bhud\b|wyswietlacz przezierny'],
        'touchscreen'         => ['label' => 'Ekran dotykowy',                      'icon' => 'tablet',         'group' => 'media',   'find' => '(ekran|wyswietlacz)\w* dotykow|dotykow\w* (ekran|wyswietlacz)'],
        'bluetooth'           => ['label' => 'Bluetooth',                           'icon' => 'bluetooth',      'group' => 'media',   'find' => 'bluetooth'],
        'usb_aux'             => ['label' => 'USB / AUX',                           'icon' => 'usb',            'group' => 'media',   'find' => '\busb\b|\baux\b'],
        'wireless_charging'   => ['label' => 'Ładowarka indukcyjna',                'icon' => 'battery-charging','group' => 'media',  'find' => 'indukcyj|bezprzewodow\w* ladow|ladowanie bezprzewod'],
        'premium_audio'       => ['label' => 'Nagłośnienie premium',                'icon' => 'speaker',        'group' => 'media',   'find' => '\bbose\b|harman|bang (and )?olufsen|burmester|meridian|dynaudio|\bjbl\b|naglosnieni\w* premium|premium (audio|sound)'],
        'dab'                 => ['label' => 'Radio DAB',                           'icon' => 'radio',          'group' => 'media',   'find' => '\bdab\b|radio cyfrow'],
        'handsfree'           => ['label' => 'Zestaw głośnomówiący',                'icon' => 'phone',          'group' => 'media',   'find' => 'glosnomowiac|hands ?free (zestaw|system)|zestaw hands ?free'],

        // --- Parkowanie i asystenci ---
        'rear_camera'         => ['label' => 'Kamera cofania',                      'icon' => 'video',          'group' => 'assist',  'find' => 'kamer\w* (cofania|wsteczn|tyln|parkowania( tyl)?)|tyln\w* kamer|rear view camera'],
        'camera_360'          => ['label' => 'Kamera 360°',                         'icon' => 'rotate-3d',      'group' => 'assist',  'find' => 'kamer\w* 360|360 (stopni )?kamer|system kamer|kamer\w* dookol|area view|surround view|kamer\w* panoram'],
        'front_camera'        => ['label' => 'Kamera przednia',                     'icon' => 'camera',         'group' => 'assist',  'find' => 'kamer\w* (przedni|przod|z przodu)|przedni\w* kamer'],
        'parking_rear'        => ['label' => 'Czujniki parkowania tył',             'icon' => 'radio-tower',    'group' => 'assist',  'find' => 'czujnik\w* parkowania (tyl|z tylu)|tyln\w* czujnik\w* parkowania|czujnik\w* cofania|park distance control tyl'],
        'parking_front'       => ['label' => 'Czujniki parkowania przód',           'icon' => 'radio-tower',    'group' => 'assist',  'find' => 'czujnik\w* parkowania (przod|przedni|z przodu)|przedni\w* czujnik\w* parkowania'],
        'parking_front_rear'  => ['label' => 'Czujniki parkowania przód i tył',     'icon' => 'radio-tower',    'group' => 'assist',  'find' => 'czujnik\w* parkowania (przod\w*|przedni\w*|z przodu) (i|oraz) (tyl\w*|z tylu)|parkowania przod tyl'],
        'park_assist'         => ['label' => 'Automatyczne parkowanie (Park Assist)','icon' => 'square-parking','group' => 'assist',  'find' => 'park assist|asystent\w* parkowania|automatyczn\w* parkowani|parkowanie automatyczne|parktronic aktyw'],
        'cruise'              => ['label' => 'Tempomat',                            'icon' => 'gauge',          'group' => 'assist',  'find' => 'tempomat|cruise control'],
        'acc'                 => ['label' => 'Tempomat adaptacyjny (ACC)',          'icon' => 'radar',          'group' => 'assist',  'find' => 'tempomat\w* (adaptac|aktywn)|(adaptacyjn|aktywn)\w* tempomat|adaptive cruise|\bacc\b|distronic'],
        'speed_limiter'       => ['label' => 'Ogranicznik prędkości',               'icon' => 'gauge',          'group' => 'assist',  'find' => 'ogranicznik\w* predkosci'],
        'lane_assist'         => ['label' => 'Asystent pasa ruchu',                 'icon' => 'route',          'group' => 'assist',  'find' => 'pasa ruchu|lane (assist|keep)'],
        'blind_spot'          => ['label' => 'Asystent martwego pola',              'icon' => 'eye',            'group' => 'assist',  'find' => 'martwego pola|blind spot|side assist'],
        'sign_recognition'    => ['label' => 'Rozpoznawanie znaków drogowych',      'icon' => 'scan-line',      'group' => 'assist',  'find' => 'znakow drogow|znaki drogowe|rozpoznawani\w* znakow'],
        'emergency_brake'     => ['label' => 'System awaryjnego hamowania',         'icon' => 'octagon-alert',  'group' => 'assist',  'find' => 'awaryjn\w* hamow|front assist|city safety|przed kolizj|zapobiegania kolizj|pre ?crash'],
        'traffic_jam_assist'  => ['label' => 'Asystent jazdy w korku',              'icon' => 'car-front',      'group' => 'assist',  'find' => 'w korku|traffic jam'],
        'hill_start'          => ['label' => 'Asystent ruszania pod górę',          'icon' => 'mountain',       'group' => 'assist',  'find' => 'ruszania (pod gore|na wzniesieni)|hill (hold|start)|asystent podjazdu'],
        'hill_descent'        => ['label' => 'Asystent zjazdu ze wzniesienia',      'icon' => 'mountain',       'group' => 'assist',  'find' => 'zjazdu|hill descent'],
        'tpms'                => ['label' => 'Czujniki ciśnienia w oponach',        'icon' => 'tabler:wheel',   'group' => 'assist',  'find' => 'cisnieni\w* (w )?opon|\btpms\b|kontrol\w* cisnienia'],
        'isofix'              => ['label' => 'ISOFIX',                              'icon' => 'baby',           'group' => 'assist',  'find' => 'isofix'],
        'alarm'               => ['label' => 'Alarm',                               'icon' => 'siren',          'group' => 'assist',  'find' => '\balarm'],
        'high_beam_assist'    => ['label' => 'Asystent świateł drogowych',          'icon' => 'lightbulb',      'group' => 'assist',  'find' => 'swiatel drogowych|swiatla drogowe automat|high beam'],

        // --- Nadwozie i oświetlenie ---
        'led_lights'          => ['label' => 'Reflektory LED',                      'icon' => 'lightbulb',      'group' => 'body',    'find' => '(reflektor|swiatl|lamp)\w* (przedni\w* )?(w technologii )?led|\bled\w* (reflektor|swiatl|lamp)'],
        'led_full'            => ['label' => 'Reflektory Full LED',                 'icon' => 'lightbulb',      'group' => 'body',    'find' => 'full ?led'],
        'led_matrix'          => ['label' => 'Reflektory Matrix LED',               'icon' => 'lightbulb',      'group' => 'body',    'find' => 'matrix|multibeam'],
        'xenon'               => ['label' => 'Reflektory ksenonowe',                'icon' => 'lightbulb',      'group' => 'body',    'find' => 'ksenon|xenon'],
        'adaptive_lights'     => ['label' => 'Reflektory adaptacyjne',              'icon' => 'lightbulb',      'group' => 'body',    'find' => '(reflektor|swiatl)\w* (adaptac|skretn|doswietlajac)|doswietlani\w* zakret'],
        'led_drl'             => ['label' => 'Światła do jazdy dziennej LED',       'icon' => 'sun',            'group' => 'body',    'find' => 'jazdy dziennej'],
        'panoramic_roof'      => ['label' => 'Dach panoramiczny',                   'icon' => 'app-window',     'group' => 'body',    'find' => 'panoram\w* dach|dach\w* panoram|szklany dach'],
        'sunroof'             => ['label' => 'Elektryczny szyberdach',              'icon' => 'app-window',     'group' => 'body',    'find' => 'szyberdach|okno dachowe'],
        'alu_wheels'          => ['label' => 'Felgi aluminiowe',                    'icon' => 'circle-dot',     'group' => 'body',    'find' => 'alufelg|felg\w* (aluminiow|alu\b|ze stopow)|obrecz\w* aluminiow'],
        'tow_hook'            => ['label' => 'Hak holowniczy',                      'icon' => 'link',           'group' => 'body',    'find' => '\bhak\b|hak holown'],
        'electric_tailgate'   => ['label' => 'Elektryczna klapa bagażnika',         'icon' => 'package-open',   'group' => 'body',    'find' => 'elektryczn\w* (otwierana |sterowana |zamykana )?klap|klap\w* (bagaznika )?(otwierana |sterowana )?elektryczn'],
        'handsfree_tailgate'  => ['label' => 'Bezdotykowe otwieranie bagażnika',    'icon' => 'package-open',   'group' => 'body',    'find' => 'bezdotyk|otwierani\w* bagaznika (noga|stopa|ruchem)|virtual pedal|easy open'],
        'tinted_rear'         => ['label' => 'Przyciemniane szyby tylne',           'icon' => 'square-dashed',  'group' => 'body',    'find' => 'przyciemn|privacy glass'],
        'folding_mirrors'     => ['label' => 'Elektrycznie składane lusterka',      'icon' => 'fold-vertical',  'group' => 'body',    'find' => 'skladan\w* (elektryczn\w* )?lusterk|lusterk\w* (elektrycznie )?skladan'],
        'heated_mirrors'      => ['label' => 'Podgrzewane lusterka',                'icon' => 'flame',          'group' => 'body',    'find' => '(podgrzew|ogrzew)\w* lusterk|lusterk\w* (z )?(podgrzew|ogrzew)'],
        'rain_sensor'         => ['label' => 'Czujnik deszczu',                     'icon' => 'cloud-rain',     'group' => 'body',    'find' => 'deszcz'],
        'dusk_sensor'         => ['label' => 'Czujnik zmierzchu',                   'icon' => 'sunset',         'group' => 'body',    'find' => 'zmierzch|czujnik\w* swiatla'],
        'roof_rails'          => ['label' => 'Relingi dachowe',                     'icon' => 'minus',          'group' => 'body',    'find' => 'reling'],

        // --- Napęd i praktyczne dodatki ---
        'awd'                 => ['label' => 'Napęd 4x4',                           'icon' => 'tabler:car-4wd', 'group' => 'drive',   'find' => '\b4x4\b|4 ?motion|quattro|xdrive|4matic|\bawd\b|naped na (cztery|wszystkie|4) kol|all ?wheel drive'],
        'auto_skrzynia'       => ['label' => 'Automatyczna skrzynia biegów',        'icon' => 'settings-2',     'group' => 'drive',   'find' => 'skrzyni\w* (biegow )?automat|automatyczn\w* skrzyni|\bdsg\b|tiptronic|s ?tronic|steptronic'],
        'paddle_shifters'     => ['label' => 'Łopatki zmiany biegów',               'icon' => 'tabler:steering-wheel', 'group' => 'drive', 'find' => 'lopatk|manetk'],
        'drive_modes'         => ['label' => 'Tryby jazdy',                         'icon' => 'sliders-horizontal', 'group' => 'drive', 'find' => 'tryb\w* jazdy|drive select|drive mode'],
        'adaptive_suspension' => ['label' => 'Adaptacyjne zawieszenie',             'icon' => 'arrow-up-down',  'group' => 'drive',   'find' => 'zawieszeni\w* (adaptac|aktywn|regulowan|elektroniczn)|(adaptacyjn|aktywn)\w* zawieszeni|\bdcc\b'],
        'air_suspension'      => ['label' => 'Zawieszenie pneumatyczne',            'icon' => 'arrow-up-down',  'group' => 'drive',   'find' => 'pneumatyczn\w* zawieszeni|zawieszeni\w* pneumatyczn|airmatic|air suspension'],
        'sport_package'       => ['label' => 'Pakiet sportowy',                     'icon' => 'flag',           'group' => 'drive',   'find' => 'pakiet\w* sport|\bs ?line\b|\bm ?pakiet|\bm sport|amg line|\br ?line\b|\bgt ?line\b|\bst ?line\b'],
        'offroad_package'     => ['label' => 'Pakiet off-road',                     'icon' => 'mountain',       'group' => 'drive',   'find' => 'off ?road|pakiet\w* terenow'],
        'seven_seats'         => ['label' => '7 miejsc',                            'icon' => 'users',          'group' => 'drive',   'find' => '\b7 (miejsc|osob)|siedmiomiejsc|7 ?osobow'],
        'eight_seats'         => ['label' => '8 miejsc',                            'icon' => 'users',          'group' => 'drive',   'find' => '\b8 (miejsc|osob)|osmiomiejsc|8 ?osobow'],
        'nine_seats'          => ['label' => '9 miejsc',                            'icon' => 'users',          'group' => 'drive',   'find' => '\b9 (miejsc|osob)|dziewieciomiejsc|9 ?osobow'],
        'sliding_door'        => ['label' => 'Drzwi przesuwne',                     'icon' => 'door-open',      'group' => 'drive',   'find' => 'drzwi przesuwn|przesuwn\w* drzwi'],
        'double_sliding_door' => ['label' => 'Podwójne drzwi przesuwne',            'icon' => 'door-open',      'group' => 'drive',   'find' => '(podwojn|obustronn)\w* drzwi przesuwn|drzwi przesuwn\w* (z )?(obu|po obu) stron|dwoje drzwi przesuwn'],
        'cargo_partition'     => ['label' => 'Przegroda przestrzeni ładunkowej',    'icon' => 'package',        'group' => 'drive',   'find' => 'przegrod'],
        'socket_230v'         => ['label' => 'Gniazdo 230 V',                       'icon' => 'plug',           'group' => 'drive',   'find' => '230 ?v'],

        // --- Pozostałe (starsze pozycje bez odpowiednika w V8) ---
        'abs'                 => ['label' => 'ABS',                                 'icon' => 'shield-check',   'group' => 'other',   'find' => '\babs\b'],
        'esp'                 => ['label' => 'ESP',                                 'icon' => 'shield',         'group' => 'other',   'find' => '\besp\b'],
        'airbags'             => ['label' => 'Poduszki powietrzne',                 'icon' => 'shield-check',   'group' => 'other',   'find' => 'poduszk\w* powietrzn|airbag|kurtyn\w* powietrzn'],
        'rlink2'              => ['label' => 'System multimedialny R-Link 2',       'icon' => 'tv',             'group' => 'other',   'find' => '\br ?link'],
        'electric_mirrors'    => ['label' => 'Elektrycznie regulowane lusterka',    'icon' => 'square',         'group' => 'other',   'find' => 'elektryczn\w* (regulowan\w* |sterowan\w* )?lusterk|lusterk\w* (regulowan\w* )?elektryczn'],
        'fog_lights'          => ['label' => 'Światła przeciwmgielne',              'icon' => 'cloud-fog',      'group' => 'other',   'find' => 'przeciwmgiel'],
        'alu_wheels_19'       => ['label' => 'Felgi aluminiowe 19"',                'icon' => 'circle-dot',     'group' => 'other',   'find' => '(alufelg|felg\w* aluminiow)\w* 19'],
        'metallic_paint'      => ['label' => 'Lakier metalik',                      'icon' => 'sparkles',       'group' => 'other',   'find' => 'metalik|metallic'],
        'parking_sensors'     => ['label' => 'Czujniki parkowania',                 'icon' => 'radio-tower',    'group' => 'other',   'find' => 'czujnik\w* parkowania|\bpdc\b|parktronic'],
        'auto_hold'           => ['label' => 'Auto Hold',                           'icon' => 'hand',           'group' => 'other',   'find' => 'auto ?hold'],
        'cargo_blind'         => ['label' => 'Roleta bagażnika',                    'icon' => 'square',         'group' => 'other',   'find' => 'rolet\w* (bagaznik|przestrzeni)'],
        'trip_computer'       => ['label' => 'Komputer pokładowy',                  'icon' => 'gauge',          'group' => 'other',   'find' => 'komputer pokladow'],
        'multi_wheel'         => ['label' => 'Wielofunkcyjna kierownica',           'icon' => 'circle',         'group' => 'other',   'find' => 'wielofunkc\w* kierownic|kierownic\w* wielofunkc'],
        'leather_wheel'       => ['label' => 'Skórzana kierownica',                 'icon' => 'circle',         'group' => 'other',   'find' => 'skorzan\w* kierownic|kierownic\w* skorzan'],
    ];

    /**
     * Kolejność „Zaproponuj 6”: najpierw to, po czym kupujący najczęściej
     * filtrują. Każda rodzina daje najwyżej jedną pozycję (pierwszą znalezioną
     * w kolejności rodziny), dopiero gdy zostaną wolne sloty, dochodzą kolejne
     * dopasowania w kolejności katalogu.
     */
    public const SUGGEST_ORDER = [
        ['camera_360', 'rear_camera', 'front_camera'],
        ['carplay', 'apple_carplay', 'android_auto'],
        ['heated_seats'],
        ['acc'],
        ['parking_front_rear', 'park_assist', 'parking_rear', 'parking_front', 'parking_sensors'],
        ['led_matrix', 'led_full', 'led_lights', 'xenon'],
        ['nav'],
        ['leather_upholstery', 'alcantara'],
        ['panoramic_roof', 'sunroof'],
        ['hud'],
        ['virtual_cockpit'],
        ['ventilated_seats'],
        ['massage_seats'],
        ['heated_wheel'],
        ['keyless', 'keyless_start'],
        ['awd'],
        ['auto_skrzynia'],
        ['air_4zone', 'air_3zone', 'air_auto_2zone', 'air_auto'],
        ['premium_audio'],
        ['webasto'],
        ['blind_spot'],
        ['lane_assist'],
        ['electric_tailgate', 'handsfree_tailgate'],
        ['tow_hook'],
        ['cruise'],
        ['alu_wheels_19', 'alu_wheels'],
    ];

    /** Returns the option row for a key, or null. */
    public static function option(?string $key): ?array
    {
        return self::OPTIONS[$key] ?? null;
    }

    /** Pozycje wyróżnień pogrupowane jak na liście wyboru w panelu (optgroup). */
    public static function optionsGrouped(): array
    {
        $grouped = array_fill_keys(array_keys(self::HIGHLIGHT_GROUPS), []);
        foreach (self::OPTIONS as $key => $row) {
            $grouped[$row['group']][$key] = $row;
        }
        return $grouped;
    }

    /**
     * Convert a car's persisted equipment data (flat list, list-of-categories,
     * or category map) into the categories used by the public page.
     *
     * Existing data shape on cars.equipment is `{safety:[...], comfort:[...],
     * exterior:[...], interior:[...], extra:[...]}` from the admin wizard form.
     * The mapping is intentionally lenient and falls back to keyword matching
     * against the option labels so legacy entries categorize correctly.
     */
    public static function groupEquipmentForDisplay($carEquipment): array
    {
        $out = array_fill_keys(array_keys(self::CATEGORIES), []);
        if (empty($carEquipment)) return $out;

        // Flatten possible nested shapes into [item => null] (preserve insertion order).
        $flat = [];
        if (is_array($carEquipment)) {
            $isAssoc = array_keys($carEquipment) !== range(0, count($carEquipment) - 1);
            if ($isAssoc) {
                // Legacy admin shape: {safety:[...], comfort:[...], ...}
                foreach ($carEquipment as $cat => $items) {
                    $items = is_array($items) ? $items : [$items];
                    $displayCat = self::LEGACY_MAP[strtolower((string) $cat)] ?? self::categorizeByLabel($cat);
                    foreach ($items as $item) {
                        if (!is_string($item) || trim($item) === '') continue;
                        $out[$displayCat][] = trim($item);
                    }
                }
            } else {
                // Flat list of strings.
                foreach ($carEquipment as $item) {
                    if (!is_string($item) || trim($item) === '') continue;
                    $out[self::categorizeByLabel($item)][] = trim($item);
                }
            }
        }

        // Drop empty categories so the frontend can skip rendering them.
        return array_filter($out, fn($items) => !empty($items));
    }

    /**
     * Best-effort categorization of a free-text equipment label into one of
     * the display categories, by matching it against keyword hints. Used
     * when the legacy data doesn't pre-categorize.
     */
    public static function categorizeByLabel(string $label): string
    {
        $needle = mb_strtolower($label);
        $rules = [
            'safety'   => ['abs', 'esp', 'airbag', 'poduszk', 'isofix', 'asystent pasa', 'martwego', 'bezpiecz',
                           'kamera', 'czujnik', 'tempomat', 'parkowani', 'auto hold', 'rozpozna', 'deszczu', 'wspomag'],
            'exterior' => ['lakier', 'felg', 'reling', 'led', 'reflektor', 'światł', 'klapa', 'mgieln', 'dachow', 'metalik', 'hak'],
            'comfort'  => ['klimat', 'podgrz', 'lusterk', 'szyb', 'kierownic', 'skrzyni', 'automatyczn',
                           'radio', 'dab', 'bluetooth', 'usb', 'aux', 'nawigacj', 'carplay', 'android', 'multimedia', 'r-link', 'głośnik'],
            'interior' => ['fotel', 'siedz', 'tapicer', 'skóra', 'welur', 'podłok', 'schowek', 'bagażnik', '7 miejs', 'kanap'],
        ];
        foreach ($rules as $cat => $needles) {
            foreach ($needles as $n) {
                if (mb_strpos($needle, $n) !== false) return $cat;
            }
        }
        return 'extra';
    }
}
