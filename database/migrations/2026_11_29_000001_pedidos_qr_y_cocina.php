<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Pedidos por QR y pantalla de cocina.
 *
 * Estados de cocina (EstadoCocina):
 *   pendiente  -> recién pedido, el cliente aún puede cambiarlo o quitarlo
 *   en_proceso -> la cocina lo está preparando (ya no se puede quitar)
 *   listo      -> preparado, esperando ser llevado a la mesa
 *   entregado  -> servido
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mesas', function (Blueprint $table) {
            $table->string('QrToken', 64)->nullable()->unique()->after('IdEstadoMesas');
        });

        Schema::table('ordens', function (Blueprint $table) {
            $table->string('Origen', 10)->default('mozo')->after('IdEstadoOrdens');        // mozo | qr
            $table->string('EstadoCocina', 12)->default('pendiente')->after('Origen');
            $table->timestamp('InicioCocinaAt')->nullable()->after('EstadoCocina');
            $table->timestamp('ListoAt')->nullable()->after('InicioCocinaAt');
            $table->index(['IdEstadoOrdens', 'EstadoCocina']);
        });

        Schema::table('detalle_ordens', function (Blueprint $table) {
            $table->string('EstadoCocina', 12)->default('pendiente')->after('CostoTotal');
            $table->string('Nota', 150)->nullable()->after('EstadoCocina');
        });

        // Los pedidos que ya existían no deben aparecer en la cocina.
        DB::table('ordens')->update(['EstadoCocina' => 'entregado']);
        DB::table('detalle_ordens')->update(['EstadoCocina' => 'entregado']);

        // Cada mesa recibe un token aleatorio para su QR.
        foreach (DB::table('mesas')->pluck('IdMesa') as $id) {
            DB::table('mesas')->where('IdMesa', $id)->update(['QrToken' => Str::random(40)]);
        }
    }

    public function down(): void
    {
        Schema::table('detalle_ordens', function (Blueprint $table) {
            $table->dropColumn(['EstadoCocina', 'Nota']);
        });

        Schema::table('ordens', function (Blueprint $table) {
            $table->dropIndex(['IdEstadoOrdens', 'EstadoCocina']);
            $table->dropColumn(['Origen', 'EstadoCocina', 'InicioCocinaAt', 'ListoAt']);
        });

        Schema::table('mesas', function (Blueprint $table) {
            $table->dropUnique(['QrToken']);
            $table->dropColumn('QrToken');
        });
    }
};
