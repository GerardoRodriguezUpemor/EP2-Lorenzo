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
        Schema::create('trayectos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('tipo', ['ENTRADA', 'SALIDA']); // Hacia donde va
            $table->enum('tipo_inicio', ['MANUAL', 'AUTOMATICO']);
            $table->timestamp('hora_inicio')->useCurrent();
            $table->timestamp('hora_limite')->nullable(); // Hora en que debe sonar la alarma
            $table->enum('metodo_cierre', ['WIFI_CASA', 'WIFI_UNI', 'SENSOR', 'MANUAL'])->nullable();
            $table->enum('estatus', ['ACTIVO', 'COMPLETADO', 'ALERTA', 'CANCELADO'])->default('ACTIVO');
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trayectos');
    }
};
