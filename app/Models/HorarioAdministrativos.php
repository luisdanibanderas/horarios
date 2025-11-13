<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HorarioAdministrativos extends Model
{
    use HasFactory;
    protected $table = 'horarios_administrativos';

    protected $primarykey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';
    
    protected $fillable = [
    'periodo',
    'rfc',
    'vigencia_inicio',
    'vigencia_fin',
    'consecutivo_admvo',
    'tipo_control',
    'status_horario',
    'descripcion_horario',
    ];
    
    public $timestamps = false;

    protected $casts = [  
    'vigencia_inicio' => 'date',
    'vigencia_fin' => 'date',
    ];
}
