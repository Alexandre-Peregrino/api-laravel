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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users'); // Removido 'column:'
            $table->string('type');
            $table->boolean('paid'); // Removido 'column:'
            $table->decimal('value', 10, 2); // Removido 'column:', 'total:' e 'places:'
            $table->dateTime('payment_date')->nullable(); // Removido 'column:' e corrigido para dateTime
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
