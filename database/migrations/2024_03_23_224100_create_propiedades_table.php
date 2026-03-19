<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('propiedades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inmobiliarias_id')->constrained();
            $table->foreignId('tipo_propiedades_id')->constrained();
            $table->foreignId('regimenes_id')->constrained();
            $table->foreignId('modalidades_id')->constrained();

            $table->string('slug')->unique();
            $table->string('nombre', 100);

            $table->string('domicilio');
            $table->text('url')->nullable()->comment('Link ubicacion de propiedad');

            $table->string('area',10)->nullable()->comment('Metros cuadrados');
            $table->text('caracteristicas')->nullable();

            $table->char('favorito', 1)->default(0)->comment('0) Default; 1) Mostrar en Sliders de inicio;');
            $table->char('estatus', 1)->default(1)->comment('0) Inactivo; 1) Activo;'); //Diferente a eliminar
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('propiedades');
    }
};
