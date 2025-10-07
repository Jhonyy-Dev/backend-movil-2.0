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
        Schema::create('migracions', function (Blueprint $table) {
            $table->id(); 
            $table->unsignedBigInteger('usuario_id')->nullable(); 
            $table->date('fecha_audiencia')->nullable();
            $table->integer('dias_corte')->nullable();
            $table->date('fecha_envio_asilo')->nullable();
            $table->date('fecha_permiso_trabajo')->nullable();
            $table->string('estado_caso', 250)->nullable();
            $table->string('estado_asilo', 250)->nullable();
            $table->date('fecha_cumple_asilo')->nullable();
            $table->text('nota')->nullable();
            $table->integer('dias_recordatorios')->nullable();
            $table->integer('direccion_id')->nullable();
            $table->string('tracking')->nullable();
            $table->string('direccion_usial')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('migracions');
    }
};
