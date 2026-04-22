<?php

namespace Modules\Inventario\Presentation\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AlmacenResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'           => $this->id,
            'codigo'       => $this->codigo,
            'nombre'       => $this->nombre,
            'tipo_almacen' => $this->tipoAlmacen,
            'ubicacion'    => $this->ubicacion,
            'stock_minimo' => $this->stockMinimo,
            'stock_maximo' => $this->stockMaximo,
            'alerta_stock' => $this->alertaStock,
            'estado'       => $this->estado,
        ];
    }
}
