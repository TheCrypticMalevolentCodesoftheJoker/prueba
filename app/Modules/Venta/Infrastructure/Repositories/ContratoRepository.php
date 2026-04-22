<?php

namespace Modules\Venta\Infrastructure\Repositories;

use App\Models\TblContrato;
use Modules\Venta\Domain\Entities\ContratoEntity;
use Modules\Venta\Domain\Interfaces\ContratoInterface;

class ContratoRepository implements ContratoInterface
{
    private function toEntity(TblContrato $m): ContratoEntity
    {
        return new ContratoEntity(
            id:               $m->id,
            codigo:           $m->codigo,
            clienteId:        $m->cliente_id,
            tipoServicio:     $m->tipo_servicio,
            descripcion:      $m->descripcion,
            fechaFirma:       $m->fecha_firma,
            fechaVencimiento: $m->fecha_vencimiento,
            montoTotal:       (float) $m->monto_total,
            estado:           $m->estado,
        );
    }

    public function list(): array
    {
        return TblContrato::all()->map(fn($m) => $this->toEntity($m))->all();
    }

    public function create(ContratoEntity $entity): ContratoEntity
    {
        $model = TblContrato::create([
            'codigo'           => $entity->codigo,
            'cliente_id'       => $entity->clienteId,
            'tipo_servicio'    => $entity->tipoServicio,
            'descripcion'      => $entity->descripcion,
            'fecha_firma'      => $entity->fechaFirma,
            'fecha_vencimiento'=> $entity->fechaVencimiento,
            'monto_total'      => $entity->montoTotal,
            'estado'           => $entity->estado,
        ]);
        return $this->toEntity($model);
    }

    public function findById(int $id): ?ContratoEntity
    {
        $model = TblContrato::find($id);
        return $model ? $this->toEntity($model) : null;
    }

    public function update(ContratoEntity $entity): ContratoEntity
    {
        $model = TblContrato::findOrFail($entity->id);
        $model->update([
            'tipo_servicio'    => $entity->tipoServicio,
            'descripcion'      => $entity->descripcion,
            'fecha_vencimiento'=> $entity->fechaVencimiento,
            'monto_total'      => $entity->montoTotal,
            'estado'           => $entity->estado,
        ]);
        return $this->toEntity($model);
    }

    public function delete(int $id): bool
    {
        return TblContrato::destroy($id) > 0;
    }

    public function generateCode(): string
    {
        $last = TblContrato::max('id') ?? 0;
        return 'CON-' . str_pad($last + 1, 6, '0', STR_PAD_LEFT);
    }
}
