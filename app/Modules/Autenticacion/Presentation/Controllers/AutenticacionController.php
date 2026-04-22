<?php

namespace Modules\Autenticacion\Presentation\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Autenticacion\Application\DTOs\LoginDTO;
use Modules\Autenticacion\Application\Services\AutenticacionService;
use Modules\Autenticacion\Presentation\Requests\LoginRequest;
use Modules\Autenticacion\Presentation\Resources\LoginResource;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class AutenticacionController extends Controller
{
    public function __construct(private AutenticacionService $autenticacionService) {}

    public function login(LoginRequest $request)
    {
        $loginDTO = new LoginDTO(...$request->validated());
        $result   = $this->autenticacionService->login($loginDTO);
        return new ApiResponseResource($result, LoginResource::class);
    }

    public function logout(Request $request)
    {
        $result = $this->autenticacionService->logout($request->user()->UsuarioID);
        return new ApiResponseResource($result);
    }
}
