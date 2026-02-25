<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trayecto extends Model
{
    protected $fillable = ['user_id', 'tipo', 'tipo_inicio', 'hora_inicio', 'hora_limite', 'metodo_cierre', 'estatus'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
