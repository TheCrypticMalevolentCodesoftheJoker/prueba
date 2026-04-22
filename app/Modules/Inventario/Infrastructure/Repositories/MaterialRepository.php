<?php

namespace Modules\Inventario\Infrastructure\Repositories;

use App\Models\TblMaterial;
use Modules\Inventario\Domain\Entities\MaterialEntity;
use Modules\Inventario\Domain\Interfaces\MaterialInterface;

class MaterialRepository implements MaterialInterface
{
    private function toEntity(TblMaterial $m): MaterialEntity
    {
        return new MaterialEntity(
            id:           $m->id,
            codigo:       $m->codigo,
            nombre:       $m->nombre,
            unidadMedida: $m->unidad_medida,
        );
    }

    public function list(): array
    {
        return TblMaterial::all()->map(fn($m) => $this->toEntity($m))->all();
    }

    public function create(MaterialEntity $entity): MaterialEntity
    {
        $model = TblMaterial::create([
            'codigo'       => $entity->codigo,
            'nombre'       => $entity->nombre,
            'unidad_medida'=> $entity->unidadMedida,
        ]);
        return $this->toEntity($model);
    }

    public function findById(int $id): ?MaterialEntity
    {
        $model = TblMaterial::find($id);
        return $model ? $this->toEntity($model) : null;
    }

    public function update(MaterialEntity $entity): MaterialEntity
    {
        $model = TblMaterial::findOrFail($entity->id);
        $model->update([
            'nombre'        => $entity->nombre,
            'unidad_medida' => $entity->unidadMedida,
        ]);
        return $this->toEntity($model);
    }

    public function delete(int $id): bool
    {
        return TblMaterial::destroy($id) > 0;
    }

    public function generateCode(): string
    {
        $last = TblMaterial::max('id') ?? 0;
        return 'MAT-' . str_pad($last + 1, 5, '0', STR_PAD_LEFT);
    }
}
