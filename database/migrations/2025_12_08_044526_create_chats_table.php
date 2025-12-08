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
        Schema::create('chats', function (Blueprint $table) {
            $table->id();

            // usuario dueño de la conversación (nullable si es anónimo)
            $table->foreignId('user_id')->nullable()
                ->constrained()->onDelete('set null');

            // título automático o personalizado de la conversación
            $table->string('title')->nullable();

            // modelo utilizado (ej: o3-mini, o1, etc)
            $table->string('model', 50)->default('o3-mini');

            // estado general (activo, finalizado)
            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chats');
    }
};
