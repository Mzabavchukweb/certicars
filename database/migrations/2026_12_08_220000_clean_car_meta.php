<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Porządek w meta ogłoszeń (8.12.2026):
 * - opisy z dawnego szablonu importu OTOMOTO („… Pełna historia serwisowa, raport CertiCheck.”, wpisywane każdemu
 *   autu bez pokrycia w danych) czyścimy; strona buduje wtedy opis z danych auta (Car::seo_description),
 * - pauzy i myślniki między rokiem a mocą w tytułach i opisach zamieniamy na przecinek
 *   („2016 — 116 KM” → „2016, 116 KM”).
 * Tylko dane, bez zmian struktury; cofnięcie niemożliwe i niepotrzebne.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('cars')->where('meta_description', 'like', '%Pełna historia serwisowa, raport CertiCheck.%')
            ->update(['meta_description' => null]);

        foreach (['meta_title', 'meta_description'] as $column) {
            foreach ([' — ', ' – ', ' - '] as $dash) {
                DB::table('cars')->where($column, 'like', '%' . $dash . '%')
                    ->update([$column => DB::raw('REPLACE(' . $column . ", '" . $dash . "', ', ')")]);
            }
        }
    }

    public function down(): void
    {
    }
};
