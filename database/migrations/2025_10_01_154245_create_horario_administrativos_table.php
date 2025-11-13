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
        Schema::create('horarios_administrativos', function (Blueprint $table) {
            $table->id();
            $table->string('periodo',5);
            $table->string('rfc',13);
            $table->dateTime('vigencia_inicio');
            $table->dateTime('vigencia_fin')->nullable();
            $table->integer('consecutivo_admvo');
            $table->string('tipo_control',1)->nullable();
            $table->string('status_horario',1)->nullable();
            $table->string('descripcion_horario',100); 
            $table->timestamps();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('horarios_administrativos');
    }
};
