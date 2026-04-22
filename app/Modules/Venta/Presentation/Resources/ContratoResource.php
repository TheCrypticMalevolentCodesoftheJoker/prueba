<?php

namespace Modules\Venta\Presentation\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ContratoResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'               => $this->id,
            'codigo'           => $this->codigo,
            'cliente_id'       => $this->clienteId,
            'tipo_servicio'    => $this->tipoServicio,
            'descripcion'      => $this->descripcion,
            'fecha_firma'      => $this->fechaFirma,
            'fecha_vencimiento'=> $this->fechaVencimiento,
            'monto_total'      => $this->montoTotal,
            'estado'           => $this->estado,
        ];
    }
}
