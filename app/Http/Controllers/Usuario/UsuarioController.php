<?php

namespace App\Http\Controllers\Usuario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Rol;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    /**
     * Mostrar la lista de usuarios.
     */
    public function index()
    {
        $usuarios = User::with('rol')
            ->orderBy('id', 'asc')
            ->get();

        return view('usuarios.table', compact('usuarios'));
    }

    /**
     * Mostrar formulario de creación de usuario.
     */
    public function create()
    {
        $roles = Rol::orderBy('nombre_rol')->get(['id_rol', 'nombre_rol']);
        return view('usuarios.create', compact('roles'));
    }

    /**
     * Guardar un nuevo usuario.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellidos' => 'nullable|string|max:100',
            'email' => 'required|email|unique:users,email', // ✅ corregido
            'password' => 'required|string|min:6',
            'telefono' => 'nullable|string|max:20',
            'tipo_documento' => 'nullable|string|max:20',
            'numero_identificacion' => 'nullable|string|max:50',
            'genero' => 'nullable|string|max:20',
            'id_rol' => 'nullable|integer|exists:rol,id_rol',
        ]);

        User::create([
            'nombre' => $request->nombre,
            'apellidos' => $request->apellidos,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'telefono' => $request->telefono,
            'tipo_documento' => $request->tipo_documento,
            'numero_identificacion' => $request->numero_identificacion,
            'genero' => $request->genero,
            'id_rol' => $request->id_rol,
        ]);

        return redirect()->route('usuarios.index')->with('ok', 'Usuario creado correctamente.');
    }

    /**
     * Mostrar detalles de un usuario.
     */
    public function show(User $usuario)
    {
        return view('usuarios.show', compact('usuario'));
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit(User $usuario)
    {
        $roles = Rol::orderBy('nombre_rol')->get(['id_rol', 'nombre_rol']);
        return view('usuarios.edit', compact('usuario', 'roles'));
    }

    /**
     * Actualizar usuario.
     */
    public function update(Request $request, User $usuario)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellidos' => 'nullable|string|max:100',
            'email' => 'required|email|unique:users,email,' . $usuario->id, // ✅ corregido
            'telefono' => 'nullable|string|max:20',
            'tipo_documento' => 'nullable|string|max:20',
            'numero_identificacion' => 'nullable|string|max:50',
            'genero' => 'nullable|string|max:20',
            'id_rol' => 'nullable|integer|exists:rol,id_rol',
        ]);

        $usuario->update($request->only([
            'nombre',
            'apellidos',
            'email',
            'telefono',
            'tipo_documento',
            'numero_identificacion',
            'genero',
            'id_rol',
        ]));

        return redirect()->route('usuarios.index')->with('ok', 'Usuario actualizado exitosamente.');
    }

    /**
     * Eliminar usuario.
     */
    public function destroy(User $usuario)
    {
        try {
            $usuario->delete();
            return back()->with('ok', 'Usuario eliminado correctamente.');
        } catch (\Throwable $e) {
            return back()->withErrors('No se puede eliminar: tiene registros relacionados.');
        }
    }
}
