<?php

namespace Modules\Venta\Domain\Interfaces;

use Modules\Venta\Domain\Entities\ContratoEntity;

interface ContratoInterface
{
    public function list(): array;
    public function create(ContratoEntity $entity): ContratoEntity;
    public function findById(int $id): ?ContratoEntity;
    public function update(ContratoEntity $entity): ContratoEntity;
    public function delete(int $id): bool;
    public function generateCode(): string;
}
