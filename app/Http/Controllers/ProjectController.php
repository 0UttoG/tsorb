<?php

namespace App\Http\Controllers;

// --- AÑADIDO: Importaciones de todos los modelos ---
use App\Models\Project;
use App\Models\User;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Empleado;
use App\Models\Categoria;
// --- Fin de las importaciones ---

use Illuminate\Http\Request; // (Probablemente ya lo tenías)

class ProjectController extends Controller
{
    /**
     * Carga todos los datos necesarios para el dashboard con pestañas.
     */
    public function index()
    {
        // Carga los datos para todas las pestañas
        $users = User::all(); // <-- CORREGIDO de vuelta a $users
        $productos = Producto::with('categoria')->get(); // <-- OPTIMIZADO
        
        // ¡CAMBIO AQUÍ! (Igual que empleados, cargamos la relación 'user')
        $clientes = Cliente::with('user')->get(); // <-- OPTIMIZADO
        
        $pedidos = Pedido::all();
        
        // Carga los empleados CON la información del usuario al que pertenecen
        $empleados = Empleado::with('user')->get(); // <-- OPTIMIZADO
        
        $categorias = Categoria::all();
        $projects = Project::all(); 
        
        // Pasa TODAS las variables a la vista
        return view('projects.index', compact(
            'users', // <-- CORREGIDO de vuelta a 'users'
            'productos',
            'clientes', // <-- ¡Actualizado!
            'pedidos',
            'empleados',
            'categorias',
            'projects'
        ));
    }
    
    // ... (El resto de tus métodos: create, store, etc., están bien)
    
    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        // 1. Validar los datos del formulario
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|string|in:pending,in_progress,completed',
        ]);

        // 2. Crear el nuevo proyecto en la base de datos
        Project::create($validatedData);

        // 3. Redirigir al usuario de vuelta a la lista de proyectos
        return redirect()->route('dashboard')->with('success', 'Proyecto creado exitosamente.');
    }

    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        // 1. Validar los datos del formulario
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|string|in:pending,in_progress,completed',
        ]);

        // 2. Actualizar el proyecto existente en la base de datos
        $project->update($validatedData);

        // 3. Redirigir al usuario de vuelta a la lista de proyectos
        return redirect()->route('dashboard')->with('success', 'Proyecto actualizado exitosamente.');
    }

    public function destroy(Project $project)
    {
        // 1. Eliminar el proyecto de la base de datos
        $project->delete();

        // 2. Redirigir al usuario de vuelta a la lista
        return redirect()->route('dashboard')->with('success', 'Proyecto eliminado exitosamente.');
    }
}