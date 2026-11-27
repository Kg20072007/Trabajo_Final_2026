<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('insumos', function (Blueprint $table) {
            $table->string('categoria')->nullable()->after('nombre');
            $table->string('codigo_barras')->nullable()->unique()->after('categoria');
            $table->integer('stock_minimo')->default(0)->after('cantidad');
            $table->string('lote')->nullable()->after('stock_minimo');
            $table->date('fecha_vencimiento')->nullable()->after('lote');
            $table->string('ubicacion')->nullable()->after('fecha_vencimiento');

            // React no siempre vincula insumos a un ambiente.
            $table->foreignId('ambiente_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('insumos', function (Blueprint $table) {
            $table->dropUnique(['codigo_barras']);
            $table->dropColumn([
                'categoria',
                'codigo_barras',
                'stock_minimo',
                'lote',
                'fecha_vencimiento',
                'ubicacion',
            ]);
        });
    }
};
