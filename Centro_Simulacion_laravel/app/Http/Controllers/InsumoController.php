<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Insumo;

class InsumoController extends Controller
{
    public function index()
    {
        $insumos = Insumo::included()->get();
        return response()->json($insumos);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'categoria' => 'nullable|string|max:255',
            'codigo_barras' => 'nullable|string|max:255|unique:insumos,codigo_barras',
            'cantidad' => 'required|integer|min:0',
            'stock_minimo' => 'nullable|integer|min:0',
            'lote' => 'nullable|string|max:255',
            'fecha_vencimiento' => 'nullable|date',
            'ubicacion' => 'nullable|string|max:255',
            'ambiente_id' => 'nullable|exists:ambientes,id',
        ]);

        $insumo = Insumo::create($data);
        return response()->json($insumo, 201);
    }

    public function show(int $id)
    {
        $insumo = Insumo::included()->findOrFail($id);
        return response()->json($insumo);
    }

    public function update(Request $request, Insumo $insumo)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'categoria' => 'nullable|string|max:255',
            'codigo_barras' => 'nullable|string|max:255|unique:insumos,codigo_barras,' . $insumo->id,
            'cantidad' => 'required|integer|min:0',
            'stock_minimo' => 'nullable|integer|min:0',
            'lote' => 'nullable|string|max:255',
            'fecha_vencimiento' => 'nullable|date',
            'ubicacion' => 'nullable|string|max:255',
            'ambiente_id' => 'nullable|exists:ambientes,id',
        ]);

        $insumo->update($data);
        return response()->json($insumo);
    }

    public function destroy(Insumo $insumo)
    {
        $insumo->delete();
        return response()->json(['message' => 'Insumo eliminado correctamente.']);
    }
}
