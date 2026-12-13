<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->string('listing_title', 160)->nullable()->after('model');
            $table->string('vehicle_type', 20)->nullable()->after('body_type');
            $table->boolean('pcc_exempt')->nullable()->after('taxation');
            $table->boolean('registration_ready')->nullable()->after('pcc_exempt');
        });

        // Ogłoszenia sprzed panelu pokazywały oba wiersze na stałe jako „Tak”: zostają tak, jak klienci je widzieli.
        DB::table('cars')->update(['pcc_exempt' => true, 'registration_ready' => true]);

        Schema::table('car_tire_sets', function (Blueprint $table) {
            $table->string('rim_type', 40)->nullable()->after('rim');
            $table->string('rim_size', 10)->nullable()->after('rim_type');
            $table->string('rim_condition', 60)->nullable()->after('rim_size');
        });
    }
};
