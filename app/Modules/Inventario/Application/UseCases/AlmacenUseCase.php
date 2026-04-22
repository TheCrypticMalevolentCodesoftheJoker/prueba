<?php

namespace Modules\Inventario\Application\UseCases;

use Modules\Inventario\Domain\Entities\AlmacenEntity;
use Modules\Inventario\Domain\Interfaces\AlmacenInterface;

class AlmacenUseCase
{
    public function __construct(private AlmacenInterface $repo) {}

    public function list(): array
    {
        return $this->repo->list();
    }

    public function create(array $data): AlmacenEntity
    {
        $entity = new AlmacenEntity(
            id:          null,
            codigo:      $this->repo->generateCode(),
            nombre:      $data['nombre'],
            tipoAlmacen: $data['tipo_almacen'],
            ubicacion:   $data['ubicacion'] ?? null,
            stockMinimo: $data['stock_minimo'] ?? 0,
            stockMaximo: $data['stock_maximo'] ?? 9999,
            alertaStock: $data['alerta_stock'] ?? false,
            estado:      'activo',
        );
        return $this->repo->create($entity);
    }

    public function findById(int $id): AlmacenEntity
    {
        $entity = $this->repo->findById($id);
        if (!$entity) throw new \Exception('Almacén no encontrado', 404);
        return $entity;
    }

    public function update(int $id, array $data): AlmacenEntity
    {
        $entity = $this->repo->findById($id);
        if (!$entity) throw new \Exception('Almacén no encontrado', 404);

        $entity->nombre      = $data['nombre']       ?? $entity->nombre;
        $entity->tipoAlmacen = $data['tipo_almacen']  ?? $entity->tipoAlmacen;
        $entity->ubicacion   = $data['ubicacion']     ?? $entity->ubicacion;
        $entity->stockMinimo = $data['stock_minimo']  ?? $entity->stockMinimo;
        $entity->stockMaximo = $data['stock_maximo']  ?? $entity->stockMaximo;
        $entity->alertaStock = $data['alerta_stock']  ?? $entity->alertaStock;
        $entity->estado      = $data['estado']        ?? $entity->estado;

        return $this->repo->update($entity);
    }

    public function delete(int $id): void
    {
        if (!$this->repo->findById($id)) throw new \Exception('Almacén no encontrado', 404);
        $this->repo->delete($id);
    }
}
