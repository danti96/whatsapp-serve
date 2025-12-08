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
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();


            // referencia a la conversación
            $table->foreignId('chat_id')
                ->constrained('chats')
                ->onDelete('cascade');

            // rol del mensaje (system, user, assistant)
            $table->enum('role', ['system', 'user', 'assistant']);

            // mensaje original
            $table->longText('content');

            // tokens usados por OpenAI (opcional)
            $table->integer('prompt_tokens')->nullable();
            $table->integer('completion_tokens')->nullable();
            $table->integer('total_tokens')->nullable();

            // guardar respuesta raw de OpenAI para auditoría/debug
            $table->json('openai_raw')->nullable();



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};
