<?php

namespace Modules\Inventario\Domain\Entities;

class MaterialEntity
{
    public function __construct(
        public readonly ?int $id,
        public string $codigo,
        public string $nombre,
        public string $unidadMedida,
    ) {}
}
