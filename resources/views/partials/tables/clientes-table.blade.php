<div data-slot="card" class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl border">
    
    <div data-slot="card-header" class="flex justify-between items-start gap-1.5 px-6 pt-6">
        <div>
            <h4 data-slot="card-title" class="leading-none font-semibold text-lg">Lista de Clientes</h4>
            <p data-slot="card-description" class="text-muted-foreground text-sm">Administra todos los clientes</p>
        </div>
        
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('clientes.create') }}" 
               class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                Agregar Cliente
            </a>
        @endif
    </div>

    <div data-slot="card-content" class="px-6 [&:last-child]:pb-6">
        <div data-slot="table-container" class="relative w-full overflow-x-auto">
            <table data-slot="table" class="w-full caption-bottom text-sm">
                <thead data-slot="table-header" class="[&_tr]:border-b">
                    <tr data-slot="table-row" class="hover:bg-muted/50 data-[state=selected]:bg-muted border-b transition-colors">
                        <th data-slot="table-head" class="text-foreground h-10 px-2 text-left align-middle font-medium whitespace-nowrap">Nombre</th>
                        <th data-slot="table-head" class="text-foreground h-10 px-2 text-left align-middle font-medium whitespace-nowrap">Email (Usuario)</th>
                        <th data-slot="table-head" class="text-foreground h-10 px-2 text-left align-middle font-medium whitespace-nowrap">Teléfono</th>
                        
                        @if(auth()->user()->role === 'admin')
                            <th data-slot="table-head" class="text-foreground h-10 px-2 align-middle font-medium whitespace-nowrap text-right">Acciones</th>
                        @endif
                    </tr>
                </thead>
                <tbody data-slot="table-body" class="[&_tr:last-child]:border-0">
                    @forelse ($clientes as $cliente)
                        <tr data-slot="table-row" class="hover:bg-muted/50 data-[state=selected]:bg-muted border-b transition-colors">
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap">{{ $cliente->nombre }} {{ $cliente->apellido }}</td>
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap">{{ $cliente->user->email ?? 'N/A' }}</td>
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap">{{ $cliente->telefono ?? 'N/A' }}</td>
                            
                            @if(auth()->user()->role === 'admin')
                                <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap text-right">
                                    <div class="flex justify-end gap-2">
                                        
                                        <a href="{{ route('clientes.edit', $cliente->id) }}" 
                                           class="inline-flex items-center px-3 py-1 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600">
                                            Editar
                                        </a>
                                        
                                        <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" 
                                              onsubmit="return confirm('¿Estás seguro de que deseas eliminar este cliente? Sus pedidos asociados también serán eliminados.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="inline-flex items-center px-3 py-1 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                                                Borrar
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? '4' : '3' }}" data-slot="table-cell" class="p-4 align-middle text-center text-muted-foreground">
                                No hay clientes para mostrar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>