<!-- Archivo: resources/views/partials/tables/productos-table.blade.php -->

<div data-slot="card" class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl border">
    <div data-slot="card-header" class="items-start gap-1.5 px-6 pt-6 grid auto-rows-min grid-rows-[auto_auto]">
        
        <div class="flex justify-between items-center w-full">
            <div>
                <h4 data-slot="card-title" class="leading-none font-semibold text-lg">Lista de Productos</h4>
                <p data-slot="card-description" class="text-muted-foreground text-sm">Administra todos los productos</p>
            </div>
            
            @can('admin')
                <a href="{{ route('productos.create') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none bg-indigo-600 text-white hover:bg-indigo-700 h-10 py-2 px-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus w-4 h-4 mr-2"><path d="M5 12h14"></path><path d="M12 5v14"></path></svg>
                    Crear Producto
                </a>
            @endcan
        </div>
    </div>
    
    <div data-slot="card-content" class="px-6 [&amp;:last-child]:pb-6">
        <div data-slot="table-container" class="relative w-full overflow-x-auto">
            <table data-slot="table" class="w-full caption-bottom text-sm">
                <thead data-slot="table-header" class="[&amp;_tr]:border-b">
                    <tr data-slot="table-row" class="hover:bg-muted/50 data-[state=selected]:bg-muted border-b transition-colors">
                        <th data-slot="table-head" class="text-foreground h-10 px-2 text-left align-middle font-medium whitespace-nowrap">Nombre</th>
                        <th data-slot="table-head" class="text-foreground h-10 px-2 text-left align-middle font-medium whitespace-nowrap">Precio</th>
                        <th data-slot="table-head" class="text-foreground h-10 px-2 text-left align-middle font-medium whitespace-nowrap">Stock</th>
                        <th data-slot="table-head" class="text-foreground h-10 px-2 text-left align-middle font-medium whitespace-nowrap">Categoría</th>
                        
                        @can('admin')
                            <th data-slot="table-head" class="text-foreground h-10 px-2 align-middle font-medium whitespace-nowrap text-right">Acciones</th>
                        @endcan
                    </tr>
                </thead>
                <tbody data-slot="table-body" class="[&amp;_tr:last-child]:border-0">
                    @forelse ($productos as $producto)
                        <tr data-slot="table-row" class="hover:bg-muted/50 data-[state=selected]:bg-muted border-b transition-colors">
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap">{{ $producto->nombre }}</td>
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap">${{ number_format($producto->precio, 2) }}</td>
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap">{{ $producto->stock }}</td>
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap">{{ $producto->categoria->nombre ?? 'N/A' }}</td>
                            
                            @can('admin')
                                <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap text-right space-x-2">
                                    
                                    <!-- Botón de Editar -->
                                    <a href="{{ route('productos.edit', $producto) }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none bg-blue-600 text-white hover:bg-blue-700 h-8 w-8 p-0"
                                       title="Editar Producto">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-pencil w-4 h-4"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path><path d="m15 5 4 4"></path></svg>
                                    </a>
                                    
                                    <!-- Botón de Eliminar (Formulario) -->
                                    <form action="{{ route('productos.destroy', $producto) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este producto?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none bg-red-600 text-white hover:bg-red-700 h-8 w-8 p-0"
                                                title="Eliminar Producto">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trash-2 w-4 h-4"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path><line x1="10" x2="10" y1="11" y2="17"></line><line x1="14" x2="14" y1="11" y2="17"></line></svg>
                                        </button>
                                    </form>
                                    
                                </td>
                            @endcan
                        </tr>
                    @empty
                        <tr>
                            <!-- Colspan es 5 (Nombre, Precio, Stock, Cat, Acciones) -->
                            <td colspan="5" data-slot="table-cell" class="p-4 align-middle text-center text-muted-foreground">
                                No hay productos para mostrar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>