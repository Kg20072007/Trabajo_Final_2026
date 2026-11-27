<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usser;
use App\Models\Role;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;

class UsserController extends Controller
{
    public function index()
    {
        $ussers = Usser::with(['role', 'reportes'])->get();

        return response()->json($ussers);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'nullable|string|max:255',
            'documento' => 'required|string|max:255|unique:ussers,documento',
            'correo' => 'required|string|email|max:255|unique:ussers,correo',
            'telefono' => 'nullable|string|max:255',
            'usuario' => 'nullable|string|max:255|unique:ussers,usuario',
            'password' => 'required|string|min:6',

            'estado' => 'nullable|in:Activo,Inactivo',
            'role_id' => 'nullable|exists:roles,id',
            'rol' => 'nullable|string|max:255',

            'especialidad' => 'nullable|string|max:255',
            'profesion' => 'nullable|string|max:255',
            'experiencia' => 'nullable|integer',

            'ficha' => 'nullable|string|max:255',
            'programa' => 'nullable|string|max:255',
            'trimestre' => 'nullable|integer',
        ]);

        $roleId = $this->resolverRoleId($request);

        $requestedRole = Role::find($roleId);

        if ($requestedRole && stripos($requestedRole->nombre_rol, 'admin') !== false) {
            $adminCount = Usser::whereHas('role', function ($query) {
                $query->where('nombre_rol', 'like', '%admin%');
            })->count();

            if ($adminCount >= 2) {
                return response()->json([
                    'message' => 'Límite alcanzado: El sistema solo permite un maximo de 2 administradores.'
                ], 422);
            }
        }

        $usser = Usser::create([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido ?? '',
            'documento' => $request->documento,
            'correo' => $request->correo,
            'telefono' => $request->telefono ?? '',
            'usuario' => $request->usuario ?? explode('@', $request->correo)[0],
            'password' => Hash::make($request->password),
            'estado' => $request->estado ?? 'Activo',
            'role_id' => $roleId,
            'especialidad' => $request->especialidad,
            'profesion' => $request->profesion,
            'experiencia' => $request->experiencia,
            'ficha' => $request->ficha,
            'programa' => $request->programa,
            'trimestre' => $request->trimestre,
            'email_verified_at' => now(),
        ]);

        $token = $usser->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Usuario registrado con éxito.',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $usser,
        ], 201);
    }

    /**
     * Resuelve el role_id desde 'role_id' o desde el nombre 'rol'.
     */
    private function resolverRoleId(Request $request): int
    {
        if ($request->filled('role_id')) {
            return (int) $request->role_id;
        }

        $nombreRol = $request->input('rol', 'Aprendiz');
        $role = Role::where('nombre_rol', $nombreRol)->first();

        if (!$role) {
            $role = Role::where('nombre_rol', 'like', '%' . $nombreRol . '%')->first();
        }

        if (!$role) {
            $role = Role::firstOrCreate(['nombre_rol' => 'Aprendiz'], ['descripcion' => 'Participa en las prácticas']);
        }

        return $role->id;
    }

    public function show(int $id)
    {
        $usser = Usser::with(['role', 'reportes'])
            ->included()
            ->findOrFail($id);

        return response()->json($usser);
    }

    public function update(Request $request, Usser $usser)
    {
        $request->validate([
            'nombre' => 'nullable|string|max:255',
            'apellido' => 'nullable|string|max:255',

            'documento' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('ussers', 'documento')->ignore($usser->id),
            ],

            'correo' => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('ussers', 'correo')->ignore($usser->id),
            ],

            'telefono' => 'nullable|string|max:255',

            'usuario' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('ussers', 'usuario')->ignore($usser->id),
            ],

            'password' => 'nullable|string|min:6',

            'estado' => 'nullable|in:Activo,Inactivo',
            'role_id' => 'nullable|exists:roles,id',
            'rol' => 'nullable|string|max:255',

            'especialidad' => 'nullable|string|max:255',
            'profesion' => 'nullable|string|max:255',
            'experiencia' => 'nullable|integer',

            'ficha' => 'nullable|string|max:255',
            'programa' => 'nullable|string|max:255',
            'trimestre' => 'nullable|integer',
        ]);

        if ($request->filled('role_id') && $request->role_id != $usser->role_id) {
            $requestedRole = Role::find($request->role_id);

            if ($requestedRole && stripos($requestedRole->nombre_rol, 'admin') !== false) {
                $adminCount = Usser::whereHas('role', function ($query) {
                    $query->where('nombre_rol', 'like', '%admin%');
                })->count();

                if ($adminCount >= 2) {
                    return response()->json([
                        'message' => 'No se puede asignar este rol. El sistema ya cuenta con 2 administradores.'
                    ], 422);
                }
            }
        }

        $data = $request->except(['password', 'rol']);

        if ($request->filled('rol')) {
            $data['role_id'] = $this->resolverRoleId($request);
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $usser->update($data);

        return response()->json($usser);
    }

    public function destroy(Usser $usser)
    {
        $usser->delete();

        return response()->json($usser);
    }

    public function login(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'password' => 'required',
        ]);

        $usser = Usser::with('role')->where('correo', $request->correo)->first();

        if (! $usser || ! Hash::check($request->password, $usser->password)) {
            throw ValidationException::withMessages([
                'correo' => ['Las credenciales proporcionadas son incorrectas.'],
            ]);
        }

        $token = $usser->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => '¡Inicio de sesión exitoso!',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $usser
        ]);
    }

    public function verifyEmail(Request $request, int $id, string $hash)
    {
        $usser = Usser::findOrFail($id);

        if (! hash_equals((string) $hash, sha1($usser->correo))) {
            return response()->json(['message' => 'Enlace de verificación inválido.'], 400);
        }

        if ($usser->hasVerifiedEmail()) {
            return response()->json(['message' => 'El correo ya ha sido verificado.'], 200);
        }

        $usser->markEmailAsVerified();

        return response()->json(['message' => '¡Correo verificado correctamente! Ya puedes iniciar sesión.'], 200);
    }
}