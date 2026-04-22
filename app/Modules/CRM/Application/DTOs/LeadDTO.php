<?php

namespace Modules\CRM\Application\DTOs;

class LeadDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $nombre,
        public readonly string $apellido,
        public readonly ?string $empresa,
        public readonly string $correo,
        public readonly ?string $telefono,
        public readonly string $fuente,
        public readonly string $estado,
    ) {}
}
