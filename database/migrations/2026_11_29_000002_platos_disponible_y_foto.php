<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Platos agotados y fotos en la carta.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('platos', function (Blueprint $table) {
            $table->boolean('Disponible')->default(true)->after('IdCategoriaPlatos');
            $table->string('FotoPlato')->nullable()->after('Disponible');
        });
    }

    public function down(): void
    {
        Schema::table('platos', function (Blueprint $table) {
            $table->dropColumn(['Disponible', 'FotoPlato']);
        });
    }
};
