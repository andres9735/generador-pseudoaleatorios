<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alturas_generadas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ejecucion_distribucion_normal_id')
                ->constrained('ejecuciones_distribucion_normal')
                ->cascadeOnDelete();

            $table->unsignedInteger('iteracion');

            $table->decimal('u1', 12, 6);
            $table->decimal('u2', 12, 6);
            $table->decimal('z', 12, 6);
            $table->decimal('altura', 12, 4);

            $table->timestamps();

            $table->unique(
                ['ejecucion_distribucion_normal_id', 'iteracion'],
                'altura_generada_iteracion_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alturas_generadas');
    }
};
