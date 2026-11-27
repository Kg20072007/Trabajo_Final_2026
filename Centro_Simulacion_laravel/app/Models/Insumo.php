<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Simulacion;
use App\Models\Ambiente;
use App\Models\MovimientoInventario;

class Insumo extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'categoria',
        'codigo_barras',
        'cantidad',
        'stock_minimo',
        'lote',
        'fecha_vencimiento',
        'ubicacion',
        'ambiente_id',
    ];

    protected $casts = [
        'cantidad' => 'integer',
        'stock_minimo' => 'integer',
        'fecha_vencimiento' => 'date',
    ];

    protected $allowIncluded = ['ambiente', 'simulaciones', 'movimientos'];

    public function ambiente()
    {
        return $this->belongsTo(Ambiente::class, 'ambiente_id');
    }

    public function simulaciones()
    {
        return $this->belongsToMany(Simulacion::class, 'simulacion_insumo');
    }

    public function movimientos()
    {
        return $this->hasMany(MovimientoInventario::class, 'insumo_id');
    }

    public function scopeIncluded(Builder $query)
    {
        if (empty($this->allowIncluded) || empty(request('included'))) {
            return;
        }
        $relations = explode(',', request('included'));

        $allowIncluded = collect($this->allowIncluded);

        foreach ($relations as $key => $relationship) {
            if (!$allowIncluded->contains($relationship)) {
                unset($relations[$key]);
            }
        }

        $query->with($relations);
    }
}
