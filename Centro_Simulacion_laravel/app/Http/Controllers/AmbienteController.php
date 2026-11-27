<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ambiente;

class AmbienteController extends Controller
{
    public function index()
    {
        $ambientes = Ambiente::included()->get();
        return response()->json($ambientes);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255|unique:ambientes,nombre',
            'ubicacion' => 'required|string|max:255',
            'capacidad' => 'nullable|integer|min:0',
            'estado' => 'nullable|in:Disponible,En uso,Mantenimiento',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|string|max:500',
        ]);

        $ambiente = Ambiente::create($data);
        return response()->json($ambiente, 201);
    }

    public function show(int $id)
    {
        $ambiente = Ambiente::included()->findOrFail($id);
        return response()->json($ambiente);
    }

    public function update(Request $request, Ambiente $ambiente)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255|unique:ambientes,nombre,' . $ambiente->id,
            'ubicacion' => 'required|string|max:255',
            'capacidad' => 'nullable|integer|min:0',
            'estado' => 'nullable|in:Disponible,En uso,Mantenimiento',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|string|max:500',
        ]);

        $ambiente->update($data);
        return response()->json($ambiente);
    }

    public function destroy(Ambiente $ambiente)
    {
        $ambiente->delete();
        return response()->json(['message' => 'Ambiente eliminado correctamente.']);
    }
}
