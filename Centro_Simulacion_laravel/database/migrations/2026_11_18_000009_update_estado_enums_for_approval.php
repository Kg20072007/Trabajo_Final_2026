<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ajusta los estados de cronogramas y préstamos para soportar
     * el flujo de aprobación por parte del administrador.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE cronogramas MODIFY estado ENUM('pendiente','aprobado','cancelado') NOT NULL DEFAULT 'pendiente'");
        DB::statement("ALTER TABLE prestamos MODIFY estado ENUM('Pendiente','Aprobado','Cancelado','Finalizado') NOT NULL DEFAULT 'Pendiente'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE cronogramas MODIFY estado ENUM('pendiente','reservado','cancelado') NOT NULL DEFAULT 'pendiente'");
        DB::statement("ALTER TABLE prestamos MODIFY estado ENUM('Prestado','Finalizado') NOT NULL DEFAULT 'Prestado'");
    }
};
