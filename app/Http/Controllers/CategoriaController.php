<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Muestra el formulario para crear una nueva categoría.
     */
    public function create()
    {
        return view('categorias.create');
    }

    /**
     * Guarda la nueva categoría en la base de datos.
     */
    public function store(Request $request)
    {
        // 1. Validar los datos
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
        ]);

        // 2. Crear la categoría
        Categoria::create($validatedData);

        // 3. Redirigir
        return redirect()->route('dashboard')->with('success', 'Categoría creada exitosamente.');
    }

    /**
     * Muestra el formulario para editar una categoría.
     */
    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    /**
     * Actualiza la categoría en la base de datos.
     */
    public function update(Request $request, Categoria $categoria)
    {
        // 1. Validar los datos
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
        ]);

        // 2. Actualizar la categoría
        $categoria->update($validatedData);

        // 3. Redirigir
        return redirect()->route('dashboard')->with('success', 'Categoría actualizada exitosamente.');
    }

    /**
     * Elimina la categoría.
     * NOTA: Tu DB dice ON DELETE SET NULL para productos, así que esto es seguro.
     */
    public function destroy(Categoria $categoria)
    {
        $categoria->delete();
        return redirect()->route('dashboard')->with('success', 'Categoría eliminada exitosamente.');
    }
}