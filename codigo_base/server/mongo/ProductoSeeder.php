<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        Producto::insert([
            [
                'nombre' => 'Playera cuello redondo',
                'descripcion' => 'Playera de algodón 100%',
                'categoria' => 'ropa',
                'precio' => 249.00,
                'activo' => true,
                'atributos' => ['talla' => 'M', 'color' => 'azul', 'material' => 'algodón'],
                'imagenes' => ['https://cdn.pos.local/playera-azul.jpg'],
            ],
            [
                'nombre' => 'Agua mineral 600ml',
                'descripcion' => 'Agua mineral sin gas',
                'categoria' => 'bebidas',
                'precio' => 18.50,
                'activo' => true,
                'atributos' => ['volumen_ml' => 600, 'retornable' => false],
                'imagenes' => ['https://cdn.pos.local/agua-600.jpg'],
            ],
            [
                'nombre' => 'Audífonos inalámbricos',
                'descripcion' => 'Audífonos bluetooth con estuche de carga',
                'categoria' => 'electronica',
                'precio' => 599.00,
                'activo' => true,
                'atributos' => ['garantia_meses' => 12, 'bluetooth' => true, 'bateria_horas' => 20],
                'imagenes' => ['https://cdn.pos.local/audifonos.jpg'],
            ],
        ]);
    }
}
