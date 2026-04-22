<?php

namespace Modules\CRM\Domain\Entities;

class LeadEntity
{
    public function __construct(
        public readonly ?int $id,
        public string $nombre,
        public string $apellido,
        public ?string $empresa,
        public string $correo,
        public ?string $telefono,
        public string $fuente,
        public string $estado,
    ) {}

    public function convertir(): void { $this->estado = 'convertido'; }
    public function contactar(): void { $this->estado = 'contactado'; }
    public function calificar(): void { $this->estado = 'calificado'; }
    public function perder(): void    { $this->estado = 'perdido'; }
}
