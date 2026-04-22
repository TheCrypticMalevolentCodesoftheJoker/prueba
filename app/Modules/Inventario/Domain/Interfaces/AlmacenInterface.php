<?php

namespace Modules\Inventario\Domain\Interfaces;

use Modules\Inventario\Domain\Entities\AlmacenEntity;

interface AlmacenInterface
{
    public function list(): array;
    public function create(AlmacenEntity $entity): AlmacenEntity;
    public function findById(int $id): ?AlmacenEntity;
    public function update(AlmacenEntity $entity): AlmacenEntity;
    public function delete(int $id): bool;
    public function generateCode(): string;
}
