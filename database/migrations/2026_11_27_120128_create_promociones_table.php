<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promociones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->enum('tipo', ['porcentaje', 'segunda_unidad'])->default('porcentaje');
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');

            // porcentaje: 0-100 | segunda_unidad: precio NETO de la 2ª unidad
            $table->decimal('valor', 12, 2);

            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->boolean('solo_con_rut')->default(false);
            $table->boolean('activo')->default(true);
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->index(['producto_id', 'activo']);
        });

        // Registra qué promoción se aplicó en cada línea de venta.
        Schema::table('venta_detalle', function (Blueprint $table) {
            $table->foreignId('promocion_id')
                ->nullable()
                ->constrained('promociones')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('venta_detalle', function (Blueprint $table) {
            $table->dropForeign(['promocion_id']);
            $table->dropColumn('promocion_id');
        });

        Schema::dropIfExists('promociones');
    }
};
