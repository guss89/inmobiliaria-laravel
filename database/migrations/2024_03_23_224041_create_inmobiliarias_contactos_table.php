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
        Schema::create('inmobiliarias_contactos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inmobiliarias_id')->constrained();
            $table->foreignId('tipo_contactos_id')->constrained();
            $table->string('contacto', 50);
            $table->string('url')->nullable()->comment('Link de contacto en caso de aplicar');
            $table->char('estatus', 1)->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inmobiliarias_contactos');
    }
};
