<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Importar HasFactory
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    /**
     * CORRECIÓN 1: CRÍTICO
     * El nombre de la tabla en tu dump.sql es 'pedidos' (todo en minúscula).
     */
    protected $table = 'pedidos';

    /**
     * CORRECIÓN 2: TIMESTAMPS
     * Tu tabla no usa 'created_at' / 'updated_at'.
     * Usa 'fecha_pedido' en lugar de 'created_at' y no tiene 'updated_at'.
     * Le decimos a Laravel que use 'fecha_pedido' como fecha de creación
     * y que no busque una fecha de actualización.
     */
    const CREATED_AT = 'fecha_pedido'; // Usa 'fecha_pedido' en lugar de 'created_at'
    const UPDATED_AT = null;           // No hay columna 'updated_at'

    /**
     * CORRECIÓN 3:
     * Definir los campos que se pueden llenar masivamente.
     */
    protected $fillable = [
        'estado',
        'total',
        'cliente_id',
        'empleado_id',
        // 'fecha_pedido' se maneja automáticamente (ver CORRECIÓN 2)
    ];

    /**
     * CORRECIÓN 4:
     * Definir los 'casts' para que los datos se manejen correctamente.
     */
    protected $casts = [
        'total' => 'decimal:2',         // Trata el total como decimal
        'fecha_pedido' => 'datetime', // Trata la fecha como un objeto DateTime
    ];

    // --- RELACIONES (Basadas en tu dump.sql) ---

    /**
     * CORRECIÓN 5:
     * Un pedido PERTENECE A un cliente.
     */
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    /**
     * CORRECIÓN 6:
     * Un pedido (opcionalmente) PERTENECE A un empleado.
     */
    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }

    /**
     * CORRECIÓN 7:
     * Un pedido tiene MUCHOS productos (a través de la tabla pivote).
     */
    public function productos()
    {
        return $this->belongsToMany(
            Producto::class,       // Modelo final
            'pedido_productos',  // Tabla pivote
            'pedido_id',         // Llave de Este modelo (Pedido)
            'producto_id'        // Llave del Otro modelo (Producto)
        )
        // Incluimos los campos extra de la tabla pivote que queramos ver
        ->withPivot('cantidad', 'precio_unitario');
    }
}