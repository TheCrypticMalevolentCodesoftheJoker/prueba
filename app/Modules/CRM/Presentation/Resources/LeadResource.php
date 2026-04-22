<?php

namespace Modules\CRM\Presentation\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LeadResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'       => $this->id,
            'nombre'   => $this->nombre,
            'apellido' => $this->apellido,
            'empresa'  => $this->empresa,
            'correo'   => $this->correo,
            'telefono' => $this->telefono,
            'fuente'   => $this->fuente,
            'estado'   => $this->estado,
        ];
    }
}
