<?php

namespace Modules\Inventario\Application\UseCases;

use Modules\Inventario\Domain\Entities\MaterialEntity;
use Modules\Inventario\Domain\Interfaces\MaterialInterface;

class MaterialUseCase
{
    public function __construct(private MaterialInterface $repo) {}

    public function list(): array
    {
        return $this->repo->list();
    }

    public function create(array $data): MaterialEntity
    {
        $entity = new MaterialEntity(
            id:           null,
            codigo:       $this->repo->generateCode(),
            nombre:       $data['nombre'],
            unidadMedida: $data['unidad_medida'],
        );
        return $this->repo->create($entity);
    }

    public function findById(int $id): MaterialEntity
    {
        $entity = $this->repo->findById($id);
        if (!$entity) throw new \Exception('Material no encontrado', 404);
        return $entity;
    }

    public function update(int $id, array $data): MaterialEntity
    {
        $entity = $this->repo->findById($id);
        if (!$entity) throw new \Exception('Material no encontrado', 404);

        $entity->nombre       = $data['nombre']        ?? $entity->nombre;
        $entity->unidadMedida = $data['unidad_medida'] ?? $entity->unidadMedida;

        return $this->repo->update($entity);
    }

    public function delete(int $id): void
    {
        if (!$this->repo->findById($id)) throw new \Exception('Material no encontrado', 404);
        $this->repo->delete($id);
    }
}
