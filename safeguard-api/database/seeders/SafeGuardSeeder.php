<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SafeGuardSeeder extends Seeder
{
    public function run(): void
    {
        // Datos de ejemplo para los 7 registros
        $nombres = ['Gerardo Rodriguez', 'Luz Elena', 'Gerardo Ayon', 'Ana Martinez', 'Carlos Solis', 'Elena Torres', 'Marcos Ruiz'];
        
        for ($i = 0; $i < 7; $i++) {
            // 1. Crear Usuario (Alumno)
            $userId = DB::table('users')->insertGetId([
                'name' => $nombres[$i],
                'email' => 'matricula' . (2020 + $i) . '@upemor.edu.mx',
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 2. Crear Perfil para ese Alumno
            DB::table('perfiles')->insert([
                'user_id' => $userId,
                'tiempo_habitual' => rand(20, 60), // Entre 20 y 60 min
                'mac_wifi_casa' => '00:1A:2B:3C:4D:' . $i . 'E',
                'mac_wifi_uni' => 'AA:BB:CC:DD:EE:FF',
                'tel_emergencia_1' => '777123456' . $i,
                'tel_emergencia_2' => '777987654' . $i,
                'inicio_automatico' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 3. Crear un Trayecto de prueba
            DB::table('trayectos')->insert([
                'user_id' => $userId,
                'tipo' => $i % 2 == 0 ? 'ENTRADA' : 'SALIDA',
                'tipo_inicio' => 'MANUAL',
                'hora_inicio' => now(),
                'hora_limite' => now()->addMinutes(45),
                'metodo_cierre' => $i < 3 ? 'WIFI_UNI' : null, // Los primeros 3 ya llegaron
                'estatus' => $i < 3 ? 'COMPLETADO' : 'ACTIVO',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}