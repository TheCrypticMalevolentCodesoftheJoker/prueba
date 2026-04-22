<?php

namespace Modules\CRM\Presentation\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ClienteResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'             => $this->id,
            'lead_id'        => $this->leadId,
            'ruc'            => $this->ruc,
            'razon_social'   => $this->razonSocial,
            'tipo_cliente'   => $this->tipoCliente,
            'direccion'      => $this->direccion,
            'pais'           => $this->pais,
            'departamento'   => $this->departamento,
            'provincia'      => $this->provincia,
            'distrito'       => $this->distrito,
            'web'            => $this->web,
            'sector'         => $this->sector,
            'referencia'     => $this->referencia,
            'cargo_contacto' => $this->cargoContacto,
            'area_contacto'  => $this->areaContacto,
            'linkedin'       => $this->linkedin,
            'facebook'       => $this->facebook,
            'twitter'        => $this->twitter,
            'instagram'      => $this->instagram,
            'estado'         => $this->estado,
        ];
    }
}
