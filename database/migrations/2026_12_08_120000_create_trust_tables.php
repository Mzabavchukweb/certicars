<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Strona główna, sekcje zaufania z projektu klienta „Strona główna V3” (8.12.2026):
 * zdjęcia z wydań aut, opinie z Google i ustawienia (ocena, liczba opinii, linki
 * do wizytówki Google i Facebooka). Klient zmienia je w panelu: Admin → Opinie i wydania.
 *
 * Dane startowe: 6 zdjęć z projektu klienta (public/images/wydania, tablica na zdjęciu
 * z Nissanem rozmyta) i 6 opinii przepisanych 8.12.2026 z wizytówki Google
 * (5,0, 17 opinii; imię i inicjał nazwiska autora).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('handovers', function (Blueprint $table) {
            $table->id();
            $table->string('image_path');
            $table->string('caption', 80)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('author', 80);
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('body');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->string('key', 60)->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        $now = now();
        foreach (range(1, 6) as $i) {
            DB::table('handovers')->insert([
                'image_path' => "/images/wydania/wydanie-{$i}.webp",
                'sort_order' => $i,
                'is_visible' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $reviews = [
            ['Nikola R.', 'Jestem bardzo zadowolona z zakupu samochodu. Cały proces przebiegł sprawnie i w miłej atmosferze. Obsługa była profesjonalna, cierpliwie odpowiedziała na wszystkie moje pytania i doradziła przy wyborze auta. Samochód był zgodny z opisem, zadbany i w bardzo dobrym stanie. Wszystko zostało jasno wyjaśnione, bez żadnych ukrytych niespodzianek. Z czystym sumieniem polecam to miejsce każdemu, kto szuka pewnego i uczciwego sprzedawcy. Na pewno wrócę przy kolejnym zakupie.'],
            ['Karol M.', 'Z pełnym przekonaniem polecam tego sprzedawcę. Samochód był w 100% zgodny z opisem, historią oraz dokumentacją. Wszystkie informacje okazały się rzetelne, bez żadnych ukrytych niespodzianek. Widać profesjonalne podejście, uczciwość i dbałość o jakość oferowanych aut. Zakup przebiegł sprawnie i w miłej atmosferze. Z pewnością wrócę przy kolejnym zakupie i mogę polecić każdemu, kto szuka pewnego, sprawdzonego samochodu.'],
            ['Kamil I.', 'Zdecydowanie polecam ten komis każdemu, kto szuka sprawdzonego auta i profesjonalnej obsługi. Właściciel pomocny, cierpliwe odpowiedział na wszystkie pytania. Samochód który zakupiłem był zgodny z opisem, jestem bardzo zadowolony. Polecam!'],
            ['Mateusz S.', 'Zdecydowanie polecam CertiCars - potrzebowałem auta z hakiem na szybko. Zadowolony ze swoich doświadczeń z Panem Marselem znajomy polecił mi odwiedzenie właśnie jego komisu i to była bardzo dobra decyzja! Autko nie tylko świetnie się spisuje, ale również cały proces wspominam bardzo dobrze - nie było żadnego problemu z pomocą przy ogarnięciu formalności.'],
            ['Pio ter', 'Wjeżdża kolejna piątka, kupiliśmy auto i nie ma żadnych wad ukrytych. Sprzedawca uczciwy, tata zadowolony.'],
            ['Konrad A.', 'Super obsługa,super samochody polecam jeżdżę autem od nich już 2 lata i sprawuje się bez problemu'],
        ];
        foreach ($reviews as $i => [$author, $body]) {
            DB::table('reviews')->insert([
                'author' => $author,
                'rating' => 5,
                'body' => $body,
                'sort_order' => $i + 1,
                'is_visible' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        foreach ([
            'google_rating' => '5.0',
            'google_count' => '17',
            'google_url' => 'https://www.google.com/maps/place/?q=place_id:ChIJe4xS2A-7AEcRlfkJjct5yi4',
            'facebook_url' => null,
        ] as $key => $value) {
            DB::table('site_settings')->insert(['key' => $key, 'value' => $value, 'created_at' => $now, 'updated_at' => $now]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('handovers');
    }
};
