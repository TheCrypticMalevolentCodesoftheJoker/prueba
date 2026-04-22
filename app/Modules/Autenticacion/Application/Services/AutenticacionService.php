<?php

namespace Modules\Autenticacion\Application\Services;

use Exception;
use Illuminate\Support\Facades\DB;
use Modules\Autenticacion\Application\DTOs\LoginDTO;
use Modules\Autenticacion\Application\UseCases\AutenticacionUseCase;
use Modules\Shared\Application\DTOs\MessageDTO;

class AutenticacionService
{
    public function __construct(private AutenticacionUseCase $autenticacionUseCase) {}

    public function login(LoginDTO $loginDTO): MessageDTO
    {
        try {
            return DB::transaction(function () use ($loginDTO) {
                $result = $this->autenticacionUseCase->login($loginDTO);
                return new MessageDTO(true, "Bienvenido, {$result->nombre}. Has iniciado sesión correctamente.", 200, $result);
            });
        } catch (Exception $e) {
            return new MessageDTO(false, $e->getMessage() ?: 'Error al iniciar sesión', $e->getCode() ?: 500, null);
        }
    }

    public function logout(int $usuarioID): MessageDTO
    {
        try {
            $this->autenticacionUseCase->logout($usuarioID);
            return new MessageDTO(true, 'Sesión cerrada correctamente', 200, null);
        } catch (Exception $e) {
            return new MessageDTO(false, $e->getMessage() ?: 'Error al cerrar sesión', 500, null);
        }
    }
}
