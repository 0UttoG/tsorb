<div data-slot="card" class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl border">
    
    <div data-slot="card-header" class="flex justify-between items-start gap-1.5 px-6 pt-6">
        <div>
            <h4 data-slot="card-title" class="leading-none font-semibold text-lg">Lista de Pedidos</h4>
            <p data-slot="card-description" class="text-muted-foreground text-sm">Administra todos los pedidos</p>
        </div>
        
        <a href="{{ route('pedidos.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
            Agregar Pedido
        </a>
    </div>

    <div data-slot="card-content" class="px-6 [&:last-child]:pb-6">
        <div data-slot="table-container" class="relative w-full overflow-x-auto">
            <table data-slot="table" class="w-full caption-bottom text-sm">
                <thead data-slot="table-header" class="[&_tr]:border-b">
                    <tr data-slot="table-row" class="hover:bg-muted/50 data-[state=selected]:bg-muted border-b transition-colors">
                        <th data-slot="table-head" class="text-foreground h-10 px-2 text-left align-middle font-medium whitespace-nowrap">ID Pedido</th>
                        <th data-slot="table-head" class="text-foreground h-10 px-2 text-left align-middle font-medium whitespace-nowrap">Cliente</th>
                        <th data-slot="table-head" class="text-foreground h-10 px-2 text-left align-middle font-medium whitespace-nowrap">Estado</th>
                        <th data-slot="table-head" class="text-foreground h-10 px-2 text-left align-middle font-medium whitespace-nowrap">Total</th>
                        <th data-slot="table-head" class="text-foreground h-10 px-2 text-left align-middle font-medium whitespace-nowrap">Fecha</th>
                        <th data-slot="table-head" class="text-foreground h-10 px-2 align-middle font-medium whitespace-nowrap text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody data-slot="table-body" class="[&_tr:last-child]:border-0">
                    @forelse ($pedidos as $pedido)
                        <tr data-slot="table-row" class="hover:bg-muted/50 data-[state=selected]:bg-muted border-b transition-colors">
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap">#{{ $pedido->id }}</td>
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap">{{ $pedido->cliente->nombre ?? 'N/A' }} {{ $pedido->cliente->apellido ?? '' }}</td>
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap">
                                @php
                                    $color = 'bg-gray-500'; // Default
                                    if ($pedido->estado == 'Pendiente') $color = 'bg-yellow-500';
                                    if ($pedido->estado == 'Procesando') $color = 'bg-blue-500';
                                    if ($pedido->estado == 'Completado') $color = 'bg-green-500';
                                    if ($pedido->estado == 'Cancelado') $color = 'bg-red-500';
                                @endphp
                                <span class="inline-flex items-center justify-center rounded-md border px-2 py-0.5 text-xs font-medium border-transparent {{ $color }} text-white">
                                    {{ $pedido->estado }}
                                </span>
                            </td>
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap">${{ number_format($pedido->total, 2) }}</td>
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap">{{ $pedido->fecha_pedido ? \Carbon\Carbon::parse($pedido->fecha_pedido)->format('d/m/Y') : 'N/A' }}</td>
                            
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap text-right">
                                <div class="flex justify-end gap-2">
                                    
                                    <a href="{{ route('pedidos.edit', $pedido->id) }}" 
                                       class="inline-flex items-center px-3 py-1 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600">
                                        Administrar
                                    </a>
                                    
                                    <form action="{{ route('pedidos.destroy', $pedido->id) }}" method="POST" 
                                          onsubmit="return confirm('¿Estás seguro de que deseas eliminar este pedido? Todos los productos en él serán desvinculados.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="inline-flex items-center px-3 py-1 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                                            Borrar
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" data-slot="table-cell" class="p-4 align-middle text-center text-muted-foreground">
                                No hay pedidos para mostrar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>