<?php

namespace App\Http\Controllers;

use App\Models\Trayecto;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TrayectoController extends Controller
{
    // POST /api/trayectos/iniciar
    public function iniciar(Request $request)
    {
        $user = $request->user();
        $perfil = $user->perfil;

        $trayecto = Trayecto::create([
            'user_id' => $user->id,
            'tipo' => $request->tipo, // ENTRADA o SALIDA
            'tipo_inicio' => $request->tipo_inicio, // MANUAL o AUTOMATICO
            'hora_inicio' => Carbon::now(),
            'hora_limite' => Carbon::now()->addMinutes($perfil->tiempo_habitual),
            'estatus' => 'ACTIVO'
        ]);

        return response()->json(['message' => 'Trayecto iniciado', 'data' => $trayecto], 201);
    }

    // PUT /api/trayectos/{id}/cancelar
    public function cancelar($id)
    {
        $trayecto = Trayecto::findOrFail($id);
        $trayecto->update(['estatus' => 'CANCELADO']);

        return response()->json(['message' => 'Trayecto cancelado con éxito']);
    }

    // PUT /api/trayectos/{id}/verificar-llegada
    public function verificarLlegada(Request $request, $id)
    {
        $trayecto = Trayecto::findOrFail($id);
        
        $trayecto->update([
            'estatus' => 'COMPLETADO',
            'metodo_cierre' => $request->metodo_cierre // WIFI_CASA, WIFI_UNI, SENSOR, MANUAL
        ]);

        return response()->json(['message' => 'Llegada confirmada. Estás a salvo.']);
    }

    // GET /api/trayectos/{id}
    public function show($id)
    {
        return Trayecto::with('user')->findOrFail($id);
    }
}
