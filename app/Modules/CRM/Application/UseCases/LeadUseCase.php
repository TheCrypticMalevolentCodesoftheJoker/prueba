<?php

namespace Modules\CRM\Application\UseCases;

use Modules\CRM\Application\DTOs\LeadDTO;
use Modules\CRM\Domain\Entities\LeadEntity;
use Modules\CRM\Domain\Interfaces\LeadInterface;

class LeadUseCase
{
    public function __construct(private LeadInterface $repo) {}

    public function list(): array
    {
        $leads = array_filter($this->repo->list(), fn($l) => $l->estado !== 'convertido');
        return array_map(fn($l) => $this->toDTO($l), array_values($leads));
    }

    public function create(array $data): LeadDTO
    {
        $entity = new LeadEntity(
            id:       null,
            nombre:   $data['nombre'],
            apellido: $data['apellido'],
            empresa:  $data['empresa'] ?? null,
            correo:   $data['correo'],
            telefono: $data['telefono'] ?? null,
            fuente:   $data['fuente'],
            estado:   'nuevo',
        );
        return $this->toDTO($this->repo->create($entity));
    }

    public function findById(int $id): LeadDTO
    {
        $entity = $this->repo->findById($id);
        if (!$entity) throw new \Exception('Lead no encontrado', 404);
        return $this->toDTO($entity);
    }

    public function update(int $id, array $data): LeadDTO
    {
        $entity = $this->repo->findById($id);
        if (!$entity) throw new \Exception('Lead no encontrado', 404);

        $entity->nombre   = $data['nombre']   ?? $entity->nombre;
        $entity->apellido = $data['apellido']  ?? $entity->apellido;
        $entity->empresa  = $data['empresa']   ?? $entity->empresa;
        $entity->correo   = $data['correo']    ?? $entity->correo;
        $entity->telefono = $data['telefono']  ?? $entity->telefono;
        $entity->fuente   = $data['fuente']    ?? $entity->fuente;
        $entity->estado   = $data['estado']    ?? $entity->estado;

        return $this->toDTO($this->repo->update($entity));
    }

    public function delete(int $id): void
    {
        if (!$this->repo->findById($id)) throw new \Exception('Lead no encontrado', 404);
        $this->repo->delete($id);
    }

    private function toDTO(LeadEntity $e): LeadDTO
    {
        return new LeadDTO($e->id, $e->nombre, $e->apellido, $e->empresa, $e->correo, $e->telefono, $e->fuente, $e->estado);
    }
}
