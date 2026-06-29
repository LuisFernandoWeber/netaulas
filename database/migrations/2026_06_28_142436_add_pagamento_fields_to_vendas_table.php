<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('vendas', function (Blueprint $table) {
        $table->string('status_pagamento')->default('pendente');
        $table->string('cacapay_transaction_id')->nullable();
    });
}

public function down(): void
{
    Schema::table('vendas', function (Blueprint $table) {
        $table->dropColumn(['status_pagamento', 'cacapay_transaction_id']);
    });
}
};
