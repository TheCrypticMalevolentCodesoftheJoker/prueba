<?php

namespace Modules\Inventario\Domain\Interfaces;

use Modules\Inventario\Domain\Entities\MaterialEntity;

interface MaterialInterface
{
    public function list(): array;
    public function create(MaterialEntity $entity): MaterialEntity;
    public function findById(int $id): ?MaterialEntity;
    public function update(MaterialEntity $entity): MaterialEntity;
    public function delete(int $id): bool;
    public function generateCode(): string;
}
