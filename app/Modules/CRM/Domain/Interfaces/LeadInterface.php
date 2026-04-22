<?php

namespace Modules\CRM\Domain\Interfaces;

use Modules\CRM\Domain\Entities\LeadEntity;

interface LeadInterface
{
    public function list(): array;
    public function create(LeadEntity $entity): LeadEntity;
    public function findById(int $id): ?LeadEntity;
    public function update(LeadEntity $entity): LeadEntity;
    public function delete(int $id): bool;
}
