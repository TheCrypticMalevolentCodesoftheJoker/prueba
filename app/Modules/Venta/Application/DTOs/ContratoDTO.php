<?php

namespace Modules\Venta\Application\DTOs;

class ContratoDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $codigo,
        public readonly int $clienteId,
        public readonly string $tipoServicio,
        public readonly ?string $descripcion,
        public readonly string $fechaFirma,
        public readonly string $fechaVencimiento,
        public readonly float $montoTotal,
        public readonly string $estado,
    ) {}
}
