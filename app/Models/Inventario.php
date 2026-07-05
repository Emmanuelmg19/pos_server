<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    protected $table = 'inventario';

    protected $fillable = ['producto_id', 'cantidad_disponible', 'ubicacion'];

    // No es una relación Eloquent real (distinto motor de BD).
    // Se resuelve manualmente en el servicio: Producto::find($this->producto_id)
    public function producto(): ?Producto
    {
        return Producto::find($this->producto_id);
    }
}
