<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class personal extends Model
{
    use HasFactory;
    protected $table = 'horario_administrativos';

    protected $fillable = [
'rfc',
'curp_empleado',
'no_tarjeta',
'apellidos_empleado',
'nombre_empleado',
'domicilio_empleado',
'telefono_empleado',
'sexo_empleado',
'estado_civil',
'fecha_titulacion',
'correo_electronico',
'fecha_cedula',
    ];

protected $casts = [  
    'fecha_titulacion' => 'dateTime'
];

}
