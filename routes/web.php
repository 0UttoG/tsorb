<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController; // Asegúrate que esté importado
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController; // IMPORTACIÓN AÑADIDA
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PedidoController;

/*
| Ruta de bienvenida pública
*/
Route::get('/', function () {
    return view('welcome');
});

/*
| Rutas protegidas (requieren login)
*/
Route::middleware('auth')->group(function () {
    
    // Rutas de Perfil (Profile)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- RUTAS DE PROYECTOS ---

    // 1. Esta es la nueva página principal (ex-dashboard)
    // Debe estar DENTRO del grupo 'auth'
    Route::get('/projects', [ProjectController::class, 'index'])
         ->middleware(['verified'])
         ->name('dashboard'); // El nombre que Breeze busca al loguearse

    // 2. El resto de rutas del CRUD (Create, Store, Edit, Update, Destroy)
    // Usamos except(['index']) porque 'index' ya la definimos arriba.
    Route::resource('projects', ProjectController::class)->except(['index'])
    ->middleware('admin')
    ;

     Route::resource('users', UserController::class)->except(['index', 'show'])
         ->middleware('admin');

         Route::resource('productos', ProductoController::class)->except(['index'])
        ->middleware('admin');
    Route::resource('categorias', CategoriaController::class)->except(['index'])
        ->middleware('admin');
    Route::resource('empleados', EmpleadoController::class)->except(['index'])
        ->middleware('admin');
    Route::resource('empleados', EmpleadoController::class)
    ->middleware('admin');
    Route::resource('clientes', ClienteController::class) ->middleware('admin');
   

    
});

/*
| Carga las rutas de autenticación (login, register, etc.)
*/
require __DIR__.'/auth.php';

// Ya NO necesitamos la ruta original de dashboard, la dejamos borrada o comentada.
// Route::get('/dashboard', ... );
