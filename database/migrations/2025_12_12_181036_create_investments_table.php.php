<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // NUEVOS CAMPOS AÑADIDOS DIRECTAMENTE AQUÍ
            $table->foreignId('account_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('ticker')->nullable();
            $table->string('type')->default('variable'); // 'variable' o 'fixed'
            
            $table->decimal('invested_amount', 15, 2);
            $table->decimal('current_value', 15, 2);
            $table->date('date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investments');
    }
};