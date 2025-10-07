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
        Schema::create('citas', function (Blueprint $table) {
            $table->id(); 
            $table->unsignedBigInteger('usuario_id')->nullable(); 
            $table->unsignedBigInteger('categoria_id')->nullable(); 
            $table->date('fecha_cita')->nullable(); 
            $table->string('hora_cita', 10)->nullable(); 
            $table->string('sede', 50)->nullable(); 
            $table->text('nota')->nullable(); 
            $table->text('asunto')->nullable(); 
            $table->string('estado', 50)->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
