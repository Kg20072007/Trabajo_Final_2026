<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reporte;

class ReporteController extends Controller
{
    public function index()
    {
        $reportes = Reporte::included()->get();
        return response()->json($reportes);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'descripcion' => 'required|string',
            'usser_id' => 'required|exists:ussers,id',
            'simulacion_id' => 'nullable|exists:simulacions,id',
        ]);

        $reporte = Reporte::create($data);
        return response()->json($reporte, 201);
    }

    public function show(int $id)
    {
        $reporte = Reporte::included()->findOrFail($id);
        return response()->json($reporte);
    }

    public function update(Request $request, Reporte $reporte)
    {
        $data = $request->validate([
            'descripcion' => 'required|string',
            'usser_id' => 'required|exists:ussers,id',
            'simulacion_id' => 'nullable|exists:simulacions,id',
        ]);

        $reporte->update($data);
        return response()->json($reporte);
    }

    public function destroy(Reporte $reporte)
    {
        $reporte->delete();
        return response()->json(['message' => 'Reporte eliminado correctamente.']);
    }
}
