<?php

namespace Modules\CRM\Application\Services;

use Exception;
use Illuminate\Support\Facades\DB;
use Modules\CRM\Application\UseCases\LeadUseCase;
use Modules\Shared\Application\DTOs\MessageDTO;

class LeadService
{
    public function __construct(private LeadUseCase $useCase) {}

    public function list(): MessageDTO
    {
        try {
            $data = $this->useCase->list();
            return new MessageDTO(true, 'Leads obtenidos correctamente', 200, $data);
        } catch (Exception $e) {
            return new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null);
        }
    }

    public function create(array $data): MessageDTO
    {
        try {
            return DB::transaction(function () use ($data) {
                $dto = $this->useCase->create($data);
                return new MessageDTO(true, 'Lead registrado correctamente', 201, $dto);
            });
        } catch (Exception $e) {
            return new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null);
        }
    }

    public function findById(int $id): MessageDTO
    {
        try {
            $dto = $this->useCase->findById($id);
            return new MessageDTO(true, 'Lead encontrado', 200, $dto);
        } catch (Exception $e) {
            return new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null);
        }
    }

    public function update(int $id, array $data): MessageDTO
    {
        try {
            return DB::transaction(function () use ($id, $data) {
                $dto = $this->useCase->update($id, $data);
                return new MessageDTO(true, 'Lead actualizado correctamente', 200, $dto);
            });
        } catch (Exception $e) {
            return new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null);
        }
    }

    public function delete(int $id): MessageDTO
    {
        try {
            return DB::transaction(function () use ($id) {
                $this->useCase->delete($id);
                return new MessageDTO(true, 'Lead eliminado correctamente', 200, null);
            });
        } catch (Exception $e) {
            return new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null);
        }
    }
}
