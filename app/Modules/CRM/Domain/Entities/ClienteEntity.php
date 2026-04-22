<?php

namespace Modules\CRM\Domain\Entities;

class ClienteEntity
{
    public function __construct(
        public readonly ?int $id,
        public int $leadId,
        public string $ruc,
        public string $razonSocial,
        public string $tipoCliente,
        public ?string $direccion,
        public ?string $pais,
        public ?string $departamento,
        public ?string $provincia,
        public ?string $distrito,
        public ?string $web,
        public ?string $sector,
        public ?string $referencia,
        public ?string $cargoContacto,
        public ?string $areaContacto,
        public ?string $linkedin,
        public ?string $facebook,
        public ?string $twitter,
        public ?string $instagram,
        public string $estado,
    ) {}

    public function activar(): void    { $this->estado = 'activo'; }
    public function inactivar(): void  { $this->estado = 'inactivo'; }
}
