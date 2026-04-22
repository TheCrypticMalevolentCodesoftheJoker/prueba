<?php

namespace Modules\CRM\Application\UseCases;

use Modules\CRM\Application\DTOs\ClienteDTO;
use Modules\CRM\Domain\Entities\ClienteEntity;
use Modules\CRM\Domain\Interfaces\ClienteInterface;

class ClienteUseCase
{
    public function __construct(private ClienteInterface $repo) {}

    public function list(): array
    {
        return array_map(fn($e) => $this->toDTO($e), $this->repo->list());
    }

    public function create(array $data): ClienteDTO
    {
        $entity = new ClienteEntity(
            id:            null,
            leadId:        $data['lead_id'],
            ruc:           $data['ruc'],
            razonSocial:   $data['razon_social'],
            tipoCliente:   $data['tipo_cliente'],
            direccion:     $data['direccion'] ?? null,
            pais:          $data['pais'] ?? null,
            departamento:  $data['departamento'] ?? null,
            provincia:     $data['provincia'] ?? null,
            distrito:      $data['distrito'] ?? null,
            web:           $data['web'] ?? null,
            sector:        $data['sector'] ?? null,
            referencia:    $data['referencia'] ?? null,
            cargoContacto: $data['cargo_contacto'] ?? null,
            areaContacto:  $data['area_contacto'] ?? null,
            linkedin:      $data['linkedin'] ?? null,
            facebook:      $data['facebook'] ?? null,
            twitter:       $data['twitter'] ?? null,
            instagram:     $data['instagram'] ?? null,
            estado:        'activo',
        );
        return $this->toDTO($this->repo->create($entity));
    }

    public function findById(int $id): ClienteDTO
    {
        $entity = $this->repo->findById($id);
        if (!$entity) throw new \Exception('Cliente no encontrado', 404);
        return $this->toDTO($entity);
    }

    public function update(int $id, array $data): ClienteDTO
    {
        $entity = $this->repo->findById($id);
        if (!$entity) throw new \Exception('Cliente no encontrado', 404);

        foreach (['ruc', 'razonSocial', 'tipoCliente', 'direccion', 'pais', 'departamento',
                  'provincia', 'distrito', 'web', 'sector', 'referencia', 'cargoContacto',
                  'areaContacto', 'linkedin', 'facebook', 'twitter', 'instagram', 'estado'] as $prop) {
            $key = \Illuminate\Support\Str::snake($prop);
            if (array_key_exists($key, $data)) {
                $entity->$prop = $data[$key];
            }
        }

        return $this->toDTO($this->repo->update($entity));
    }

    public function delete(int $id): void
    {
        if (!$this->repo->findById($id)) throw new \Exception('Cliente no encontrado', 404);
        $this->repo->delete($id);
    }

    private function toDTO(ClienteEntity $e): ClienteDTO
    {
        return new ClienteDTO(
            $e->id, $e->leadId, $e->ruc, $e->razonSocial, $e->tipoCliente,
            $e->direccion, $e->pais, $e->departamento, $e->provincia, $e->distrito,
            $e->web, $e->sector, $e->referencia, $e->cargoContacto, $e->areaContacto,
            $e->linkedin, $e->facebook, $e->twitter, $e->instagram, $e->estado,
        );
    }
}
