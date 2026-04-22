<?php

namespace Modules\Inventario\Presentation\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MaterialResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'            => $this->id,
            'codigo'        => $this->codigo,
            'nombre'        => $this->nombre,
            'unidad_medida' => $this->unidadMedida,
        ];
    }
}
