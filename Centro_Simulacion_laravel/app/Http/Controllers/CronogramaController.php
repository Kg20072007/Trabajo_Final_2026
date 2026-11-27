<?php

namespace App\Http\Controllers;

use App\Mail\OtpCronogramaMail;
use App\Models\Ambiente;
use App\Models\Cronograma;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class CronogramaController extends Controller
{
    public function index()
    {
        $cronogramas = Cronograma::with(['usser', 'ambiente', 'simulacion'])
            ->orderByDesc('id')
            ->get();
        return response()->json($cronogramas);
    }

    public function store(Request $request)
    {
        // Acepta dos formas de entrada:
        //  - ambiente_id + fecha_inicio + fecha_fin (backend estándar)
        //  - ambiente (nombre) + fecha + hora + hora_fin (React)
        $data = $request->validate([
            'ambiente_id' => 'nullable|exists:ambientes,id',
            'ambiente' => 'nullable|string|max:255',
            'simulacion_id' => 'nullable|exists:simulacions,id',
            'instructor' => 'nullable|string|max:255',
            'ficha' => 'nullable|string|max:255',
            'programa' => 'nullable|string|max:255',
            'fecha' => 'nullable|date',
            'hora' => 'nullable|string|max:5',
            'hora_fin' => 'nullable|string|max:5',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date',
            'observaciones' => 'nullable|string',
            'canal' => 'nullable|in:correo,telefono',
        ]);

        // Resolver ambiente_id desde el nombre si se envió.
        $ambienteId = $data['ambiente_id'] ?? null;
        if (!$ambienteId && !empty($data['ambiente'])) {
            $ambiente = Ambiente::where('nombre', $data['ambiente'])->first();
            if ($ambiente) {
                $ambienteId = $ambiente->id;
            }
        }

        if (!$ambienteId) {
            return response()->json(['message' => 'Debe indicar un ambiente válido.'], 422);
        }

        // Resolver fechas (fecha_inicio/fecha_fin o fecha + hora).
        $fechaInicio = $data['fecha_inicio'] ?? null;
        $fechaFin = $data['fecha_fin'] ?? null;

        if (!$fechaInicio && !empty($data['fecha'])) {
            $hora = !empty($data['hora']) ? $data['hora'] : '08:00';
            $horaFin = !empty($data['hora_fin']) ? $data['hora_fin'] : '09:00';
            $fechaInicio = $data['fecha'] . ' ' . $hora . ':00';
            $fechaFin = $data['fecha'] . ' ' . $horaFin . ':00';
        }

        if (!$fechaInicio || !$fechaFin) {
            return response()->json(['message' => 'Debe indicar las fechas de inicio y fin.'], 422);
        }

        // ─── Validación de disponibilidad (horario ocupado) ──────
        $ocupado = Cronograma::where('ambiente_id', $ambienteId)
            ->whereIn('estado', ['pendiente', 'aprobado'])
            ->where(function ($q) use ($fechaInicio, $fechaFin) {
                $q->where(function ($q2) use ($fechaInicio, $fechaFin) {
                    $q2->where('fecha_inicio', '<', $fechaFin)
                       ->where('fecha_fin', '>', $fechaInicio);
                });
            })
            ->exists();

        if ($ocupado) {
            return response()->json([
                'message' => 'No disponible: el ambiente ya tiene una reserva en ese horario.',
            ], 422);
        }

        // La reserva se crea en estado "pendiente" hasta que un administrador la apruebe.
        $cronograma = Cronograma::create([
            'usser_id' => auth('sanctum')->id(),
            'ambiente_id' => $ambienteId,
            'simulacion_id' => $data['simulacion_id'] ?? null,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'observaciones' => $data['observaciones'] ?? null,
            'estado' => 'pendiente',
            'codigo_otp' => null,
            'otp_expires_at' => null,
            'canal_confirmacion' => $data['canal'] ?? null,
        ]);

        return response()->json([
            'message' => 'Reserva solicitada. Quedará pendiente hasta que el administrador la apruebe.',
            'cronograma' => $cronograma->load(['usser', 'ambiente', 'simulacion']),
        ], 201);
    }

    /**
     * Aprueba una reserva (Administrador o Instructor).
     */
    public function aprobar(int $id)
    {
        $this->verificarPermiso();

        return $this->cambiarEstado($id, 'aprobado');
    }

    /**
     * Cancela una reserva (Administrador o Instructor).
     */
    public function cancelar(int $id)
    {
        $this->verificarPermiso();

        return $this->cambiarEstado($id, 'cancelado');
    }

    public function show(int $id)
    {
        $cronograma = Cronograma::with(['usser', 'ambiente', 'simulacion'])->findOrFail($id);
        return response()->json($cronograma);
    }

    public function update(Request $request, Cronograma $cronograma)
    {
        $data = $request->validate([
            'ambiente_id' => 'nullable|exists:ambientes,id',
            'simulacion_id' => 'nullable|exists:simulacions,id',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date',
            'observaciones' => 'nullable|string',
            'estado' => 'nullable|in:pendiente,aprobado,cancelado',
        ]);

        $cronograma->update($data);
        return response()->json($cronograma);
    }

    public function destroy(int $id)
    {
        $cronograma = Cronograma::findOrFail($id);
        $cronograma->delete();
        return response()->json(['message' => 'Agendamiento eliminado correctamente.']);
    }

    /**
     * Verifica que el usuario tenga rol de administrador (único que aprueba).
     */
    private function verificarPermiso(): void
    {
        $user = auth('sanctum')->user();

        if (!$user) {
            abort(401, 'Debes iniciar sesión para realizar esta acción.');
        }

        // Consultamos el rol directamente para evitar fallos de lazy-loading.
        $nombreRol = \App\Models\Role::where('id', $user->role_id)->value('nombre_rol');
        $rol = strtolower((string) $nombreRol);

        if (!str_contains($rol, 'admin')) {
            abort(403, 'Solo los administradores pueden aprobar o cancelar reservas.');
        }
    }

    /**
     * Cambia el estado de un cronograma y devuelve un error claro si falla.
     */
    private function cambiarEstado(int $id, string $estado): \Illuminate\Http\JsonResponse
    {
        $cronograma = Cronograma::findOrFail($id);

        try {
            $cronograma->update(['estado' => $estado]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'No se pudo cambiar el estado: ' . $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'message' => $estado === 'aprobado' ? 'Reserva aprobada correctamente.' : 'Reserva cancelada.',
            'cronograma' => $cronograma,
        ]);
    }
}
