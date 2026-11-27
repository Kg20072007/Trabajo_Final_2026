<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Usser;
use App\Models\Ambiente;
use App\Models\Simulacion;

class Cronograma extends Model
{
    use HasFactory;

    protected $table = 'cronogramas';

    protected $fillable = [
        'usser_id',
        'ambiente_id',
        'simulacion_id',
        'fecha_inicio',
        'fecha_fin',
        'observaciones',
        'estado',
        'codigo_otp',
        'otp_expires_at',
        'canal_confirmacion',
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
        'otp_expires_at' => 'datetime',
    ];

    protected $allowIncluded = ['usser', 'ambiente', 'simulacion'];

    public function usser()
    {
        return $this->belongsTo(Usser::class, 'usser_id');
    }

    public function ambiente()
    {
        return $this->belongsTo(Ambiente::class, 'ambiente_id');
    }

    public function simulacion()
    {
        return $this->belongsTo(Simulacion::class, 'simulacion_id');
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
