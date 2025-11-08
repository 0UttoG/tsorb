<div class="lg:col-span-2 space-y-6">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Añadir Producto al Pedido</h3>

                        <form action="{{ route('pedidos.productos.store', $pedido->id) }}" method="POST">
                            @csrf
                            <div class="flex items-end gap-4">
                                <div class="flex-grow">
                                    <label for="producto_id" class="block text-sm font-medium text-gray-700">Producto</label>
                                    <select name="producto_id" id="producto_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                        <option value="">-- Seleccionar producto --</option>
                                        @foreach ($productos as $producto)
                                            <option value="{{ $producto->id }}" data-precio="{{ $producto->precio }}">
                                                {{ $producto->nombre }} (${{ $producto->precio }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div>
                                    <label for="cantidad" class="block text-sm font-medium text-gray-700">Cantidad</label>
                                    <input type="number" name="cantidad" id="cantidad" value="1" min="1" class="mt-1 block w-24 rounded-md border-gray-300 shadow-sm" required>
                                </div>
                                
                                <div>
                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                        Añadir
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Productos en este Pedido</h3>
                        
                        <div class="relative w-full overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="[&_tr]:border-b">
                                    <tr class="border-b">
                                        <th class="h-10 px-2 text-left align-middle font-medium">Producto</th>
                                        <th class="h-10 px-2 text-left align-middle font-medium">Cantidad</th>
                                        <th class="h-10 px-2 text-left align-middle font-medium">Precio Unitario</th>
                                        <th class="h-10 px-2 text-left align-middle font-medium">Subtotal</th>
                                        <th class="h-10 px-2 text-right align-middle font-medium">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($pedido->productos as $producto)
                                        <tr class="border-b">
                                            <td class="p-2 align-middle">{{ $producto->nombre }}</td>
                                            <td class="p-2 align-middle">{{ $producto->pivot->cantidad }}</td>
                                            <td class="p-2 align-middle">${{ number_format($producto->pivot->precio_unitario, 2) }}</td>
                                            <td class="p-2 align-middle">${{ number_format($producto->pivot->cantidad * $producto->pivot->precio_unitario, 2) }}</td>
                                            <td class="p-2 align-middle text-right">
                                                <form action="{{ route('pedidos.productos.destroy', [$pedido->id, $producto->id]) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="font-medium text-red-600 hover:text-red-800">
                                                        Eliminar
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="p-4 align-middle text-center text-gray-500">
                                                No hay productos en este pedido.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>