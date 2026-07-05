<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Producto extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'productos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'categoria',
        'precio',
        'activo',
        'atributos',
        'imagenes',
    ];

    protected $casts = [
        'precio' => 'float',
        'activo' => 'boolean',
        'atributos' => 'array',
        'imagenes' => 'array',
    ];
}
