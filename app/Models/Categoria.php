<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $fillable = ['nombre', 'color'];

    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}
