<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = [
        'nombre',
        'unidad',
        'cantidad',
        'stock_minimo',
        'imagen',
        'categoria_id'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    // Verifica si el producto necesita comprarse
    public function necesitaCompra()
    {
        return $this->cantidad <= $this->stock_minimo;
    }

    // Cuánto hace falta para llegar al stock mínimo
    public function cantidadFaltante()
    {
        return max(0, $this->stock_minimo - $this->cantidad);
    }
}
