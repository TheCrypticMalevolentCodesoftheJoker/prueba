<?php

namespace Modules\Inventario\Infrastructure\Repositories;

use App\Models\TblAlmacen;
use Modules\Inventario\Domain\Entities\AlmacenEntity;
use Modules\Inventario\Domain\Interfaces\AlmacenInterface;

class AlmacenRepository implements AlmacenInterface
{
    private function toEntity(TblAlmacen $m): AlmacenEntity
    {
        return new AlmacenEntity(
            id: $m->id,
            codigo: $m->codigo ?? 'SIN-CODIGO',
            nombre: $m->nombre ?? 'SIN-NOMBRE',
            tipoAlmacen: $m->tipo_almacen ?? 'GENERAL',
            ubicacion: $m->ubicacion,
            stockMinimo: (int) ($m->stock_minimo ?? 0),
            stockMaximo: (int) ($m->stock_maximo ?? 0),
            alertaStock: (bool) ($m->alerta_stock ?? false),
            estado: $m->estado ?? 'activo',
        );
    }

    public function list(): array
    {
        return TblAlmacen::all()->map(fn($m) => $this->toEntity($m))->all();
    }

    public function create(AlmacenEntity $entity): AlmacenEntity
    {
        $model = TblAlmacen::create([
            'codigo'       => $entity->codigo,
            'nombre'       => $entity->nombre,
            'tipo_almacen' => $entity->tipoAlmacen,
            'ubicacion'    => $entity->ubicacion,
            'stock_minimo' => $entity->stockMinimo,
            'stock_maximo' => $entity->stockMaximo,
            'alerta_stock' => $entity->alertaStock,
            'estado'       => $entity->estado,
        ]);
        return $this->toEntity($model);
    }

    public function findById(int $id): ?AlmacenEntity
    {
        $model = TblAlmacen::find($id);
        return $model ? $this->toEntity($model) : null;
    }

    public function update(AlmacenEntity $entity): AlmacenEntity
    {
        $model = TblAlmacen::findOrFail($entity->id);
        $model->update([
            'nombre'       => $entity->nombre,
            'tipo_almacen' => $entity->tipoAlmacen,
            'ubicacion'    => $entity->ubicacion,
            'stock_minimo' => $entity->stockMinimo,
            'stock_maximo' => $entity->stockMaximo,
            'alerta_stock' => $entity->alertaStock,
            'estado'       => $entity->estado,
        ]);
        return $this->toEntity($model);
    }

    public function delete(int $id): bool
    {
        return TblAlmacen::destroy($id) > 0;
    }

    public function generateCode(): string
    {
        $last = TblAlmacen::max('id') ?? 0;
        return 'ALM-' . str_pad($last + 1, 4, '0', STR_PAD_LEFT);
    }
}
