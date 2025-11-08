<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    /**
     * CORRECIÓN CRÍTICA:
     * El nombre de la tabla en tu dump.sql es 'categorias' (todo en minúscula).
     * El nombre 'Categorias' fallará en servidores Linux.
     */
    protected $table = 'categorias'; // Corregido de 'Categorias'

    /**
     * CORRECTO:
     * Tu tabla no tiene created_at/updated_at.
     */
    public $timestamps = false;

    /**
     * CORRECTO:
     * Los campos que se pueden rellenar.
     */
    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    /**
     * CORRECTO:
     * Una categoría tiene muchos productos.
     */
    public function productos()
    {
        // Es buena práctica especificar la llave foránea,
        // que en la tabla 'productos' se llama 'categoria_id'.
        return $this->hasMany(Producto::class, 'categoria_id');
    }
}