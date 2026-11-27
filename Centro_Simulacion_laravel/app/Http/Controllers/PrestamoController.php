<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Prestamo;
use App\Models\PrestamoEquipo;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    public function index()
    {
        $prestamos = Prestamo::with(['usser', 'equipos'])->orderByDesc('id')->get();
        return response()->json($prestamos);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'municipio' => 'nullable|string|max:255',
            'instructor' => 'required|string|max:255',
            'ficha' => 'nullable|string|max:255',
            'programa' => 'nullable|string|max:255',
            'fecha_salida' => 'required|date',
            'fecha_devolucion' => 'required|date',
            'equipos' => 'required|array|min:1',
            'equipos.*.nombre' => 'required|string|max:255',
            'equipos.*.placa' => 'required|string|max:255',
            'equipos.*.precio' => 'nullable|numeric|min:0',
        ]);

        // ─── Validación de disponibilidad de equipos ─────────────
        $placas = collect($data['equipos'])->pluck('placa')->map(fn ($p) => strtoupper($p));

        $noDisponible = PrestamoEquipo::whereHas('prestamo', function ($q) {
            $q->whereIn('estado', ['Pendiente', 'Aprobado']);
        })->whereIn('placa', $placas)->first();

        if ($noDisponible) {
            return response()->json([
                'message' => "No disponible: el equipo con placa {$noDisponible->placa} ya se encuentra en un préstamo.",
            ], 422);
        }

        $inicio = new \DateTime($data['fecha_salida']);
        $fin = new \DateTime($data['fecha_devolucion']);
        $dias = max(1, (int) $inicio->diff($fin)->format('%a'));

        // El préstamo queda "Pendiente" hasta que un administrador lo apruebe.
        $prestamo = Prestamo::create([
            'usser_id' => auth('sanctum')->id(),
            'municipio' => $data['municipio'] ?? null,
            'instructor' => $data['instructor'],
            'ficha' => $data['ficha'] ?? null,
            'programa' => $data['programa'] ?? null,
            'fecha_salida' => $data['fecha_salida'],
            'fecha_devolucion' => $data['fecha_devolucion'],
            'dias_prestamo' => $dias,
            'estado' => 'Pendiente',
        ]);

        foreach ($data['equipos'] as $equipo) {
            PrestamoEquipo::create([
                'prestamo_id' => $prestamo->id,
                'nombre' => $equipo['nombre'],
                'placa' => $equipo['placa'],
                'precio' => $equipo['precio'] ?? 0,
                'estado' => 'Prestado',
            ]);
        }

        return response()->json($prestamo->load('equipos'), 201);
    }

    /**
     * Aprueba un préstamo (Administrador o Instructor).
     */
    public function aprobar(int $id)
    {
        $this->verificarPermiso();

        $prestamo = Prestamo::with('equipos')->findOrFail($id);

        // Marcar los equipos como prestados.
        foreach ($prestamo->equipos as $equipo) {
            $equipo->update(['estado' => 'Prestado']);

            // Sincroniza el estado del equipo registrado (por placa).
            Equipo::where('placa', $equipo->placa)->update(['estado' => 'prestado']);
        }

        $prestamo->update(['estado' => 'Aprobado']);

        return response()->json([
            'message' => 'Préstamo aprobado correctamente.',
            'prestamo' => $prestamo->load('equipos'),
        ]);
    }

    /**
     * Cancela un préstamo (Administrador o Instructor).
     */
    public function cancelar(int $id)
    {
        $this->verificarPermiso();

        $prestamo = Prestamo::findOrFail($id);
        $prestamo->update(['estado' => 'Cancelado']);

        return response()->json([
            'message' => 'Préstamo cancelado.',
            'prestamo' => $prestamo,
        ]);
    }

    public function show(int $id)
    {
        $prestamo = Prestamo::with(['usser', 'equipos'])->findOrFail($id);
        return response()->json($prestamo);
    }

    public function update(Request $request, Prestamo $prestamo)
    {
        $data = $request->validate([
            'municipio' => 'nullable|string|max:255',
            'instructor' => 'nullable|string|max:255',
            'ficha' => 'nullable|string|max:255',
            'programa' => 'nullable|string|max:255',
            'fecha_salida' => 'nullable|date',
            'fecha_devolucion' => 'nullable|date',
            'estado' => 'nullable|in:Pendiente,Aprobado,Cancelado,Finalizado',
        ]);

        $prestamo->update($data);
        return response()->json($prestamo->load('equipos'));
    }

    /**
     * Registra la devolución de un equipo específico del préstamo.
     */
    public function devolverEquipo(Request $request, int $prestamoId, int $equipoId)
    {
        $equipo = PrestamoEquipo::where('id', $equipoId)
            ->where('prestamo_id', $prestamoId)
            ->firstOrFail();

        $equipo->update([
            'estado' => 'Disponible',
            'fecha_real_devolucion' => now()->toDateString(),
        ]);

        // Devolver también el equipo registrado.
        Equipo::where('placa', $equipo->placa)->update(['estado' => 'disponible']);

        $prestamo = Prestamo::with('equipos')->find($equipo->prestamo_id);
        $quedanPrestados = $prestamo->equipos->contains('estado', 'Prestado');

        if (!$quedanPrestados) {
            $prestamo->update(['estado' => 'Finalizado']);
        }

        return response()->json($prestamo->load('equipos'));
    }

    public function destroy(Prestamo $prestamo)
    {
        $prestamo->delete();
        return response()->json(['message' => 'Préstamo eliminado correctamente.']);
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

        $rol = strtolower((string) ($user->role?->nombre_rol ?? ''));

        if (!str_contains($rol, 'admin')) {
            abort(403, 'Solo los administradores pueden aprobar o cancelar préstamos.');
        }
    }
}
