<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Importar HasFactory
use Illuminate\Database\Eloquent\Model;

class PedidoProducto extends Model
{
    use HasFactory;

    /**
     * CORRECIÓN 1: CRÍTICO
     * El nombre de la tabla en tu dump.sql es 'pedido_productos' (todo en minúscula).
     */
    protected $table = 'pedido_productos';

    /**
     * CORRECIÓN 2: CRÍTICO
     * Tu tabla pivote NO tiene columnas 'created_at' y 'updated_at'.
     */
    public $timestamps = false;

    /**
     * CORRECIÓN 3:
     * Definir los campos que se pueden llenar al crear la relación.
     */
    protected $fillable = [
        'pedido_id',
        'producto_id',
        'cantidad',
        'precio_unitario',
    ];

    /**
     * RECOMENDADO:
     * Definir los 'casts' para los datos.
     */
    protected $casts = [
        'precio_unitario' => 'decimal:2',
        'cantidad' => 'integer',
    ];

    // --- RELACIONES (Opcional, pero muy útil) ---

    /**
     * Obtiene el pedido al que pertenece este item.
     */
    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }

    /**
     * Obtiene el producto al que pertenece este item.
     */
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }
}