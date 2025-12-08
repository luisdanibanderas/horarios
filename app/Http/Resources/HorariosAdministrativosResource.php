<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HorariosAdministrativosResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [

            //'HorariosAdministrativos' => $this->HorariosAdministrativos,
            'periodo' => $this->periodo,
            'rfc' => $this->rfc,
            'vigencia_inicio' => $this->vigencia_inicio->format('Y-m-d H:i:s'),
            'vigencia_fin' => $this->vigencia_fin->format('Y-m-d H:i:s'),
            'consecutivo_admvo' => $this->consecutivo_admvo,
            'tipo_control' => $this->tipo_control,
            'status_horario' => $this->status_horario,
        ];
    }
}
