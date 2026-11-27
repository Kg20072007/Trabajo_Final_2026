<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Simulacion;

class SimulacionController extends Controller
{
    public function index()
    {
        $simulacions = Simulacion::with(['servicio', 'ambiente'])->get();
        return response()->json($simulacions);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'nivel' => 'nullable|string|max:255',
            'imagen' => 'nullable|string|max:500',
            'duracion' => 'nullable|string|max:255',
            'participantes' => 'nullable|string|max:255',
            'estado' => 'nullable|in:Disponible,No disponible',
            'descripcion' => 'nullable|string',
            'objetivo' => 'nullable|string',
            'servicio_id' => 'nullable|exists:servicios,id',
            'ambiente_id' => 'nullable|exists:ambientes,id',
        ]);

        $simulacion = Simulacion::create($data);
        return response()->json($simulacion, 201);
    }

    public function show(int $id)
    {
        $simulacion = Simulacion::included()->findOrFail($id);
        return response()->json($simulacion);
    }

    public function update(Request $request, Simulacion $simulacion)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'nivel' => 'nullable|string|max:255',
            'imagen' => 'nullable|string|max:500',
            'duracion' => 'nullable|string|max:255',
            'participantes' => 'nullable|string|max:255',
            'estado' => 'nullable|in:Disponible,No disponible',
            'descripcion' => 'nullable|string',
            'objetivo' => 'nullable|string',
            'servicio_id' => 'nullable|exists:servicios,id',
            'ambiente_id' => 'nullable|exists:ambientes,id',
        ]);

        $simulacion->update($data);
        return response()->json($simulacion);
    }

    public function destroy(Simulacion $simulacion)
    {
        $simulacion->delete();
        return response()->json(['message' => 'Simulación eliminada correctamente.']);
    }
}
