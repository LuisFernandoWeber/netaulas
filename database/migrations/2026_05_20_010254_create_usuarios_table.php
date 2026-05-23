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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 150);
            $table->string('cpf', 14)->unique();
            $table->string('rg', 20)->unique()->nullable();
            $table->date('data_nascimento');
            $table->string('telefone', 15)->nullable();
            $table->string('email', 200)->unique();
            $table->string('senha', 50);
            $table->softDeletes();
            $table->timestamps();
            $table->foreignId('id_nivel_acesso')->constrained('niveis_acesso', 'id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
