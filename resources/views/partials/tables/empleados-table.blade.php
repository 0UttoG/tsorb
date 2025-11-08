<!--
Este es el contenido para 'panel-empleados'.
ACTUALIZADO: Ya no muestra el email (relación), solo el ID.
-->
<div data-slot="card" class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl border">
    <div data-slot="card-header" class="items-start gap-1.5 px-6 pt-6 grid auto-rows-min grid-rows-[auto_auto]">
        
        <div class="flex justify-between items-center w-full">
            <div>
                <h4 data-slot="card-title" class="leading-none font-semibold text-lg">Lista de Empleados</h4>
                <p data-slot="card-description" class="text-muted-foreground text-sm">Administra los empleados del sistema</p>
            </div>
            
            @can('admin')
                <a href="{{ route('empleados.create') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none bg-indigo-600 text-white hover:bg-indigo-700 h-10 py-2 px-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus w-4 h-4 mr-2"><path d="M5 12h14"></path><path d="M12 5v14"></path></svg>
                    Crear Empleado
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
                        <th data-slot="table-head" class="text-foreground h-10 px-2 text-left align-middle font-medium whitespace-nowrap">Puesto</th>
                        <th data-slot="table-head" class="text-foreground h-10 px-2 text-left align-middle font-medium whitespace-nowrap">Fecha Contratación</th>
                        <th data-slot="table-head" class="text-foreground h-10 px-2 text-left align-middle font-medium whitespace-nowrap">User ID</th>
                        
                        @can('admin')
                            <th data-slot="table-head" class="text-foreground h-10 px-2 align-middle font-medium whitespace-nowrap text-right">Acciones</th>
                        @endcan
                    </tr>
                </thead>
                <tbody data-slot="table-body" class="[&amp;_tr:last-child]:border-0">
                    @forelse ($empleados as $empleado)
                        <tr data-slot="table-row" class="hover:bg-muted/50 data-[state=selected]:bg-muted border-b transition-colors">
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap">{{ $empleado->nombre }} {{ $empleado->apellido }}</td>
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap">{{ $empleado->puesto ?? 'N/A' }}</td>
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap">{{ $empleado->fecha_contratacion ? \Carbon\Carbon::parse($empleado->fecha_contratacion)->format('d/m/Y') : 'N/A' }}</td>
                            
                            <!-- CAMBIO CRÍTICO: Mostramos el ID en lugar del email -->
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap">{{ $empleado->user_id }}</td>
                            
                            @can('admin')
                                <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap text-right space-x-2">
                                    
                                    <!-- Botón de Editar -->
                                    <a href="{{ route('empleados.edit', $empleado) }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none bg-blue-600 text-white hover:bg-blue-700 h-8 w-8 p-0"
                                       title="Editar Empleado">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24" 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-pencil w-4 h-4"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path><path d="m15 5 4 4"></path></svg>
                                    </a>
                                    
                                    <!-- Botón de Eliminar (Formulario) -->
                                    <form action="{{ route('empleados.destroy', $empleado) }}" method="POST" class="inline-block" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este empleado?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none bg-red-600 text-white hover:bg-red-700 h-8 w-8 p-0"
                                                title="Eliminar Empleado">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24" 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trash-2 w-4 h-4"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path><line x1="10" x2="10" y1="11" y2="17"></line><line x1="14" x2="14" y1="11" y2="17"></line></svg>
                                        </button>
                                    </form>
                                    
                                </td>
                            @endcan
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" data-slot="table-cell" class="p-4 align-middle text-center text-muted-foreground">
                                No hay empleados para mostrar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>