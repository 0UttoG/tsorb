<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Importar HasFactory
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    // Usar HasFactory (buena práctica)
    use HasFactory;

    /**
     * CORRECCIÓN 1:
     * El nombre de la tabla debe coincidir EXACTAMENTE con la base de datos (minúscula).
     */
    protected $table = 'clientes';

    /**
     * CORRECCIÓN 2:
     * Tu tabla 'clientes' NO tiene columnas 'created_at' y 'updated_at'.
     * Debemos decirle a Laravel que no las busque, o fallará al intentar guardar.
     */
    public $timestamps = false;

    /**
     * CORRECCIÓN 3:
     * Definir los campos que se pueden llenar masivamente (ej. al crear).
     * Esto evita errores de "MassAssignmentException".
     */
    protected $fillable = [
        'nombre',
        'apellido',
        'telefono',
        'direccion',
        'user_id', // Importante para la relación
    ];

    // --- RELACIONES (Basadas en tu dump.sql) ---

    /**
     * CORRECCIÓN 4:
     * Un perfil de cliente PERTENECE A un usuario.
     */
    public function user()
    {
        // belongsTo = Pertenece a
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * CORRECCIÓN 5:
     * Un cliente PUEDE TENER MUCHOS pedidos.
     */
    public function pedidos()
    {
        // hasMany = Tiene muchos
        // La llave foránea 'cliente_id' está en la tabla 'pedidos'.
        return $this->hasMany(Pedido::class, 'cliente_id');
    }
}