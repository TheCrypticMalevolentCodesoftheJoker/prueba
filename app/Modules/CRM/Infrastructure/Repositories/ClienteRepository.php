<?php

namespace Modules\CRM\Infrastructure\Repositories;

use App\Models\TblCliente;
use Modules\CRM\Domain\Entities\ClienteEntity;
use Modules\CRM\Domain\Interfaces\ClienteInterface;

class ClienteRepository implements ClienteInterface
{
    private function toEntity(TblCliente $m): ClienteEntity
    {
        return new ClienteEntity(
            id:            $m->id,
            leadId:        $m->lead_id,
            ruc:           $m->ruc,
            razonSocial:   $m->razon_social,
            tipoCliente:   $m->tipo_cliente,
            direccion:     $m->direccion,
            pais:          $m->pais,
            departamento:  $m->departamento,
            provincia:     $m->provincia,
            distrito:      $m->distrito,
            web:           $m->web,
            sector:        $m->sector,
            referencia:    $m->referencia,
            cargoContacto: $m->cargo_contacto,
            areaContacto:  $m->area_contacto,
            linkedin:      $m->linkedin,
            facebook:      $m->facebook,
            twitter:       $m->twitter,
            instagram:     $m->instagram,
            estado:        $m->estado,
        );
    }

    public function list(): array
    {
        return TblCliente::all()->map(fn($m) => $this->toEntity($m))->all();
    }

    public function create(ClienteEntity $entity): ClienteEntity
    {
        $model = TblCliente::create([
            'lead_id'       => $entity->leadId,
            'ruc'           => $entity->ruc,
            'razon_social'  => $entity->razonSocial,
            'tipo_cliente'  => $entity->tipoCliente,
            'direccion'     => $entity->direccion,
            'pais'          => $entity->pais,
            'departamento'  => $entity->departamento,
            'provincia'     => $entity->provincia,
            'distrito'      => $entity->distrito,
            'web'           => $entity->web,
            'sector'        => $entity->sector,
            'referencia'    => $entity->referencia,
            'cargo_contacto' => $entity->cargoContacto,
            'area_contacto'  => $entity->areaContacto,
            'linkedin'      => $entity->linkedin,
            'facebook'      => $entity->facebook,
            'twitter'       => $entity->twitter,
            'instagram'     => $entity->instagram,
            'estado'        => $entity->estado,
        ]);
        return $this->toEntity($model);
    }

    public function findById(int $id): ?ClienteEntity
    {
        $model = TblCliente::find($id);
        return $model ? $this->toEntity($model) : null;
    }

    public function update(ClienteEntity $entity): ClienteEntity
    {
        $model = TblCliente::findOrFail($entity->id);
        $model->update([
            'ruc'            => $entity->ruc,
            'razon_social'   => $entity->razonSocial,
            'tipo_cliente'   => $entity->tipoCliente,
            'direccion'      => $entity->direccion,
            'pais'           => $entity->pais,
            'departamento'   => $entity->departamento,
            'provincia'      => $entity->provincia,
            'distrito'       => $entity->distrito,
            'web'            => $entity->web,
            'sector'         => $entity->sector,
            'referencia'     => $entity->referencia,
            'cargo_contacto' => $entity->cargoContacto,
            'area_contacto'  => $entity->areaContacto,
            'linkedin'       => $entity->linkedin,
            'facebook'       => $entity->facebook,
            'twitter'        => $entity->twitter,
            'instagram'      => $entity->instagram,
            'estado'         => $entity->estado,
        ]);
        return $this->toEntity($model);
    }

    public function delete(int $id): bool
    {
        return TblCliente::destroy($id) > 0;
    }
}
