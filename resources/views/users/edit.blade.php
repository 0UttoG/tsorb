<!--
Este archivo ha sido REESCRITO.
Ahora es un panel para "Administrar Rol" y "Eliminar Usuario".
-->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Administrar Usuario') }}: {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- --- FORMULARIO PARA CAMBIAR ROL --- -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Cambiar Rol</h3>

                    <!-- Muestra errores de validación (si los hay) -->
                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <ul class="mt-3 list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('users.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Mostramos campos no editables -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nombre</label>
                                <input type="text" value="{{ $user->name }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100" disabled>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" value="{{ $user->email }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100" disabled>
                            </div>
                        </div>

                        <!-- Campo Rol (Select) -->
                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-700">Rol del Usuario</label>
                            <select name="role" id="role" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" 
                                {{-- Deshabilitar si estás intentando editar tu propio rol --}}
                                {{ auth()->id() == $user->id ? 'disabled' : '' }}>
                                <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>Usuario</option>
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrador</option>
                            </select>
                            
                            @if(auth()->id() == $user->id)
                                <p class="mt-2 text-sm text-yellow-600">No puedes cambiar tu propio rol.</p>
                            @endif
                        </div>

                        <!-- Botones de Acción -->
                        <div class="mt-6 flex justify-end gap-4">
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 transition ease-in-out duration-150">
                                Cancelar
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 transition ease-in-out duration-150
                                {{ auth()->id() == $user->id ? 'opacity-50 cursor-not-allowed' : '' }}"
                                {{ auth()->id() == $user->id ? 'disabled' : '' }}>
                                Actualizar Rol
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- --- ZONA DE PELIGRO - ELIMINAR USUARIO --- -->
            @if(auth()->id() != $user->id)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-red-700 mb-4">Zona de Peligro</h3>
                        
                        <p class="text-sm text-gray-600 mb-4">
                            Esta acción es permanente y no se puede deshacer. Al eliminar al usuario, todos sus datos asociados serán eliminados.
                        </p>

                        <form action="{{ route('users.destroy', $user) }}" method="POST" onsubmit="return confirm('¿Estás ABSOLUTAMENTE seguro de que deseas eliminar este usuario? Esta acción no se puede deshacer.');">
                            @csrf
                            @method('DELETE')
                            
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-900 transition ease-in-out duration-150">
                                Eliminar Este Usuario
                            </button>
                        </form>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>