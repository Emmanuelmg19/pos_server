<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventario', function (Blueprint $table) {
            $table->id();
            // producto_id referencia el _id (ObjectId) del documento en MongoDB.
            // No es llave foránea real: la integridad se valida en la capa de servicio.
            $table->string('producto_id')->index();
            $table->unsignedInteger('cantidad_disponible')->default(0);
            $table->string('ubicacion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventario');
    }
};
