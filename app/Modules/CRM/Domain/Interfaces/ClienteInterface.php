<?php

namespace Modules\CRM\Domain\Interfaces;

use Modules\CRM\Domain\Entities\ClienteEntity;

interface ClienteInterface
{
    public function list(): array;
    public function create(ClienteEntity $entity): ClienteEntity;
    public function findById(int $id): ?ClienteEntity;
    public function update(ClienteEntity $entity): ClienteEntity;
    public function delete(int $id): bool;
}
