<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ordenes_compra', function (Blueprint $table) {
            $table->foreignId('orden_origen_id')
                ->nullable()
                ->after('usuario_id')
                ->constrained('ordenes_compra')
                ->onDelete('restrict');
        });

        Schema::table('orden_compra_detalle', function (Blueprint $table) {
            $table->unsignedInteger('cantidad_cerrada')->default(0)->after('cantidad_recibida');
        });
    }

    public function down(): void
    {
        Schema::table('orden_compra_detalle', function (Blueprint $table) {
            $table->dropColumn('cantidad_cerrada');
        });

        Schema::table('ordenes_compra', function (Blueprint $table) {
            $table->dropConstrainedForeignId('orden_origen_id');
        });
    }
};
