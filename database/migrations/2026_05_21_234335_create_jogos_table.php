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
        Schema::create('jogos', function (Blueprint $table) {
            $table->id();
            $table->string('id_jogo')->unique();
            $table->string('palavra_secreta', 5);
            $table->unsignedTinyInteger('tamanho_palavra')->default(5);
            $table->unsignedTinyInteger('tentativas_maximas')->default(6);
            $table->unsignedTinyInteger('tentativas_realizadas')->default(0);
            $table->boolean('encerrado')->default(false);
            $table->boolean('venceu')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jogos');
    }
};
