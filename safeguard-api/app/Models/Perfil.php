<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perfil extends Model
{
    protected $table = 'perfiles';
    protected $fillable = ['user_id', 'tiempo_habitual', 'mac_wifi_casa', 'mac_wifi_uni', 'tel_emergencia_1', 'tel_emergencia_2', 'inicio_automatico'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
