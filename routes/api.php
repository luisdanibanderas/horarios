<?php

namespace App\Models;

use App\Http\Controllers\HorariosAdministrativosController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\HorariosAdministrativos;
use Illuminate\Http\Request;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Rutas de API para Aseguradoras
Route::apiResource('HorariosAdministrativos', HorariosAdministrativos::class);
/*class Aseguradora extends Model
{
    use HasFactory;

    protected $table = 'Horarios Administrativos';
    protected $primaryKey = 'periodo';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'periodo',
        'rfc',
        'vigencia_inicio',
        'vigencia_fin',
        'consecutivo_admvo',
        'tipo_control',
        'status_horario',
    ];

    protected $casts = [
        'vigencia_inicio' => 'datetime',
        'vigencia_fin' => 'datetime',
    ];
}
*/