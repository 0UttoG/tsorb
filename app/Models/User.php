<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    // AGREGA ESTO ------------------------------------

    /**
     * Obtiene el perfil de cliente asociado al usuario.
     */
    public function cliente()
    {
        // Un usuario tiene un perfil de cliente.
        // La llave foránea 'user_id' está en la tabla 'clientes'.
        return $this->hasOne(Cliente::class, 'user_id');
    }

    /**
     * Obtiene el perfil de empleado asociado al usuario.
     */
    public function empleado()
    {
        // Un usuario tiene un perfil de empleado.
        // La llave foránea 'user_id' está en la tabla 'empleados'.
        return $this->hasOne(Empleado::class, 'user_id');
    }
}
