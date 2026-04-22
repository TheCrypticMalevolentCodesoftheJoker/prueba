<?php

namespace Modules\Inventario\Application\Services;

use Exception;
use Illuminate\Support\Facades\DB;
use Modules\Inventario\Application\UseCases\MaterialUseCase;
use Modules\Shared\Application\DTOs\MessageDTO;

class MaterialService
{
    public function __construct(private MaterialUseCase $useCase) {}

    public function list(): MessageDTO
    {
        try {
            return new MessageDTO(true, 'Materiales obtenidos', 200, $this->useCase->list());
        } catch (Exception $e) {
            return new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null);
        }
    }

    public function create(array $data): MessageDTO
    {
        try {
            return DB::transaction(fn() => new MessageDTO(true, 'Material creado', 201, $this->useCase->create($data)));
        } catch (Exception $e) {
            return new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null);
        }
    }

    public function findById(int $id): MessageDTO
    {
        try {
            return new MessageDTO(true, 'Material encontrado', 200, $this->useCase->findById($id));
        } catch (Exception $e) {
            return new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null);
        }
    }

    public function update(int $id, array $data): MessageDTO
    {
        try {
            return DB::transaction(fn() => new MessageDTO(true, 'Material actualizado', 200, $this->useCase->update($id, $data)));
        } catch (Exception $e) {
            return new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null);
        }
    }

    public function delete(int $id): MessageDTO
    {
        try {
            return DB::transaction(function () use ($id) {
                $this->useCase->delete($id);
                return new MessageDTO(true, 'Material eliminado', 200, null);
            });
        } catch (Exception $e) {
            return new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null);
        }
    }
}
