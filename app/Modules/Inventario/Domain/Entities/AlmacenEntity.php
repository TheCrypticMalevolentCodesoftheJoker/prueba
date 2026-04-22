<?php

namespace Modules\Inventario\Domain\Entities;

class AlmacenEntity
{
    public function __construct(
        public readonly ?int $id,
        public string $codigo,
        public string $nombre,
        public string $tipoAlmacen,
        public ?string $ubicacion,
        public int $stockMinimo,
        public int $stockMaximo,
        public bool $alertaStock,
        public string $estado,
    ) {}

    public function activar(): void   { $this->estado = 'activo'; }
    public function inactivar(): void { $this->estado = 'inactivo'; }
}
