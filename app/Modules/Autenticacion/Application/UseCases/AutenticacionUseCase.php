<?php

namespace Modules\Autenticacion\Application\UseCases;

use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Modules\Autenticacion\Application\DTOs\LoginDTO;
use Modules\Autenticacion\Domain\Interfaces\UserInterface;

class AutenticacionUseCase
{
    public function __construct(private UserInterface $userInterface) {}

    public function login(LoginDTO $loginDTO): LoginDTO
    {
        $usuario = $this->userInterface->findByEmail($loginDTO->email);

        if (!$usuario) {
            throw new \Exception('Credenciales incorrectas', 401);
        }

        if (!Hash::check($loginDTO->contrasena, $usuario->contrasena)) {
            throw new \Exception('Credenciales incorrectas', 401);
        }

        $this->userInterface->updateLastLogin($usuario->usuarioID, Carbon::now());
        $token = $this->userInterface->generateToken($usuario->usuarioID);

        return new LoginDTO(
            email:     $usuario->email,
            contrasena: '',
            usuarioID: $usuario->usuarioID,
            nombre:    $usuario->nombre,
            apellidos: $usuario->apellidos,
            rolID:     $usuario->rolID,
            nombreRol: $usuario->nombreRol,
            token:     $token,
        );
    }

    public function logout(int $usuarioID): void
    {
        $this->userInterface->revokeTokens($usuarioID);
    }
}
