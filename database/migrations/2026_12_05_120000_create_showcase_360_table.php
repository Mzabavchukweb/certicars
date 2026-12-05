<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Prezentacja 360° na stronach „O nas” i „CertiCheck” (5.12.2026, prośba klienta).
 *
 * Do tej pory obie strony brały widok 360° z ogłoszenia (BMW 216d). Klient chce
 * wgrywać ten widok osobno, niezależnie od ogłoszeń. Jeden wiersz (id = 1):
 * film z obrotu auta (z niego klatki jak w ogłoszeniach), wnętrze z filmu albo
 * panorama sferyczna. Puste pola = strony biorą 360° z ogłoszenia jak dotąd.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('showcase_360', function (Blueprint $table) {
            $table->id();
            foreach (['exterior', 'interior'] as $side) {
                $table->string($side . '_video_path')->nullable();
                $table->string($side . '_frames_status', 20)->nullable();
                $table->unsignedInteger($side . '_frames_count')->nullable();
                $table->string($side . '_frames_dir')->nullable();
                $table->text($side . '_frames_error')->nullable();
                $table->json($side . '_frames_meta')->nullable();
            }
            $table->string('interior_pano_path')->nullable();
            $table->string('label', 80)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('showcase_360');
    }
};
