<?php

namespace App\Http\Controllers;

use App\Models\MovimientoInventario;
use Illuminate\Http\Request;

class MovimientoInventarioController extends Controller
{
    public function index()
    {
        $movimientos = MovimientoInventario::with(['insumo', 'usser'])->orderByDesc('id')->get();
        return response()->json($movimientos);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'insumo_id' => 'nullable|exists:insumos,id',
            'insumo' => 'required|string|max:255',
            'tipo' => 'required|in:Entrada,Salida',
            'cantidad' => 'required|integer|min:0',
            'fecha' => 'nullable|date',
            'hora' => 'nullable|string|max:255',
            'mes' => 'nullable|string|max:255',
            'ficha' => 'nullable|string|max:255',
            'programa' => 'nullable|string|max:255',
            'codigo_barras' => 'nullable|string|max:255',
            'lote' => 'nullable|string|max:255',
            'fecha_vencimiento' => 'nullable|date',
            'ubicacion' => 'nullable|string|max:255',
        ]);

        $movimiento = MovimientoInventario::create(array_merge($data, [
            'usser_id' => auth('sanctum')->id(),
        ]));

        return response()->json($movimiento, 201);
    }

    public function show(int $id)
    {
        $movimiento = MovimientoInventario::with(['insumo', 'usser'])->findOrFail($id);
        return response()->json($movimiento);
    }

    public function destroy(MovimientoInventario $movimiento)
    {
        $movimiento->delete();
        return response()->json(['message' => 'Movimiento eliminado correctamente.']);
    }
}
