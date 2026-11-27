<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipo;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = Equipo::included()->get();
        return response()->json($equipos);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'placa' => 'nullable|string|max:255|unique:equipos,placa',
            'precio' => 'nullable|numeric|min:0',
            'estado' => 'nullable|in:disponible,prestado',
            'categoria' => 'nullable|string|max:255',
            'serial' => 'nullable|string|max:255',
            'ambiente_id' => 'nullable|exists:ambientes,id',
        ]);

        $equipo = Equipo::create($data);
        return response()->json($equipo, 201);
    }

    public function show(int $id)
    {
        $equipo = Equipo::included()->findOrFail($id);
        return response()->json($equipo);
    }

    public function update(Request $request, Equipo $equipo)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'placa' => 'nullable|string|max:255|unique:equipos,placa,' . $equipo->id,
            'precio' => 'nullable|numeric|min:0',
            'estado' => 'nullable|in:disponible,prestado',
            'categoria' => 'nullable|string|max:255',
            'serial' => 'nullable|string|max:255',
            'ambiente_id' => 'nullable|exists:ambientes,id',
        ]);

        $equipo->update($data);
        return response()->json($equipo);
    }

    public function destroy(Equipo $equipo)
    {
        $equipo->delete();
        return response()->json(['message' => 'Equipo eliminado correctamente.']);
    }
}
