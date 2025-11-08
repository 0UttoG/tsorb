<?php

namespace App\Models;

 // Importar HasFactory
use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
   

    /**
     * CORRECCIÓN 1:
     * Aunque Laravel lo adivinaría, es buena práctica ser explícito.
     * El nombre de la tabla es 'empleados' (minúscula).
     */
    protected $table = 'empleados';

    /**
     * CORRECCIÓN 2: CRÍTICO
     * Tu tabla 'empleados' NO tiene columnas 'created_at' y 'updated_at'.
     * Debemos decirle a Laravel que no las busque.
     */
    public $timestamps = false;

    /**
     * CORRECCIÓN 3:
     * Definir los campos que se pueden llenar masivamente.
     */
    protected $fillable = [
        'nombre',
        'apellido',
        'puesto',
        'fecha_contratacion',
        'user_id', // Importante para la relación
    ];

    /**
     * CORRECCIÓN 4:
     * Definir los tipos de datos (casting), especialmente para la fecha.
     */
    protected $casts = [
        'fecha_contratacion' => 'date',
    ];

    // --- RELACIONES (Basadas en tu dump.sql) ---

    /**
     * CORRECCIÓN 5:
     * Un perfil de empleado PERTENECE A un usuario.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * CORRECCIÓN 6:
     * Un empleado PUEDE GESTIONAR MUCHOS pedidos.
     */
    public function pedidos()
    {
        // La llave foránea 'empleado_id' está en la tabla 'pedidos'.
        return $this->hasMany(Pedido::class, 'empleado_id');
    }
}