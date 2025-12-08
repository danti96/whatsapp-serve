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
        Schema::create('perfiles_bienestar_estudiantil', function (Blueprint $table) {
            $table->id();

            // usuario dueño de la conversación (nullable si es anónimo)
            $table->foreignId('user_id')->nullable()
                ->constrained()->onDelete('set null');

            $table->string('nombres', 120);
            $table->string('apellidos', 120);

            $table->integer('edad')->nullable();

            $table->date('fecha_nacimiento')->nullable();

            $table->enum('genero', [
                'masculino',
                'femenino',
                'otro',
                'prefiero_no_decir'
            ])->nullable();

            $table->string('carrera_programa', 150)->nullable();

            // Estado emocional actual: opción seleccionada
            $table->string('estado_emocional_actual', 150)->nullable();

            // Situaciones que afectan su bienestar: texto libre
            $table->text('situaciones_afectan')->nullable();

            // Tipo de apoyo requerido
            $table->string('tipo_apoyo', 150)->nullable();

            $table->timestamps();
            $table->softDeletes(); // por si deseas recuperar registros

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfiles_bienestar_estudiantil');
    }
};
