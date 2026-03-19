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
        Schema::create('materiales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inmobiliarias_id')->constrained();
            $table->string('nombre', 100);
            $table->text('descripcion')->nullable();
            $table->decimal('importe', total: 12, places: 2);

            $table->string('disk')->comment('Origen');
            $table->string('url')->comment('Ubicacion imagen');

            $table->char('estatus', 1)->default(1)->comment('0) Inactivo; 1) Activo;');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materiales');
    }
};
