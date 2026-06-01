<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabela principal de vendas
        Schema::create('vendas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('id_endereco')->constrained('enderecos')->onDelete('cascade');
            $table->decimal('valor_total', 10, 2);
            $table->timestamps();
            $table->softDeletes();
        });

        // Tabela pivot venda <-> produto (N:N)
        Schema::create('venda_produto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_venda')->constrained('vendas')->onDelete('cascade');
            $table->foreignId('id_produto')->constrained('produtos')->onDelete('cascade');
            $table->integer('quantidade');
            $table->decimal('subtotal', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('venda_produto');
        Schema::dropIfExists('vendas');
    }
};