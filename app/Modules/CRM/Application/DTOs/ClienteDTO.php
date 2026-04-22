<?php

namespace Modules\CRM\Application\DTOs;

class ClienteDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $leadId,
        public readonly string $ruc,
        public readonly string $razonSocial,
        public readonly string $tipoCliente,
        public readonly ?string $direccion,
        public readonly ?string $pais,
        public readonly ?string $departamento,
        public readonly ?string $provincia,
        public readonly ?string $distrito,
        public readonly ?string $web,
        public readonly ?string $sector,
        public readonly ?string $referencia,
        public readonly ?string $cargoContacto,
        public readonly ?string $areaContacto,
        public readonly ?string $linkedin,
        public readonly ?string $facebook,
        public readonly ?string $twitter,
        public readonly ?string $instagram,
        public readonly string $estado,
    ) {}
}
