<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ejecuciones_distribucion_normal', function (Blueprint $table) {
            $table->id();

            $table->json('semillas_json');
            $table->unsignedInteger('k');
            $table->unsignedInteger('modulo');

            $table->unsignedInteger('cantidad_alturas');
            $table->unsignedInteger('cantidad_ri');

            $table->decimal('media_teorica', 12, 4);
            $table->decimal('desvio_teorico', 12, 4);
            $table->decimal('varianza_teorica', 12, 4);

            $table->decimal('media_simulada', 12, 4);
            $table->decimal('varianza_simulada', 12, 4);
            $table->decimal('desvio_simulado', 12, 4);
            $table->decimal('minimo', 12, 4);
            $table->decimal('maximo', 12, 4);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ejecuciones_distribucion_normal');
    }
};
