<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Role;
use App\Models\Reporte;
use App\Models\Prestamo;

class Usser extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable; 

    protected $table = 'ussers';


    protected $fillable = [
        'nombre',
        'apellido',
        'documento',
        'correo',
        'telefono',
        'usuario',
        'password',
        'estado',
        'role_id',

        'especialidad',
        'profesion',
        'experiencia',

        'ficha',
        'programa',
        'trimestre',
        'email_verified_at',
        'codigo_otp',
        'otp_expires_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'otp_expires_at' => 'datetime',
    ];

    protected $allowIncluded = ['role', 'reportes', 'prestamos'];

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    // Usuario tiene muchos reportes
    public function reportes()
    {
        return $this->hasMany(Reporte::class, 'usser_id');
    }

    // Usuario tiene muchos préstamos de equipos
    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'usser_id');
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