<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        $user = $request->user();

        if (!$user) {
            $dto = new MessageDTO(false, 'No autenticado', 401, null);
            return (new ApiResponseResource($dto))->toResponse($request);
        }

        $user->load('tbl_rol');
        $nombreRol = $user->tbl_rol?->NombreRol ?? '';

        if (!in_array($nombreRol, $roles)) {
            $dto = new MessageDTO(false, 'No tienes permisos para realizar esta acción', 403, null);
            return (new ApiResponseResource($dto))->toResponse($request);
        }

        return $next($request);
    }
}
