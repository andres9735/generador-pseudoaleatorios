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
        Schema::create('frecuencias_generadas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ejecucion_generador_id')
                ->constrained('ejecuciones_generador')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->integer('numero');
            $table->unsignedInteger('frecuencia_absoluta');
            $table->decimal('frecuencia_relativa', 10, 6);

            $table->timestamps();

            $table->unique(['ejecucion_generador_id', 'numero'], 'uq_frecuencias_ejecucion_numero');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('frecuencias_generadas');
    }
};
