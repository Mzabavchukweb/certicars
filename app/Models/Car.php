<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Car extends Model
{
    protected $fillable = [
        'brand_id', 'model', 'slug', 'category', 'identifier',
        'price', 'currency', 'price_type',
        'seller_name', 'seller_phone', 'seller_email', 'commission_note', 'reception_date',
        'color', 'color_code', 'doors', 'seats', 'weight', 'upholstery', 'vin', 'body_type',
        'first_registration', 'production_year', 'mileage', 'previous_owners', 'business_use', 'number_of_keys',
        'fuel_type', 'power_hp', 'power_kw', 'engine_capacity', 'engine_version', 'transmission', 'transmission_detail', 'equipment_version', 'drivetrain',
        'location', 'location_distance', 'source', 'is_imported', 'country_registration', 'taxation', 'imported_from', 'vehicle_history',
        'last_service', 'last_service_mileage', 'last_service_scope', 'next_inspection', 'de_tech_valid_until', 'service_documentation', 'service_confirmation_type', 'odometer_status',
        'fuel_consumption', 'fuel_procedure', 'co2_emission', 'emission_class',
        'service_book', 'coc_documents', 'vehicle_folder', 'hu_au_report',
        'service_book_status', 'registration_cert', 'owners_manual', 'aso_serviced', 'service_history',
        'paint_measurements', 'technical_conditions', 'equipment', 'highlighted_equipment',
        // Interior 360° (Copart-style frame scrubber) — see migration add_interior_360_video_to_cars_table.
        'interior_video_path', 'interior_frames_status', 'interior_frames_count', 'interior_frames_dir', 'interior_frames_error', 'interior_frames_meta',
        // Exterior 360° walk-around (same scrubber pipeline) — see migration add_exterior_360_video_to_cars_table.
        'exterior_video_path', 'exterior_frames_status', 'exterior_frames_count', 'exterior_frames_dir', 'exterior_frames_error', 'exterior_frames_meta',
        'description', 'is_featured', 'is_new', 'is_sold', 'has_certicheck', 'available_now', 'home_delivery', 'has_gethelp', 'gethelp_package', 'status',
        'meta_title', 'meta_description', 'focus_keyword', 'noindex',
        // Cached-brochure state — see migration add_brochure_columns_to_cars_table.
        'brochure_path', 'brochure_status', 'brochure_generated_at', 'brochure_size', 'brochure_error',
    ];

    protected $casts = [
        'interior_frames_meta' => 'array',
        'exterior_frames_meta' => 'array',
        'paint_measurements' => 'array',
        'technical_conditions' => 'array',
        'equipment' => 'array',
        'highlighted_equipment' => 'array',
        'is_featured' => 'boolean',
        'is_new' => 'boolean',
        'is_sold' => 'boolean',
        'has_certicheck' => 'boolean',
        'is_imported' => 'boolean',
        'available_now' => 'boolean',
        'home_delivery' => 'boolean',
        'has_gethelp' => 'boolean',
        'noindex' => 'boolean',
        'price' => 'decimal:2',
        'reception_date' => 'date',
        'brochure_generated_at' => 'datetime',
    ];

    /** True iff the public download endpoint is allowed to serve a PDF. */
    public function brochureIsReady(): bool
    {
        return $this->has_certicheck
            && $this->brochure_status === 'ready'
            && !empty($this->brochure_path);
    }

    /**
     * Customer-facing brochure state enum — drives the public CertiCheck CTA
     * pill behaviour. Returns one of:
     *   ready      → cached PDF on storage; click downloads instantly
     *   processing → queue regen in flight; click should surface premium
     *                "raport jest w przygotowaniu" modal, never a 404
     *   failed     → last regen threw; treat as missing for the customer
     *                (admin sees the real error in diagnostic endpoint)
     *   missing    → no brochure has ever been generated for this car
     * For cars without CertiCheck the CTA never renders at all, so this
     * method is only meaningful when has_certicheck is true.
     */
    public function brochureCustomerStatus(): string
    {
        if ($this->brochureIsReady()) return 'ready';
        return match ($this->brochure_status) {
            'generating', 'pending' => 'processing',
            'failed' => 'failed',
            default  => 'missing',
        };
    }

    protected static function booted(): void
    {
        static::creating(function (Car $car) {
            if (empty($car->slug)) {
                $base = Str::slug(($car->brand?->name ?? 'car') . ' ' . $car->model);
                $slug = $base;
                $i = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $car->slug = $slug;
            }
            if (empty($car->identifier)) {
                $year = date('Y');
                $count = static::whereYear('created_at', $year)->count() + 1;
                $car->identifier = 'CC-' . $year . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
            }
        });

        static::saving(function (Car $car) {
            // Keep is_sold and status consistent so neither UI path can desynchronize them.
            if ($car->isDirty('status') && $car->status === 'sold') {
                $car->is_sold = true;
            }
            if ($car->isDirty('is_sold') && $car->is_sold && $car->status !== 'sold') {
                $car->status = 'sold';
            }
            if ($car->isDirty('is_sold') && !$car->is_sold && $car->status === 'sold') {
                $car->status = 'active';
            }
        });

        // Sitemapa jest cache'owana na godzine. Bez tego usuniete albo sprzedane
        // auto wisialoby w niej do 60 minut, a nowe tyle samo czekalo na
        // pojawienie sie. Kazdy zapis i kazde usuniecie czysci cache, wiec
        // sitemap.xml i sitemap.txt zawsze odzwierciedlaja stan bazy.
        //
        // Typ zwracany `: void` jest KRYTYCZNY. Cache::forget() zwraca false gdy
        // klucza nie ma w cache'u, a dispatcher Laravela przerywa lancuch
        // listenerow, gdy ktorys zwroci false. Arrow function propagowalaby te
        // wartosc i blokowala CarBrochureObserver::saved(), przez co broszura
        // CertiCheck nigdy by sie nie wygenerowala.
        $forgetSitemap = function (Car $car): void {
            \Illuminate\Support\Facades\Cache::forget(
                \App\Http\Controllers\SitemapController::CACHE_KEY
            );
        };

        static::saved($forgetSitemap);
        static::deleted($forgetSitemap);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(CarImage::class)->orderBy('sort_order');
    }

    public function galleryImages(): HasMany
    {
        return $this->hasMany(CarImage::class)->where('type', 'gallery')->orderBy('sort_order');
    }

    public function damageImages(): HasMany
    {
        return $this->hasMany(CarImage::class)->where('type', 'damage')->orderBy('sort_order');
    }

    /** Zdjęcia dokumentów (dowód, faktura, książka serwisowa) — zakładka „Dokumenty” w galerii. */
    public function documentImages(): HasMany
    {
        return $this->hasMany(CarImage::class)->where('type', 'document')->orderBy('sort_order');
    }

    public function pano360Image()
    {
        return $this->hasOne(CarImage::class)->where('type', 'pano360');
    }

    public function exteriorPano360Image()
    {
        return $this->hasOne(CarImage::class)->where('type', 'pano360ext');
    }

    /** True iff the catalog page should switch the interior 360° card to the frame-scrubber. */
    public function hasInteriorFrames(): bool
    {
        return $this->interior_frames_status === 'ready'
            && (int) $this->interior_frames_count > 0
            && !empty($this->interior_frames_dir);
    }

    /**
     * Customer-facing 360° interior viewer state — mirrors brochureCustomerStatus
     * so the public gallery tab can render a single switch instead of per-call
     * checks on raw status + count + path. One of:
     *   ready      → frame scrubber renders + tab is enabled
     *   processing → frame extractor job in queue; tab is disabled with
     *                "Widok 360° jest przygotowywany" message
     *   pano       → no frames but admin uploaded the legacy equirectangular
     *                pano → Pannellum viewer renders
     *   missing    → nothing to show; tab MUST be hidden completely
     */
    public function interior360CustomerStatus(): string
    {
        if ($this->hasInteriorFrames())                                   return 'ready';
        if (in_array($this->interior_frames_status, ['pending', 'processing'], true)) return 'processing';
        if ($this->pano360Image)                                          return 'pano';
        return 'missing';
    }

    /**
     * Build a sequenced list of public URLs for the extracted interior frames.
     * Used by the catalog page's drag-scrubber. Returns [] when frames are not
     * ready so the Blade view can fall back to the equirectangular interior
     * Pannellum embed.
     */
    public function interiorFrameUrls(): array
    {
        if (!$this->hasInteriorFrames()) {
            return [];
        }
        return $this->buildFrameUrls($this->interior_frames_dir, (int) $this->interior_frames_count);
    }

    /** True iff the catalog page should switch the exterior 360° card to the frame-scrubber. */
    public function hasExteriorFrames(): bool
    {
        return $this->exterior_frames_status === 'ready'
            && (int) $this->exterior_frames_count > 0
            && !empty($this->exterior_frames_dir);
    }

    /** @see interior360CustomerStatus() — identical contract for the exterior side. */
    public function exterior360CustomerStatus(): string
    {
        if ($this->hasExteriorFrames())                                   return 'ready';
        if (in_array($this->exterior_frames_status, ['pending', 'processing'], true)) return 'processing';
        if ($this->exteriorPano360Image)                                  return 'pano';
        return 'missing';
    }

    /**
     * Sequenced public URLs for the extracted exterior walk-around frames.
     * Returns [] when frames are not ready so the Blade view can fall back to
     * the equirectangular exterior Pannellum embed (legacy uploads).
     */
    public function exteriorFrameUrls(): array
    {
        if (!$this->hasExteriorFrames()) {
            return [];
        }
        return $this->buildFrameUrls($this->exterior_frames_dir, (int) $this->exterior_frames_count);
    }

    /**
     * Arkusze klatek 360° dla strony auta: pełne URL-e + układ.
     * null = arkuszy jeszcze nie ma — strona używa pojedynczych klatek.
     */
    public function frameSprites(string $side): ?array
    {
        if (!in_array($side, ['interior', 'exterior'], true)) return null;
        $has = $side === 'interior' ? $this->hasInteriorFrames() : $this->hasExteriorFrames();
        $meta = $this->{$side . '_frames_meta'};
        if (!$has || !is_array($meta) || empty($meta['sheets']) || empty($meta['preview'])) return null;

        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        $dir  = $this->{$side . '_frames_dir'};
        $v    = '?v=' . rawurlencode((string) ($meta['v'] ?? ''));
        return [
            'n'       => (int) $meta['n'],
            'w'       => (int) $meta['w'],
            'h'       => (int) $meta['h'],
            'per'     => (int) $meta['per'],
            'pcols'   => (int) $meta['pcols'],
            'pw'      => (int) $meta['pw'],
            'ph'      => (int) $meta['ph'],
            'preview' => $disk->url($dir . '/' . $meta['preview']) . $v,
            'sheets'  => array_map(fn($f) => $disk->url($dir . '/' . $f) . $v, $meta['sheets']),
        ];
    }

    private function buildFrameUrls(string $dir, int $count): array
    {
        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        $urls = [];
        for ($i = 1; $i <= $count; $i++) {
            $urls[] = $disk->url($dir . '/' . sprintf('frame_%03d.jpg', $i));
        }
        return $urls;
    }

    public function damages(): HasMany
    {
        return $this->hasMany(CarDamage::class);
    }

    public function tireSets(): HasMany
    {
        return $this->hasMany(CarTireSet::class)->orderBy('set_number');
    }

    public function views(): HasMany
    {
        return $this->hasMany(CarView::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_sold', false)->where('status', 'active');
    }

    public function getPrimaryImageAttribute()
    {
        return $this->images->where('is_primary', true)->first() ?? $this->images->first();
    }

    public function getFormattedPriceAttribute(): string
    {
        if (!$this->price) return 'Cena na zapytanie';
        $symbol = $this->currency === 'PLN' ? 'zł' : $this->currency;
        return number_format($this->price, 0, ',', ' ') . ' ' . $symbol;
    }

    public function getTitleAttribute(): string
    {
        // Wzór: Marka + Model + Wersja wyposażenia + Silnik.
        // Wersja idzie przed silnikiem, bo tak zapisuje się nazwy aut
        // ("Mercedes-Benz Klasa B 180 2.0 CDI", nie "... 2.0 CDI 180").
        // Oba pola są opcjonalne — bez nich tytuł to po prostu "Marka Model".
        $parts = array_filter([
            $this->brand?->name ?? '',
            $this->model ?? '',
            $this->equipment_version ?? '',
            $this->engine_version ?? '',
        ], fn($v) => trim((string) $v) !== '');
        return trim(implode(' ', $parts));
    }

    public function getSeoTitleAttribute(): string
    {
        if ($this->meta_title) return $this->meta_title;
        $parts = [$this->title];
        if ($this->first_registration) $parts[] = $this->first_registration;
        if ($this->mileage) $parts[] = number_format($this->mileage, 0, ',', ' ') . ' km';
        if ($this->price) $parts[] = $this->formatted_price;
        return trim(implode(' · ', array_filter($parts))) . ' | CertiCars';
    }

    public function getSeoDescriptionAttribute(): string
    {
        if ($this->meta_description) return $this->meta_description;
        $bits = [];
        if ($this->first_registration) $bits[] = 'rok ' . $this->first_registration;
        if ($this->mileage) $bits[] = 'przebieg ' . number_format($this->mileage, 0, ',', ' ') . ' km';
        if ($this->fuel_type) $bits[] = mb_strtolower($this->fuel_type);
        if ($this->power_hp) $bits[] = $this->power_hp . ' KM';
        if ($this->transmission) $bits[] = mb_strtolower($this->transmission);
        $tail = $bits ? ': ' . implode(', ', $bits) . '.' : '.';
        $price = $this->price ? ' Cena ' . $this->formatted_price . '.' : '';
        $check = $this->has_certicheck ? ' Raport CertiCheck w ogłoszeniu.' : '';
        return trim("{$this->title}{$tail}{$price} Komis CertiCars, Lipnik koło Stargardu, jazda próbna.{$check}");
    }

    public function getExistingDamagesCountAttribute(): int
    {
        return $this->damages->where('type', 'damage')->count();
    }

    public function getRepairedDamagesCountAttribute(): int
    {
        return $this->damages->where('type', 'repaired')->count();
    }

    public function getAccidentDamagesCountAttribute(): int
    {
        return $this->damages->where('type', 'accident')->count();
    }
}
