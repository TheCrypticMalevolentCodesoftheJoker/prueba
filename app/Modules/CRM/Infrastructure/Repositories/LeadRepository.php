<?php

namespace Modules\CRM\Infrastructure\Repositories;

use App\Models\TblLead;
use Modules\CRM\Domain\Entities\LeadEntity;
use Modules\CRM\Domain\Interfaces\LeadInterface;

class LeadRepository implements LeadInterface
{
    private function toEntity(TblLead $m): LeadEntity
    {
        return new LeadEntity(
            id:       $m->id,
            nombre:   $m->nombre,
            apellido: $m->apellido,
            empresa:  $m->empresa,
            correo:   $m->correo,
            telefono: $m->telefono,
            fuente:   $m->fuente,
            estado:   $m->estado,
        );
    }

    public function list(): array
    {
        return TblLead::all()->map(fn($m) => $this->toEntity($m))->all();
    }

    public function create(LeadEntity $entity): LeadEntity
    {
        $model = TblLead::create([
            'nombre'   => $entity->nombre,
            'apellido' => $entity->apellido,
            'empresa'  => $entity->empresa,
            'correo'   => $entity->correo,
            'telefono' => $entity->telefono,
            'fuente'   => $entity->fuente,
            'estado'   => $entity->estado,
        ]);
        return $this->toEntity($model);
    }

    public function findById(int $id): ?LeadEntity
    {
        $model = TblLead::find($id);
        return $model ? $this->toEntity($model) : null;
    }

    public function update(LeadEntity $entity): LeadEntity
    {
        $model = TblLead::findOrFail($entity->id);
        $model->update([
            'nombre'   => $entity->nombre,
            'apellido' => $entity->apellido,
            'empresa'  => $entity->empresa,
            'correo'   => $entity->correo,
            'telefono' => $entity->telefono,
            'fuente'   => $entity->fuente,
            'estado'   => $entity->estado,
        ]);
        return $this->toEntity($model);
    }

    public function delete(int $id): bool
    {
        return TblLead::destroy($id) > 0;
    }
}
