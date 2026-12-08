<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Proste ustawienia strony klucz → wartość (ocena i liczba opinii Google, linki do wizytówki i Facebooka).
 */
class SiteSetting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    /** @return array<string, string|null> */
    public static function values(): array
    {
        return static::pluck('value', 'key')->all();
    }
}
