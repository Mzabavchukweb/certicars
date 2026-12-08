<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Opinia klienta przepisana z wizytówki Google (strona główna, „Co mówią o nas klienci?”).
 * Tylko prawdziwe opinie z Google. Admin → Opinie i wydania.
 */
class Review extends Model
{
    protected $fillable = ['author', 'rating', 'body', 'sort_order', 'is_visible'];

    protected $casts = ['is_visible' => 'boolean', 'rating' => 'integer'];

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true)->orderBy('sort_order')->orderByDesc('id');
    }
}
