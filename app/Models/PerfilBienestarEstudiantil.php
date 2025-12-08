<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PerfilBienestarEstudiantil extends Model
{
    use SoftDeletes;

    protected $table = 'perfiles_bienestar_estudiantil';

    protected $fillable = [
        'user_id',
        'nombres',
        'apellidos',
        'edad',
        'fecha_nacimiento',
        'genero',
        'carrera_programa',
        'estado_emocional_actual',
        'situaciones_afectan',
        'tipo_apoyo',
    ];
}
