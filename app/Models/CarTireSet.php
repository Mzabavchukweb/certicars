<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CarTireSet extends Model
{
    protected $fillable = ['car_id', 'set_number', 'is_mounted', 'tire_type', 'rim', 'rim_type', 'rim_size', 'rim_condition', 'notes'];

    protected $casts = [
        'is_mounted' => 'boolean',
    ];

    /** Opis felg do ogłoszenia i raportu: dane z panelu (rodzaj, rozmiar, stan), a dla starszych kompletów pole „rim”. */
    public function rimLabel(): ?string
    {
        if (!$this->rim_type && !$this->rim_size && !$this->rim_condition) {
            return filled($this->rim) ? $this->rim : null;
        }
        $wheels = trim(($this->rim_type ? 'Felgi ' . mb_strtolower($this->rim_type) : 'Felgi') . ' ' . ($this->rim_size ?? ''));
        return $this->rim_condition ? $wheels . ', stan: ' . mb_strtolower($this->rim_condition) : $wheels;
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function tires(): HasMany
    {
        return $this->hasMany(CarTire::class);
    }
}
