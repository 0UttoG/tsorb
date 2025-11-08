<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// 1. AÑADE ESTAS DOS LÍNEAS:
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 2. AÑADE ESTA FUNCIÓN AQUÍ DENTRO:
        //    (Esta lógica debe coincidir con tu middleware IsAdmin)
        Gate::define('admin', function (User $user) {
            return $user->role === 'admin';
        });
    }
}