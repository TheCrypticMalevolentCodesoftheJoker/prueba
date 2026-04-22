<?php

namespace Modules\Venta\Domain\Entities;

class ContratoEntity
{
    public function __construct(
        public readonly ?int $id,
        public string $codigo,
        public int $clienteId,
        public string $tipoServicio,
        public ?string $descripcion,
        public string $fechaFirma,
        public string $fechaVencimiento,
        public float $montoTotal,
        public string $estado,
    ) {}

    public function activar(): void   { $this->estado = 'activo'; }
    public function vencer(): void    { $this->estado = 'vencido'; }
    public function cancelar(): void  { $this->estado = 'cancelado'; }
    public function completar(): void { $this->estado = 'completado'; }
}
