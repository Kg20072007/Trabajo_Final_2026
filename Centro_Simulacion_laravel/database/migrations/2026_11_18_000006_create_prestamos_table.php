<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestamos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usser_id')->nullable()->constrained('ussers')->onDelete('set null');
            $table->string('municipio')->nullable();
            $table->string('instructor');
            $table->string('ficha')->nullable();
            $table->string('programa')->nullable();
            $table->date('fecha_salida');
            $table->date('fecha_devolucion');
            $table->integer('dias_prestamo')->default(1);
            $table->enum('estado', ['Prestado', 'Finalizado'])->default('Prestado');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};
