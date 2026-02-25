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
            Schema::create('perfiles', function (Blueprint $table) {
                $table->id();
                // Vincula el perfil con el usuario. Si el usuario se borra, el perfil también.
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                
                $table->integer('tiempo_habitual'); // Minutos promedio que tarda el alumno
                $table->string('mac_wifi_casa')->nullable(); // Identificador red hogar
                $table->string('mac_wifi_uni')->nullable();  // Identificador red universidad
                $table->string('tel_emergencia_1');
                $table->string('tel_emergencia_2');
                $table->boolean('inicio_automatico')->default(true);
                
                $table->timestamps();
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfiles');
    }
};
