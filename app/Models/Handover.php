<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Zdjęcie z wydania auta klientowi (strona główna, „Zadowoleni klienci”).
 * image_path: plik na dysku `public` (R2), a dla zdjęć startowych z repozytorium
 * ścieżka zaczynająca się od „/” (public/images/wydania). Admin → Opinie i wydania.
 */
class Handover extends Model
{
    protected $fillable = ['image_path', 'caption', 'sort_order', 'is_visible'];

    protected $casts = ['is_visible' => 'boolean'];

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true)->orderBy('sort_order')->orderByDesc('id');
    }

    public function isStoredFile(): bool
    {
        return !str_starts_with($this->image_path, '/');
    }

    public function getUrlAttribute(): string
    {
        return $this->isStoredFile() ? Storage::disk('public')->url($this->image_path) : $this->image_path;
    }
}
