<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Prestamo;
use App\Models\Equipo;

class PrestamoEquipo extends Model
{
    use HasFactory;

    protected $table = 'prestamo_equipo';

    protected $fillable = [
        'prestamo_id',
        'equipo_id',
        'nombre',
        'placa',
        'precio',
        'estado',
        'fecha_real_devolucion',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'fecha_real_devolucion' => 'date',
    ];

    public function prestamo()
    {
        return $this->belongsTo(Prestamo::class, 'prestamo_id');
    }

    public function equipo()
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }
}
