<?php

namespace Modules\Autenticacion\Infrastructure\Repositories;

use App\Models\TblUsuario;
use Modules\Autenticacion\Domain\Entities\UserEntity;
use Modules\Autenticacion\Domain\Interfaces\UserInterface;

class UserRepository implements UserInterface
{
    private function toEntity(TblUsuario $user): UserEntity
    {
        $user->loadMissing('tbl_rol');
        return new UserEntity(
            usuarioID:     $user->UsuarioID,
            nombre:        $user->Nombre,
            apellidos:     $user->Apellidos,
            telefono:      $user->Telefono,
            email:         $user->Email,
            contrasena:    $user->Contrasena,
            estado:        $user->Estado,
            rolID:         $user->RolID,
            nombreRol:     $user->tbl_rol?->NombreRol,
            ultimoLogin:   $user->UltimoLogin?->toDateTime(),
            rememberToken: $user->remember_token,
            createdAt:     $user->created_at?->toDateTime(),
            updatedAt:     $user->updated_at?->toDateTime(),
        );
    }

    public function ListUsers(): array
    {
        return TblUsuario::with('tbl_rol')->get()
            ->map(fn($u) => $this->toEntity($u))
            ->all();
    }

    public function createUser(UserEntity $entity): UserEntity
    {
        $user = new TblUsuario();
        $user->Nombre     = $entity->nombre;
        $user->Apellidos  = $entity->apellidos;
        $user->Telefono   = $entity->telefono;
        $user->Email      = $entity->email;
        $user->Contrasena = $entity->contrasena;
        $user->Estado     = $entity->estado;
        $user->RolID      = $entity->rolID;
        $user->save();
        return $this->toEntity($user);
    }

    public function DetailUser(int $id): ?UserEntity
    {
        $user = TblUsuario::with('tbl_rol')->find($id);
        return $user ? $this->toEntity($user) : null;
    }

    public function updateUser(UserEntity $entity): UserEntity
    {
        $user = TblUsuario::findOrFail($entity->usuarioID);
        $user->Nombre     = $entity->nombre;
        $user->Apellidos  = $entity->apellidos;
        $user->Telefono   = $entity->telefono;
        $user->Email      = $entity->email;
        $user->Contrasena = $entity->contrasena;
        $user->Estado     = $entity->estado;
        $user->RolID      = $entity->rolID;
        $user->save();
        return $this->toEntity($user);
    }

    public function findByEmail(string $email): ?UserEntity
    {
        $user = TblUsuario::with('tbl_rol')->where('Email', $email)->first();
        return $user ? $this->toEntity($user) : null;
    }

    public function updateLastLogin(int $usuarioID, \DateTime $fecha): bool
    {
        $user = TblUsuario::find($usuarioID);
        if (!$user) return false;
        $user->UltimoLogin = $fecha->format('Y-m-d H:i:s');
        return $user->save();
    }

    public function generateToken(int $usuarioID): string
    {
        $user = TblUsuario::findOrFail($usuarioID);
        $user->tokens()->delete();
        return $user->createToken('api-token')->plainTextToken;
    }

    public function revokeTokens(int $usuarioID): void
    {
        $user = TblUsuario::find($usuarioID);
        $user?->tokens()->delete();
    }
}
