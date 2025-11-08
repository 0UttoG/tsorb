<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /**
     * Muestra el formulario para crear un nuevo usuario.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Guarda un nuevo usuario en la base de datos.
     * LÓGICA ACTUALIZADA: Se añade 'role' => 'standard' al crear.
     */
    public function store(Request $request)
    {
        // 1. Validar los datos (incluyendo contraseña confirmada)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. Crear el usuario
        // Asumimos que el rol por defecto es 'user', lo cual se debe
        // configurar en la migración o el modelo.
        // Si no, lo añadimos aquí: 'role' => 'user'
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'standard' // <-- CORRECCIÓN: Añadido para que los nuevos usuarios sean 'standard'
        ]);

        // 3. Redirigir al dashboard
        return redirect()->route('dashboard')->with('success', 'Usuario creado exitosamente.');
    }

    /**
     * Muestra el formulario para editar/administrar un usuario.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * LÓGICA ACTUALIZADA:
     * Actualiza SÓLO el rol de un usuario.
     */
    public function update(Request $request, User $user)
    {
        // 1. Proteger para que no puedas cambiar tu propio rol
        if ($user->id == auth()->id()) {
            return back()->withErrors('No puedes modificar tu propio rol.');
        }

        // 2. Validar que el rol sea uno de los permitidos
        //    CORRECCIÓN: Se cambió 'user' por 'standard'
        $request->validate([
            'role' => 'required|string|in:standard,admin',
        ]);

        // 3. Actualizar solo el rol
        $user->update([
            'role' => $request->role,
        ]);

        // 4. Redirigir
        return redirect()->route('dashboard')->with('success', 'Rol de usuario actualizado exitosamente.');
    }

    /**
     * LÓGICA ACTUALIZADA:
     * Elimina un usuario (ahora llamado desde la pág. de edición).
     */
    public function destroy(User $user)
    {
        // Proteger para que no te puedas eliminar a ti mismo
        if ($user->id == auth()->id()) {
            return back()->withErrors('No puedes eliminar tu propio usuario.');
        }

        $user->delete();
        // Redirigimos al dashboard, ya que la página 'edit' ya no existe
        return redirect()->route('dashboard')->with('success', 'Usuario eliminado exitosamente.');
    }
}