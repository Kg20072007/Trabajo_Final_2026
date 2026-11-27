<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipos', function (Blueprint $table) {
            $table->string('placa')->nullable()->unique()->after('nombre');
            $table->decimal('precio', 12, 2)->nullable()->after('placa');
            $table->enum('estado', ['disponible', 'prestado'])->default('disponible')->after('precio');
            $table->string('categoria')->nullable()->after('estado');
            $table->string('serial')->nullable()->change();
            $table->foreignId('ambiente_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('equipos', function (Blueprint $table) {
            $table->dropUnique(['placa']);
            $table->dropColumn(['placa', 'precio', 'estado', 'categoria']);
        });
    }
};
