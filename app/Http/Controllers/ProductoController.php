<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    // El método index() no lo usamos, ya que la tabla se muestra en el dashboard.

    /**
     * Muestra el formulario para crear un nuevo producto.
     */
    public function create()
    {
        $categorias = Categoria::all(); // <-- Obtener categorías para el dropdown
        return view('productos.create', compact('categorias'));
    }

    /**
     * Guarda el nuevo producto en la base de datos.
     */
    public function store(Request $request)
    {
        // 1. Validar los datos (Ajustado a tu schema)
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:150', // Ajustado a max:150
            'descripcion' => 'nullable|string', // <-- Añadido
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'categoria_id' => 'nullable|exists:categorias,id', // <-- Cambiado a 'nullable'
        ]);

        // 2. Crear el producto
        Producto::create($validatedData);

        // 3. Redirigir al dashboard
        return redirect()->route('dashboard')->with('success', 'Producto creado exitosamente.');
    }

    /**
     * Muestra el formulario para editar un producto existente.
     */
    public function edit(Producto $producto)
    {
        $categorias = Categoria::all(); // <-- Obtener categorías para el dropdown
        return view('productos.edit', compact('producto', 'categorias'));
    }

    /**
     * Actualiza el producto en la base de datos.
     */
    public function update(Request $request, Producto $producto)
    {
        // 1. Validar los datos (Ajustado a tu schema)
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string', // <-- Añadido
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'categoria_id' => 'nullable|exists:categorias,id', // <-- Cambiado a 'nullable'
        ]);

        // 2. Actualizar el producto
        $producto->update($validatedData);

        // 3. Redirigir al dashboard
        return redirect()->route('dashboard')->with('success', 'Producto actualizado exitosamente.');
    }

    /**
     * Elimina el producto de la base de datos.
     */
    public function destroy(Producto $producto)
    {
        $producto->delete();
        return redirect()->route('dashboard')->with('success', 'Producto eliminado exitosamente.');
    }
}