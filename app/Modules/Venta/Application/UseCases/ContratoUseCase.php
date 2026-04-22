<?php

namespace Modules\Venta\Application\UseCases;

use Modules\Venta\Application\DTOs\ContratoDTO;
use Modules\Venta\Domain\Entities\ContratoEntity;
use Modules\Venta\Domain\Interfaces\ContratoInterface;

class ContratoUseCase
{
    public function __construct(private ContratoInterface $repo) {}

    public function list(): array
    {
        return array_map(fn($e) => $this->toDTO($e), $this->repo->list());
    }

    public function create(array $data): ContratoDTO
    {
        $entity = new ContratoEntity(
            id:               null,
            codigo:           $this->repo->generateCode(),
            clienteId:        $data['cliente_id'],
            tipoServicio:     $data['tipo_servicio'],
            descripcion:      $data['descripcion'] ?? null,
            fechaFirma:       $data['fecha_firma'],
            fechaVencimiento: $data['fecha_vencimiento'],
            montoTotal:       $data['monto_total'],
            estado:           'activo',
        );
        return $this->toDTO($this->repo->create($entity));
    }

    public function findById(int $id): ContratoDTO
    {
        $entity = $this->repo->findById($id);
        if (!$entity) throw new \Exception('Contrato no encontrado', 404);
        return $this->toDTO($entity);
    }

    public function update(int $id, array $data): ContratoDTO
    {
        $entity = $this->repo->findById($id);
        if (!$entity) throw new \Exception('Contrato no encontrado', 404);

        $entity->tipoServicio     = $data['tipo_servicio']    ?? $entity->tipoServicio;
        $entity->descripcion      = $data['descripcion']      ?? $entity->descripcion;
        $entity->fechaVencimiento = $data['fecha_vencimiento'] ?? $entity->fechaVencimiento;
        $entity->montoTotal       = $data['monto_total']      ?? $entity->montoTotal;
        $entity->estado           = $data['estado']           ?? $entity->estado;

        return $this->toDTO($this->repo->update($entity));
    }

    public function delete(int $id): void
    {
        if (!$this->repo->findById($id)) throw new \Exception('Contrato no encontrado', 404);
        $this->repo->delete($id);
    }

    private function toDTO(ContratoEntity $e): ContratoDTO
    {
        return new ContratoDTO(
            $e->id, $e->codigo, $e->clienteId, $e->tipoServicio,
            $e->descripcion, $e->fechaFirma, $e->fechaVencimiento, $e->montoTotal, $e->estado,
        );
    }
}
