<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use App\Models\Empleado; // <-- Necesario para la comprobación
use App\Models\User;

class ClienteController extends Controller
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
        // 1. Buscamos IDs de usuarios que YA son empleados
        $empleadosUserIds = Empleado::pluck('user_id');

        // 2. Buscamos IDs de usuarios que YA son clientes
        $clientesUserIds = Cliente::pluck('user_id');

        // 3. Juntamos ambas listas para saber qué usuarios están ocupados
        $usuariosOcupados = $empleadosUserIds->merge($clientesUserIds);

        // 4. Buscamos usuarios 'standard' que NO estén en la lista de ocupados
        $usuariosDisponibles = User::where('role', 'standard')
                                    ->whereNotIn('id', $usuariosOcupados)
                                    ->get();
        
        // 5. Pasamos esos usuarios a la vista
        return view('clientes.create', compact('usuariosDisponibles'));
    }

    /**
     * Store a newly created resource in storage.
     */
 public function store(Request $request)
    {
        // 1. Validar los datos que vienen del formulario
        $validatedData = $request->validate([
            // 'user_id' debe ser un ID válido en la tabla 'users'
            // y no debe existir ya en la tabla 'clientes' (único)
            // y tampoco en la tabla 'empleados' (para evitar perfiles duplicados)
            'user_id' => 'required|integer|exists:users,id|unique:clientes,user_id|unique:empleados,user_id',
            
            // Reglas basadas en tu dump.sql
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'telefono' => 'nullable|string|max:20', // 'nullable' porque es opcional
            'direccion' => 'nullable|string|max:255', // 'nullable'
        ]);

        // 2. Si la validación pasa, crea el cliente
        // (Esto funciona gracias al '$fillable' que definimos en el Modelo Cliente)
        Cliente::create($validatedData);

        // 3. Redirigir de vuelta al dashboard con un mensaje de éxito
        return redirect()->route('dashboard')->with('success', 'Cliente registrado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit(Cliente $cliente)
    {
        // 1. Pasamos el cliente (que ya tiene los datos) a la vista.
        // La vista usará $cliente->user->name para mostrar el usuario.
        return view('clientes.edit', compact('cliente'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, Cliente $cliente)
    {
        // 1. Validar los datos que vienen del formulario
        // Nota: No validamos 'user_id' porque no permitimos que se cambie.
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
        ]);

        // 2. Si la validación pasa, actualiza el cliente
        // (Esto usa el $cliente que Laravel ya encontró por nosotros)
        $cliente->update($validatedData);

        // 3. Redirigir de vuelta al dashboard con un mensaje de éxito
        return redirect()->route('dashboard')->with('success', 'Cliente actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Cliente $cliente)
    {
        // 1. Llama al método delete() en el modelo del cliente
        // NOTA: Basado en tu dump.sql, si eliminas un cliente,
        // sus 'pedidos' asociados también se eliminarán (ON DELETE CASCADE).
        // ¡Esto es un comportamiento bueno y esperado!
        $cliente->delete();

        // 2. Redirige de vuelta al dashboard con un mensaje de éxito
        return redirect()->route('dashboard')->with('success', 'Cliente eliminado exitosamente.');
    }
}
