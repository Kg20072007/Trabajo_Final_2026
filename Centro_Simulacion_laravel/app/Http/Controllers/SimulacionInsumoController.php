<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Simulacion;

class SimulacionInsumoController extends Controller
{
    public function store(Request $request, Simulacion $simulacion)
    {
        $request->validate([
            'insumo_id' => 'required|exists:insumos,id',
        ]);

        $simulacion->insumos()->attach($request->insumo_id);

        return response()->json([
            'message' => 'Insumo asociado correctamente'
        ]);
    }

    public function destroy(Simulacion $simulacion, int $insumo)
    {
        $simulacion->insumos()->detach($insumo);

        return response()->json([
            'message' => 'Insumo desasociado correctamente'
        ]);
    }
}