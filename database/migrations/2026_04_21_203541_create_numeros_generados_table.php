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
        Schema::create('numeros_generados', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ejecucion_generador_id')
                ->constrained('ejecuciones_generador')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->unsignedInteger('iteracion');
            $table->unsignedBigInteger('valor_entero');
            $table->decimal('valor_normalizado', 12, 8);
            $table->integer('valor_rango')->nullable();

            $table->timestamps();

            $table->unique(['ejecucion_generador_id', 'iteracion'], 'uq_numeros_ejecucion_iteracion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('numeros_generados');
    }
};
