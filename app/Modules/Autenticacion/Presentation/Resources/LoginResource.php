<?php

namespace Modules\Autenticacion\Presentation\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LoginResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'usuarioID' => $this->usuarioID,
            'nombre'    => $this->nombre,
            'apellidos' => $this->apellidos,
            'email'     => $this->email,
            'rolID'     => $this->rolID,
            'nombreRol' => $this->nombreRol,
            'token'     => $this->token,
        ];
    }
}
