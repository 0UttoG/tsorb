<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard General') }}
        </h2>
    </x-slot>

    <div class="p-8">
        <!-- Tarjetas de estadísticas (Se convierten en "pestañas") -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-7 gap-4 mb-8">
            
            <!-- Card Proyectos -->
            <div style="opacity: 1; transform: none;">
                <!-- AÑADIDO: 
                    - 'stat-card-trigger' -> Clase para identificar las tarjetas clickeables en JS.
                    - 'cursor-pointer' -> Muestra una manito al pasar el ratón.
                    - 'border-4' y 'border-indigo-600' -> Clases para el estado "activo". Esta será la activa por defecto.
                    - 'data-target-table="tabla-proyectos"' -> Atributo que "enlaza" esta tarjeta con el div de la tabla.
                -->
                <div data-slot="card" 
                     class="stat-card-trigger bg-card text-card-foreground flex flex-col gap-6 rounded-xl border hover:shadow-lg transition-shadow cursor-pointer border-4 border-indigo-600"
                     data-target-table="tabla-proyectos">
                    <div data-slot="card-content" class="px-6 [&amp;:last-child]:pb-6 pt-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-muted-foreground">Proyectos</p>
                                <p class="text-2xl mt-1">{{ $projects->count() }}</p>
                            </div>
                            <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-gray-500 to-gray-600 flex items-center justify-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-folder-kanban w-5 h-5" aria-hidden="true"><path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-5.5L12 3H6a2 2 0 0 0-2 2v15Z"></path><path d="M12 10v4"></path><path d="M8 10v2"></path><path d="M16 10v6"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Usuarios -->
            <div style="opacity: 1; transform: none;">
                <!-- AÑADIDO: 'stat-card-trigger', 'cursor-pointer', 'border-4', 'border-transparent' (inactiva), y 'data-target-table' -->
                <div data-slot="card" 
                     class="stat-card-trigger bg-card text-card-foreground flex flex-col gap-6 rounded-xl border hover:shadow-lg transition-shadow cursor-pointer border-4 border-transparent"
                     data-target-table="tabla-usuarios">
                    <div data-slot="card-content" class="px-6 [&amp;:last-child]:pb-6 pt-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-muted-foreground">Usuarios</p>
                                <p class="text-2xl mt-1">{{ $users->count() }}</p>
                            </div>
                            <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-indigo-500 to-indigo-600 flex items-center justify-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users w-5 h-5" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><path d="M16 3.128a4 4 0 0 1 0 7.744"></path><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><circle cx="9" cy="7" r="4"></circle></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Card Productos -->
            <div style="opacity: 1; transform: none;">
                <!-- AÑADIDO: 'stat-card-trigger', 'cursor-pointer', 'border-4', 'border-transparent', y 'data-target-table' -->
                <div data-slot="card" 
                     class="stat-card-trigger bg-card text-card-foreground flex flex-col gap-6 rounded-xl border hover:shadow-lg transition-shadow cursor-pointer border-4 border-transparent"
                     data-target-table="tabla-productos">
                    <div data-slot="card-content" class="px-6 [&amp;:last-child]:pb-6 pt-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-muted-foreground">Productos</p>
                                <p class="text-2xl mt-1">{{ $productos->count() }}</p>
                            </div>
                            <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package w-5 h-5" aria-hidden="true"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"></path><path d="M12 22V12"></path><polyline points="3.29 7 12 12 20.71 7"></polyline><path d="m7.5 4.27 9 5.15"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Clientes -->
            <div style="opacity: 1; transform: none;">
                <!-- AÑADIDO: 'stat-card-trigger', 'cursor-pointer', 'border-4', 'border-transparent', y 'data-target-table' -->
                <div data-slot="card" 
                     class="stat-card-trigger bg-card text-card-foreground flex flex-col gap-6 rounded-xl border hover:shadow-lg transition-shadow cursor-pointer border-4 border-transparent"
                     data-target-table="tabla-clientes">
                    <div data-slot="card-content" class="px-6 [&amp;:last-child]:pb-6 pt-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-muted-foreground">Clientes</p>
                                <p class="text-2xl mt-1">{{ $clientes->count() }}</p>
                            </div>
                            <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-pink-500 to-pink-600 flex items-center justify-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-user w-5 h-5" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="10" r="3"></circle><path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <!-- Card Empleados -->
            <div style="opacity: 1; transform: none;">
                <!-- AÑADIDO: 'stat-card-trigger', 'cursor-pointer', 'border-4', 'border-transparent', y 'data-target-table' -->
                <div data-slot="card" 
                     class="stat-card-trigger bg-card text-card-foreground flex flex-col gap-6 rounded-xl border hover:shadow-lg transition-shadow cursor-pointer border-4 border-transparent"
                     data-target-table="tabla-empleados">
                    <div data-slot="card-content" class="px-6 [&amp;:last-child]:pb-6 pt-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-muted-foreground">Empleados</p>
                                <p class="text-2xl mt-1">{{ $empleados->count() }}</p>
                            </div>
                            <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-briefcase w-5 h-5" aria-hidden="true"><path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path><rect width="20" height="14" x="2" y="6" rx="2"></rect></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Categorías -->
            <div style="opacity: 1; transform: none;">
                <!-- AÑADIDO: 'stat-card-trigger', 'cursor-pointer', 'border-4', 'border-transparent', y 'data-target-table' -->
                <div data-slot="card" 
                     class="stat-card-trigger bg-card text-card-foreground flex flex-col gap-6 rounded-xl border hover:shadow-lg transition-shadow cursor-pointer border-4 border-transparent"
                     data-target-table="tabla-categorias">
                    <div data-slot="card-content" class="px-6 [&amp;:last-child]:pb-6 pt-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-muted-foreground">Categorías</p>
                                <p class="text-2xl mt-1">{{ $categorias->count() }}</p>
                            </div>
                            <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-folder-tree w-5 h-5" aria-hidden="true"><path d="M20 10a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1h-2.5a1 1 0 0 1-.8-.4l-.9-1.2A1 1 0 0 0 15 3h-2a1 1 0 0 0-1 1v5a1 1 0 0 0 1 1Z"></path><path d="M20 21a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1h-2.9a1 1 0 0 1-.88-.55l-.42-.85a1 1 0 0 0-.92-.6H13a1 1 0 0 0-1 1v5a1 1 0 0 0 1 1Z"></path><path d="M3 5a2 2 0 0 0 2 2h3"></path><path d="M3 3v13a2 2 0 0 0 2 2h3"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- =========== SECCIÓN DE TABLAS =========== -->
        <!-- 
            AÑADIDO: 
            - Cada tabla está envuelta en un 'div' con:
                - Un 'id' único que coincide con el 'data-target-table' de su tarjeta.
                - La clase 'tabla-panel' para que el JS las identifique.
                - 'mt-8' para separarla de las tarjetas.
            - La primera tabla ('tabla-proyectos') está VISIBLE por defecto.
            - Todas las demás tablas tienen la clase 'hidden' para estar OCULTAS por defecto.
        -->
        <div id="tabla-proyectos" class="tabla-panel mt-8">
            @include('partials.tables.proyectos-table')
        </div>



        <div id="tabla-clientes" class="tabla-panel mt-8 hidden">
            @include('partials.tables.clientes-table')
        </div>

        <div id="tabla-usuarios" class="tabla-panel mt-8 hidden">
            @include('partials.tables.usuarios-table')
        </div>

        <div id="tabla-empleados" class="tabla-panel mt-8 hidden">
            @include('partials.tables.empleados-table')
        </div>

        <div id="tabla-categorias" class="tabla-panel mt-8 hidden">
            @include('partials.tables.categorias-table')
        </div>

        <div id="tabla-productos" class="tabla-panel mt-8 hidden">
            @include('partials.tables.productos-table')
        </div>
        
        <!-- Modal de Confirmación (Se mantiene igual) -->
        <div id="delete-confirmation-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
            <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md mx-4">
                <h3 class="text-lg font-medium text-gray-900">Confirmar Eliminación</h3>
                <div class="mt-2">
                    <p class="text-sm text-gray-500">
                        ¿Estás seguro de que deseas eliminar este registro? Esta acción no se puede deshacer.
                    </p>
                </div>
                <div class="mt-4 flex justify-end space-x-3">
                    <button id="modal-cancel-button" type="button" class="inline-flex justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        Cancelar
                    </button>
                    <button id="modal-confirm-button" type="button" class="inline-flex justify-center rounded-md border border-transparent bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        Eliminar
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>