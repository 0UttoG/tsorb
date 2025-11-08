<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;
    
    /**
     * CORRECIÓN CRÍTICA:
     * El nombre de la tabla en tu dump.sql es 'productos' (todo en minúscula).
     * El nombre 'Productos' fallará en servidores Linux.
     */
    protected $table = 'productos'; // Corregido de 'Productos'

    /**
     * CORRECTO:
     * Tu tabla no tiene created_at/updated_at.
     */
    public $timestamps = false;

    /**
     * CORRECTO:
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'categoria_id',
    ];

    /**
     * RECOMENDADO:
     * Definir los 'casts' para que el precio se maneje como un número
     * y no como un string, lo cual previene errores de cálculo.
     */
    protected $casts = [
        'precio' => 'decimal:2', // Trata el precio como un número decimal con 2 decimales
        'stock' => 'integer',
    ];

    // --- RELACIONES ---

    /**
     * CORRECTO:
     * Un producto PERTENECE A una categoría.
     */
    public function categoria()
    {
        // La llave foránea 'categoria_id' es adivinada correctamente por Laravel,
        // pero la especificamos para mayor claridad.
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    /**
     * NUEVO (NECESARIO PARA TUS PEDIDOS):
     * Un producto puede estar en MUCHOS pedidos.
     * La relación es a través de la tabla pivote 'pedido_productos'.
     */
    public function pedidos()
    {
        return $this->belongsToMany(
            Pedido::class,       // Modelo final al que queremos llegar
            'pedido_productos',  // Nombre de la tabla pivote
            'producto_id',       // Llave foránea de Este modelo (Producto) en la tabla pivote
            'pedido_id'          // Llave foránea del Otro modelo (Pedido) en la tabla pivote
        );
    }
}