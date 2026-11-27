<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('simulacions', function (Blueprint $table) {
            $table->string('nivel')->nullable()->after('nombre');
            $table->string('imagen')->nullable()->after('nivel');
            $table->string('duracion')->nullable()->after('imagen');
            $table->string('participantes')->nullable()->after('duracion');
            $table->enum('estado', ['Disponible', 'No disponible'])->default('Disponible')->after('participantes');
            $table->text('objetivo')->nullable()->after('descripcion');

            // React no exige servicio/ambiente para las simulaciones.
            $table->foreignId('servicio_id')->nullable()->change();
            $table->foreignId('ambiente_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('simulacions', function (Blueprint $table) {
            $table->dropColumn(['nivel', 'imagen', 'duracion', 'participantes', 'estado', 'objetivo']);
        });
    }
};
