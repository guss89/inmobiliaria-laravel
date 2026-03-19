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
        Schema::create('inmobiliarias', function (Blueprint $table) {
            $table->id();
            $table->string('acronimo', 20);
            $table->string('nombre', 100);
            $table->string('domicilio')->nullable();
            $table->string('url')->nullable()->comment('Link ubicacion de inmobiliaria');
            $table->text('nosotros')->nullable();
            $table->text('mision')->nullable();
            $table->text('vision')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inmobiliarias');
    }
};
