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
        Schema::create('propiedades_periodicidades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('propiedades_id')->constrained();
            $table->foreignId('periodicidades_id')->constrained();
            $table->decimal('importe', total: 12, places: 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('propiedades_periodicidades');
    }
};
