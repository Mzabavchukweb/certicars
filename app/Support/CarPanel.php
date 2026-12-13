<?php

namespace App\Support;

use App\Helpers\EquipmentCatalog;
use App\Models\Brand;
use App\Models\Car;
use Illuminate\Support\Facades\Storage;

/**
 * Dane startowe panelu dodawania i edycji auta (resources/views/admin/cars/panel.blade.php).
 * Panel sam zamienia je na swój stan i z powrotem na pola zapisu (public/panel/car-panel.js),
 * więc tu są surowe wartości z bazy, bez tłumaczenia na etykiety.
 */
class CarPanel
{
    public static function data(?Car $car): array
    {
        return [
            'mode'       => $car ? 'edit' : 'create',
            'csrf'       => csrf_token(),
            'urls'       => self::urls($car),
            'brands'     => Brand::orderBy('name')->pluck('name')->all(),
            'highlights' => collect(EquipmentCatalog::OPTIONS)
                ->map(fn ($o, $key) => ['key' => $key, 'label' => $o['label'], 'group' => EquipmentCatalog::HIGHLIGHT_GROUPS[$o['group']]])
                ->values()->all(),
            'car'        => $car ? self::car($car) : null,
            'flash'      => array_filter([
                'success' => session('success'),
                'warning' => session('warning'),
                'error'   => session('error'),
            ]),
        ];
    }

    private static function urls(?Car $car): array
    {
        return [
            'save'         => $car ? route('admin.cars.update', $car) : route('admin.cars.store'),
            'edit'         => $car ? route('admin.cars.edit', $car) : null,
            'public'       => $car ? route('catalog.show', $car) : null,
            'index'        => route('admin.cars.index'),
            'create'       => route('admin.cars.create'),
            'uploadTemp'   => route('admin.uploads.temp'),
            'uploadChunk'  => route('admin.uploads.chunk'),
            'uploadImage'  => $car ? route('admin.cars.upload-image', $car) : null,
            'attachMedia'  => $car ? route('admin.cars.attach-media', $car) : null,
            'otomoto'      => route('admin.otomoto.import'),
            'otomotoPaste' => route('admin.otomoto.paste'),
        ];
    }

    private static function car(Car $car): array
    {
        $car->loadMissing('brand', 'galleryImages', 'pano360Image', 'exteriorPano360Image', 'damages.photos', 'tireSets.tires');
        $disk = Storage::disk('public');
        $set = $car->tireSets->firstWhere('is_mounted', true) ?? $car->tireSets->first();

        $media = function (string $side, $pano) use ($car, $disk) {
            $items = [];
            $video = $car->{$side . '_video_path'};
            if ($video) {
                $items[] = ['kind' => 'video', 'name' => basename($video), 'url' => str_starts_with($video, 'http') ? $video : $disk->url($video)];
            }
            if ($pano) {
                $items[] = ['kind' => 'pano', 'name' => basename($pano->path), 'url' => $pano->url];
            }
            return $items;
        };

        return [
            'id'                    => $car->id,
            'slug'                  => $car->slug,
            'has_certicheck'        => (bool) $car->has_certicheck,
            'listing_title'         => $car->listing_title,
            'brand'                 => $car->brand?->name,
            'model'                 => $car->model,
            'equipment_version'     => $car->equipment_version,
            'engine_version'        => $car->engine_version,
            'production_year'       => $car->production_year,
            'first_registration'    => $car->first_registration,
            'fuel_type'             => $car->fuel_type,
            'engine_capacity'       => $car->engine_capacity,
            'power_hp'              => $car->power_hp,
            'transmission'          => $car->transmission,
            'drivetrain'            => $car->drivetrain,
            'body_type'             => $car->body_type,
            'seats'                 => $car->seats,
            'mileage'               => $car->mileage,
            'color'                 => $car->color,
            'vehicle_type'          => $car->vehicle_type,
            'price'                 => $car->price,
            'taxation'              => $car->taxation,
            'pcc_exempt'            => $car->pcc_exempt,
            'registration_ready'    => $car->registration_ready,
            'country_registration'  => $car->country_registration,
            'previous_owners'       => $car->previous_owners,
            'is_imported'           => (bool) $car->is_imported,
            'number_of_keys'        => $car->number_of_keys,
            'service_book_status'   => $car->service_book_status,
            'description'           => $car->description,
            'equipment'             => $car->equipment,
            'highlighted_equipment' => $car->highlighted_equipment,
            'paint_measurements'    => $car->paint_measurements,
            'is_featured'           => (bool) $car->is_featured,
            'is_new'                => (bool) $car->is_new,
            'home_delivery'         => (bool) $car->home_delivery,
            'available_now'         => (bool) $car->available_now,
            'status'                => $car->status,
            'is_sold'               => (bool) $car->is_sold,
            'meta_title'            => $car->meta_title,
            'meta_description'      => $car->meta_description,
            'updated_at'            => $car->updated_at?->toIso8601String(),
            'gallery'               => $car->galleryImages->map(fn ($img) => ['id' => $img->id, 'url' => $img->url])->values()->all(),
            'exterior'              => $media('exterior', $car->exteriorPano360Image),
            'interior'              => $media('interior', $car->pano360Image),
            'damages'               => $car->damages->map(function ($d) {
                $photo = null;
                if ($d->image_path) {
                    $photo = ['url' => $d->image_url, 'imageId' => null];
                } elseif ($first = $d->photos->first()) {
                    $photo = ['url' => $first->url, 'imageId' => $first->id];
                }
                return [
                    'id'          => $d->id,
                    'area'        => $d->area,
                    'type'        => $d->type,
                    'severity'    => $d->severity,
                    'description' => $d->description,
                    'x'           => $d->position_x !== null ? (float) $d->position_x : null,
                    'y'           => $d->position_y !== null ? (float) $d->position_y : null,
                    'photo'       => $photo,
                ];
            })->values()->all(),
            'tire_set'              => $set ? [
                'tire_type'     => $set->tire_type,
                'rim_type'      => $set->rim_type,
                'rim_size'      => $set->rim_size,
                'rim_condition' => $set->rim_condition,
                'tires'         => $set->tires->mapWithKeys(fn ($t) => [$t->position => $t->tread_depth])->all(),
            ] : null,
        ];
    }
}
