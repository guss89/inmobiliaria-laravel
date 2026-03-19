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
        Schema::create('tipo_contactos', function (Blueprint $table) {
            $table->id();
            $table->string('icono', 20)->nullable();
            $table->string('concepto', 20);
            $table->char('tipo', 1)->default(1)->comment('1) Redes Sociales; 2) Otros medios de contacto;');
            $table->char('estatus', 1)->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipo_contactos');
    }
};
