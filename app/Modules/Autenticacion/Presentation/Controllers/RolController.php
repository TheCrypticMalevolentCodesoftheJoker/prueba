<?php
namespace Modules\Autenticacion\Presentation\Controllers;

use App\Models\TblRol;
use Illuminate\Routing\Controller;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class RolController extends Controller
{
    public function index()
    {
        try {
            $roles = TblRol::all();

            if ($roles->isEmpty()) {
                $dto = new MessageDTO(true, 'No hay roles registrados', 200, null);
                return new ApiResponseResource($dto);
            }

            $dto = new MessageDTO(true, 'Roles registrados', 200, $roles);
            return new ApiResponseResource($dto);
        } catch (\Exception $e) {
            $dto = new MessageDTO(false, 'Error al obtener roles: ' . $e->getMessage(), 500, null);
            return new ApiResponseResource($dto);
        }
    }
}
