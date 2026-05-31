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
        Schema::create('fotos_produto', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 255);
            $table->string('caminho', 500);
            $table->boolean('capa')->default(false);
            $table->foreignId('id_produto')->constrained('produtos', 'id');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fotos_produto');
    }
};
