<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;
use App\Models\User;

class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
 public function create()
    {
        // 2. Buscamos todos los IDs de usuarios que YA son empleados
        $empleadosUserIds = Empleado::pluck('user_id');

        // 3. Buscamos todos los usuarios que NO están en esa lista
        //    y que tienen el rol 'standard' (asumimos que los 'admin' no son empleados)
        $usuariosDisponibles = User::where('role', 'standard')
                                    ->whereNotIn('id', $empleadosUserIds)
                                    ->get();
        
        // 4. Pasamos esos usuarios a la vista
        return view('empleados.create', compact('usuariosDisponibles'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
    {
        // 1. Validar los datos que vienen del formulario
        $validatedData = $request->validate([
            // 'user_id' debe ser un ID válido en la tabla 'users'
            // y no debe existir ya en la tabla 'empleados' (único)
            'user_id' => 'required|integer|exists:users,id|unique:empleados,user_id',
            
            // Reglas basadas en tu dump.sql
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'puesto' => 'nullable|string|max:100', // 'nullable' porque no es requerido
            'fecha_contratacion' => 'required|date',
        ]);

        // 2. Si la validación pasa, crea el empleado
        // (Esto funciona gracias al '$fillable' que definimos en el Modelo Empleado)
        Empleado::create($validatedData);

        // 3. Redirigir de vuelta al dashboard con un mensaje de éxito
        return redirect()->route('dashboard')->with('success', 'Empleado registrado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Empleado $empleado)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
  public function edit(Empleado $empleado)
    {
        // 1. Simplemente pasamos el empleado (que ya tiene los datos) a la vista.
        // La vista necesitará acceder al usuario, lo cual puede hacer
        // con $empleado->user->name
        return view('empleados.edit', compact('empleado'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, Empleado $empleado)
    {
        // 1. Validar los datos que vienen del formulario
        // Nota: No validamos 'user_id' porque no permitimos que se cambie.
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'puesto' => 'nullable|string|max:100',
            'fecha_contratacion' => 'required|date',
        ]);

        // 2. Si la validación pasa, actualiza el empleado
        // (Esto usa el $empleado que Laravel ya encontró por nosotros)
        $empleado->update($validatedData);

        // 3. Redirigir de vuelta al dashboard con un mensaje de éxito
        return redirect()->route('dashboard')->with('success', 'Empleado actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Empleado $empleado)
    {
        // 1. Llama al método delete() en el modelo del empleado
        $empleado->delete();

        // 2. Redirige de vuelta al dashboard con un mensaje de éxito
        return redirect()->route('dashboard')->with('success', 'Empleado eliminado exitosamente.');
    }
}
