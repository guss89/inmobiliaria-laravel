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
        Schema::create('propiedades_imagenes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('propiedades_id')->constrained();
            $table->string('disk')->comment('Origen');
            $table->string('url')->comment('Ubicacion imagen');
            $table->char('type',1)->default(1)->comment('1)Generales; 2)Listado; 3)Slider');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('propiedades_imagenes');
    }
};
