<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Insumo;
use App\Models\Usser;

class MovimientoInventario extends Model
{
    use HasFactory;

    protected $table = 'movimientos_inventario';

    protected $fillable = [
        'insumo_id',
        'usser_id',
        'insumo',
        'tipo',
        'cantidad',
        'fecha',
        'hora',
        'mes',
        'ficha',
        'programa',
        'codigo_barras',
        'lote',
        'fecha_vencimiento',
        'ubicacion',
    ];

    protected $casts = [
        'fecha' => 'date',
        'fecha_vencimiento' => 'date',
        'cantidad' => 'integer',
    ];

    public function insumo()
    {
        return $this->belongsTo(Insumo::class, 'insumo_id');
    }

    public function usser()
    {
        return $this->belongsTo(Usser::class, 'usser_id');
    }
}
