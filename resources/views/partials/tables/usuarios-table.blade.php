<!--
Este es el contenido para 'panel-usuarios'.
ACTUALIZADO: Se quitó el botón de "Eliminar" de la fila.
-->
<div data-slot="card" class="bg-card text-card-foreground flex flex-col gap-6 rounded-xl border">
    <div data-slot="card-header" class="items-start gap-1.5 px-6 pt-6 grid auto-rows-min grid-rows-[auto_auto]">
        
        <div class="flex justify-between items-center w-full">
            <div>
                <h4 data-slot="card-title" class="leading-none font-semibold text-lg">Lista de Usuarios</h4>
                <p data-slot="card-description" class="text-muted-foreground text-sm">Administra los usuarios del sistema</p>
            </div>
            
            @can('admin')
                <a href="{{ route('users.create') }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none bg-indigo-600 text-white hover:bg-indigo-700 h-10 py-2 px-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus w-4 h-4 mr-2"><path d="M5 12h14"></path><path d="M12 5v14"></path></svg>
                    Crear Usuario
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
                        <th data-slot="table-head" class="text-foreground h-10 px-2 text-left align-middle font-medium whitespace-nowrap">Email</th>
                        <th data-slot="table-head" class="text-foreground h-10 px-2 text-left align-middle font-medium whitespace-nowrap">Rol</th> <!-- AÑADIDO: Columna Rol -->
                        
                        @can('admin')
                            <th data-slot="table-head" class="text-foreground h-10 px-2 align-middle font-medium whitespace-nowrap text-right">Acciones</th>
                        @endcan
                    </tr>
                </thead>
                <tbody data-slot="table-body" class="[&amp;_tr:last-child]:border-0">
                    @forelse ($users as $user)
                        <tr data-slot="table-row" class="hover:bg-muted/50 data-[state=selected]:bg-muted border-b transition-colors">
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap">{{ $user->name }}</td>
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap">{{ $user->email }}</td>
                            <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap">
                                <!-- AÑADIDO: Mostrar el rol con un badge -->
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $user->role == 'admin' ? 'bg-indigo-100 text-indigo-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            
                            @can('admin')
                                <td data-slot="table-cell" class="p-2 align-middle whitespace-nowrap text-right space-x-2">
                                    
                                    <!-- Botón de Administrar (antes Editar) -->
                                    <a href="{{ route('users.edit', $user) }}" class="inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none bg-blue-600 text-white hover:bg-blue-700 h-8 w-8 p-0"
                                       title="Administrar Usuario">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-settings w-4 h-4"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 0 2l-.15.1a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.38a2 2 0 0 0-.73-2.73l-.15-.1a2 2 0 0 1 0-2l.15-.1a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    </a>
                                    
                                    <!-- ELIMINADO: El botón de borrar ya no está aquí -->
                                    
                                </td>
                            @endcan
                        </tr>
                    @empty
                        <tr>
                            <!-- Colspan es 4 (Nombre, Email, Rol, Acciones) -->
                            <td colspan="4" data-slot="table-cell" class="p-4 align-middle text-center text-muted-foreground">
                                No hay usuarios para mostrar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>