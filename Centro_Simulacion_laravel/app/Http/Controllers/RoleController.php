<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::included()->get();
        return response()->json($roles);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre_rol' => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:255',
        ]);

        $role = Role::create($data);
        return response()->json($role, 201);
    }

    public function show(int $id)
    {
        $role = Role::included()->findOrFail($id);
        return response()->json($role);
    }

    public function update(Request $request, Role $role)
    {
        $data = $request->validate([
            'nombre_rol' => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:255',
        ]);

        $role->update($data);
        return response()->json($role);
    }

    public function destroy(Role $role)
    {
        $role->delete();
        return response()->json(['message' => 'Rol eliminado correctamente.']);
    }
}
