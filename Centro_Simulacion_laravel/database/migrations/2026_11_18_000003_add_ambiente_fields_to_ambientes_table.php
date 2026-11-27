<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ambientes', function (Blueprint $table) {
            $table->integer('capacidad')->default(0)->after('ubicacion');
            $table->enum('estado', ['Disponible', 'En uso', 'Mantenimiento'])->default('Disponible')->after('capacidad');
            $table->text('descripcion')->nullable()->after('estado');
            $table->string('imagen')->nullable()->after('descripcion');
        });
    }

    public function down(): void
    {
        Schema::table('ambientes', function (Blueprint $table) {
            $table->dropColumn(['capacidad', 'estado', 'descripcion', 'imagen']);
        });
    }
};
