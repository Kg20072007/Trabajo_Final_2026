<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos_inventario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('insumo_id')->nullable()->constrained('insumos')->onDelete('set null');
            $table->foreignId('usser_id')->nullable()->constrained('ussers')->onDelete('set null');
            $table->string('insumo');
            $table->enum('tipo', ['Entrada', 'Salida'])->default('Entrada');
            $table->integer('cantidad');
            $table->date('fecha')->nullable();
            $table->string('hora')->nullable();
            $table->string('mes')->nullable();
            $table->string('ficha')->nullable();
            $table->string('programa')->nullable();
            $table->string('codigo_barras')->nullable();
            $table->string('lote')->nullable();
            $table->date('fecha_vencimiento')->nullable();
            $table->string('ubicacion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos_inventario');
    }
};
