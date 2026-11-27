<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cronogramas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usser_id')->constrained('ussers')->onDelete('cascade');
            $table->foreignId('ambiente_id')->constrained('ambientes')->onDelete('cascade');
            $table->foreignId('simulacion_id')->nullable()->constrained('simulacions')->onDelete('set null');
            
            $table->dateTime('fecha_inicio');
            $table->dateTime('fecha_fin');
            $table->text('observaciones')->nullable();

            $table->enum('estado', ['pendiente', 'reservado', 'cancelado'])->default('pendiente');
            
            $table->string('codigo_otp', 6)->nullable();
            $table->timestamp('otp_expires_at')->nullable();
            $table->enum('canal_confirmacion', ['correo', 'telefono'])->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cronogramas');
    }
};