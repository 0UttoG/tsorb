<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;
use App\Models\Cliente;   // <-- AÑADE ESTA LÍNEA
use App\Models\Empleado;
use App\Models\Producto;

class PedidoController extends Controller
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
        // 1. Obtenemos todos los clientes para un dropdown
        $clientes = Cliente::all();

        // 2. Obtenemos todos los empleados para otro dropdown
        $empleados = Empleado::all();
        
        // 3. Pasamos ambas colecciones a la vista
        return view('pedidos.create', compact('clientes', 'empleados'));
    }
    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
    {
        // 1. Validar los datos que vienen del formulario
        $validatedData = $request->validate([
            // 'cliente_id' debe ser un ID válido en la tabla 'clientes'
            'cliente_id' => 'required|integer|exists:clientes,id',
            
            // 'empleado_id' es opcional (nullable) pero si viene, debe ser un ID válido
            'empleado_id' => 'nullable|integer|exists:empleados,id',
        ]);

        // 2. Preparamos los datos para la creación
        // Añadimos el 'total' inicial, ya que la BD lo requiere (NOT NULL)
        // El 'estado' usará el valor 'Pendiente' por defecto de la BD.
        $pedidoData = $validatedData + [
            'total' => 0.00 
        ];

        // 3. Si la validación pasa, crea el pedido
        $nuevoPedido = Pedido::create($pedidoData);

        // 4. ¡MUY IMPORTANTE!
        // Redirigimos a la página de EDICIÓN de este nuevo pedido
        // para que el usuario pueda añadir productos.
        return redirect()->route('pedidos.edit', $nuevoPedido->id)
                         ->with('success', 'Pedido creado. Ahora puedes añadir productos.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pedido $pedido)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
public function edit(Pedido $pedido)
    {
        $empleados = Empleado::all();
        
        // --- ¡AQUÍ ESTÁ EL ARREGLO! ---
        
        // 1. Añade esta línea para OBTENER los productos:
        $productos = Producto::all(); 
        
        // 2. Añade 'productos' al compact() para ENVIARLOS a la vista:
        return view('pedidos.edit', compact('pedido', 'empleados', 'productos'));
    }

    /**
     * Update the specified resource in storage.
     */
 public function update(Request $request, Pedido $pedido)
    {
        // 1. Validar los datos que vienen del formulario
        // Nota: Solo validamos los campos que el usuario puede cambiar en este formulario.
        $validatedData = $request->validate([
            // 'empleado_id' es opcional (nullable) pero si viene, debe ser un ID válido
            'empleado_id' => 'nullable|integer|exists:empleados,id',
            
            // 'estado' debe ser uno de los valores permitidos
            'estado' => 'required|string|in:Pendiente,Procesando,Completado,Cancelado',
        ]);
        
        // 2. Si la validación pasa, actualiza el pedido
        // (Esto usa el $pedido que Laravel ya encontró por nosotros)
        $pedido->update($validatedData);

        // 3. Redirigir de vuelta a la MISMA página de edición con un mensaje de éxito
        return redirect()->route('pedidos.edit', $pedido->id)
                         ->with('success', 'Pedido actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Pedido $pedido)
    {
        // 1. Llama al método delete() en el modelo del pedido
        //
        // NOTA DE TU SQL:
        // - Al borrar el pedido, la tabla 'pedido_productos'
        //   borrará automáticamente los productos asociados (ON DELETE CASCADE).
        $pedido->delete();

        // 2. Redirige de vuelta al dashboard con un mensaje de éxito
        return redirect()->route('dashboard')->with('success', 'Pedido eliminado exitosamente.');
    }
    public function addProduct(Request $request, Pedido $pedido)
    {
        // 1. Validar la entrada
        $validated = $request->validate([
            'producto_id' => 'required|integer|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        $productoId = $validated['producto_id'];
        $cantidad = $validated['cantidad'];

        // 2. Encontrar el producto para obtener su precio
        $producto = Producto::find($productoId);

        // 3. Revisar si el producto YA existe en este pedido
        $productoExistente = $pedido->productos()->where('producto_id', $productoId)->first();

        if ($productoExistente) {
            // 4. Si existe: Actualizar la cantidad
            $nuevaCantidad = $productoExistente->pivot->cantidad + $cantidad;
            $pedido->productos()->updateExistingPivot($productoId, [
                'cantidad' => $nuevaCantidad
            ]);
        } else {
            // 5. Si no existe: Añadirlo (attach) con la cantidad y el precio unitario
            $pedido->productos()->attach($productoId, [
                'cantidad' => $cantidad,
                'precio_unitario' => $producto->precio // Guardamos el precio al momento de la compra
            ]);
        }

        // 6. Recalcular el total del pedido
        $this->recalculateOrderTotal($pedido);

        // 7. Redirigir de vuelta a la página de edición
        return redirect()->route('pedidos.edit', $pedido->id)
                         ->with('success', 'Producto añadido al pedido.');
    }

    /**
     * Función privada para recalcular el total de un pedido.
     *
     * @param  \App\Models\Pedido  $pedido
     */
    private function recalculateOrderTotal(Pedido $pedido)
    {
        // Recargamos la relación 'productos' para tener los datos frescos
        $pedido->load('productos'); 

        $total = 0;
        foreach ($pedido->productos as $producto) {
            $total += $producto->pivot->precio_unitario * $producto->pivot->cantidad;
        }

        // Guardamos el nuevo total en el pedido
        $pedido->total = $total;
        $pedido->save();
    }
}
