<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class periodoEscolar extends Model
{
    use HasFactory;
    protected $table = 'periodoEscolar';

    protected $fillable = [
'periodo',
'identificacion_larga',
'identificacion_corta',
'fecha_inicio',
'fecha_termino',
'inicio_vacacional_ss',
'termino_vacacional_ss',
'num_dias_clase',
'inicio_especial',
'fin_especial',
'cierre_horarios',
'cierre_seleccion',
'inicio_enc_estudiantil',
'fin_enc_estudiantil',
'inicio_sele_alumnos',
'fin_sele_alumnos',
'inicio_vacacional',
'termino_vacacional',
'parcial1_inicio',
'parcial1_fin',
'parcial2_inicio',
'parcial2_fin',
'parcial3_inicio',
'parcial3_fin',
'filtro',
'nota_resp',
'nota',
'inicio_cal_docentes',
'fin_cal_docentes',
    
];
    protected $casts = [
        'fecha_inicio' => 'dateTime',
        'fecha_termino' => 'dateTime',
        'inicio_vacacional_ss' => 'dateTime',
        'termino_vacacional_ss' => 'dateTime',
        'inicio_especial' => 'dateTime',
        'fin_especial' => 'dateTime',
        'inicio_enc_estudiantil' => 'dateTime',
        'fin_enc_estudiantil' => 'dateTime',
        'inicio_sele_alumnos' => 'dateTime',
        'fin_sele_alumnos' => 'dateTime',
        'inicio_vacacional' => 'dateTime',
        'termino_vacacional' => 'dateTime',
        'parcial1_inicio' => 'dateTime',
        'parcial1_fin' => 'dateTime',
        'parcial2_inicio' => 'dateTime',
        'parcial2_fin' => 'dateTime',
        'parcial3_inicio' => 'dateTime',
        'parcial3_fin' => 'dateTime',
        'inicio_cal_docentes' => 'dateTime',
        'fin_cal_docentes' => 'dateTime',
    ];
}
