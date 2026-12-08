<?php

namespace App\Http\Controllers;

use App\Helpers\CarLabels;
use App\Models\Car;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Strony pod frazy z Ahrefs (8.12.2026, KD 0–1): „samochody używane szczecin” / „komis samochodowy szczecin”,
 * „samochody dostawcze używane” oraz poradniki „grubość lakieru” i „głębokość bieżnika” (CertiCheck mierzy oba).
 * Treści tylko z faktów o komisie, które są już na stronie, i z ogólnie przyjętych zasad (poradniki).
 */
class SeoPageController extends Controller
{
    /** Poradniki: adres → widok w resources/views/pages/poradniki. */
    public const GUIDES = [
        'grubosc-lakieru' => 'Grubość lakieru: jakie wartości są normalne i jak mierzyć',
        'glebokosc-bieznika' => 'Głębokość bieżnika: minimum prawne i kiedy wymienić opony',
    ];

    public function szczecin()
    {
        return view('pages.seo.szczecin', [
            'cars' => Car::with(['brand', 'images'])->available()->latest()->take(9)->get(),
            'total' => Car::available()->count(),
            'googleUrl' => SiteSetting::values()['google_url'] ?? null,
        ]);
    }

    public function dostawcze()
    {
        $aliases = CarLabels::bodyTypeAliases('Bus');
        $cars = Car::with(['brand', 'images'])->available()
            ->where(fn ($q) => $q->whereIn(DB::raw('LOWER(TRIM(body_type))'), $aliases)
                ->orWhereIn(DB::raw('LOWER(TRIM(category))'), $aliases))
            ->latest()->get();

        return view('pages.seo.dostawcze', compact('cars'));
    }

    /**
     * llms.txt dla modeli językowych: fakty o komisie, proces zakupu, strony, poradniki i aktualna oferta
     * (dawniej statyczny plik public/llms.txt bez oferty). Zwykły tekst, więc encje z Blade dekodujemy.
     */
    public function llms()
    {
        $body = Cache::remember('llms.txt', 600, function () {
            $settings = SiteSetting::values();
            return html_entity_decode(view('llms', [
                'cars' => Car::with('brand')->available()->latest()->get(),
                'guides' => self::GUIDES,
                'googleRating' => $settings['google_rating'] ?? null,
                'googleCount' => $settings['google_count'] ?? null,
                'googleUrl' => $settings['google_url'] ?? null,
                'facebookUrl' => $settings['facebook_url'] ?? null,
            ])->render(), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        });

        return response($body, 200, ['Content-Type' => 'text/plain; charset=utf-8', 'Cache-Control' => 'public, max-age=600']);
    }

    public function guides()
    {
        return view('pages.poradniki.index', ['guides' => self::GUIDES]);
    }

    public function guide(string $slug)
    {
        abort_unless(isset(self::GUIDES[$slug]), 404);
        return view('pages.poradniki.' . $slug, ['guides' => self::GUIDES, 'slug' => $slug]);
    }
}
