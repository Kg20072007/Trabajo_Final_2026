<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Usser;
use App\Models\PrestamoEquipo;

class Prestamo extends Model
{
    use HasFactory;

    protected $table = 'prestamos';

    protected $fillable = [
        'usser_id',
        'municipio',
        'instructor',
        'ficha',
        'programa',
        'fecha_salida',
        'fecha_devolucion',
        'dias_prestamo',
        'estado',
    ];

    protected $casts = [
        'fecha_salida' => 'date',
        'fecha_devolucion' => 'date',
        'dias_prestamo' => 'integer',
    ];

    protected $allowIncluded = ['usser', 'equipos'];

    public function usser()
    {
        return $this->belongsTo(Usser::class, 'usser_id');
    }

    public function equipos()
    {
        return $this->hasMany(PrestamoEquipo::class, 'prestamo_id');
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
