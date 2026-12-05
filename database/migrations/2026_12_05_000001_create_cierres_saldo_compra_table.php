<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cierres_saldo_compra', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_compra_id')->constrained('ordenes_compra')->onDelete('restrict');
            $table->foreignId('orden_compra_detalle_id')->constrained('orden_compra_detalle')->onDelete('restrict');
            $table->unsignedInteger('cantidad_cerrada');
            $table->enum('tipo', ['nota_credito', 'perdida']);
            $table->string('numero_documento', 100);
            $table->text('observacion')->nullable();
            $table->unsignedBigInteger('monto');
            $table->foreignId('usuario_id')->constrained('users')->onDelete('restrict');
            $table->foreignId('orden_reposicion_id')->nullable()->constrained('ordenes_compra')->onDelete('restrict');
            $table->dateTime('fecha_cierre');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cierres_saldo_compra');
    }
};
