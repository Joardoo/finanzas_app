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
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            // Relación: La cuenta pertenece a un usuario
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->string('name'); // Ej: "Banco Nacional"
            $table->string('type'); // Ej: "banco", "efectivo"
            $table->decimal('balance', 15, 2)->default(0); // Saldo inicial
            $table->string('color')->nullable(); // Para ponerle un color bonito en la web
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
