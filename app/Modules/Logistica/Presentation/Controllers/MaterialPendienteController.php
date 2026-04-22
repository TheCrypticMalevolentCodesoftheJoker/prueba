<?php

namespace Modules\Logistica\Presentation\Controllers;

use App\Models\TblSoliMatPend;
use Illuminate\Routing\Controller;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class MaterialPendienteController extends Controller
{
    public function index()
    {
        try {
            $pendientes = TblSoliMatPend::with(['tbl_proyecto', 'tbl_soli_mat'])->get();

            if ($pendientes->isEmpty()) {
                return new ApiResponseResource(
                    new MessageDTO(true, 'No se encontraron pendientes de logística', 200, [])
                );
            }

            return new ApiResponseResource(
                new MessageDTO(true, 'Listado de pendientes obtenido correctamente', 200, $pendientes)
            );
        } catch (\Exception $e) {

            return new ApiResponseResource(
                new MessageDTO(false, $e->getMessage(), 500, null)
            );
        }
    }
    public function show($id)
    {
        try {
            $pendiente = TblSoliMatPend::with('tbl_proyecto', 'tbl_soli_mat','tbl_soli_mat_pend_dets.tbl_material')->find($id);

            if (!$pendiente) {
                return new ApiResponseResource(
                    new MessageDTO(true, 'No se encontró el pendiente solicitado', 404, null)
                );
            }

            return new ApiResponseResource(
                new MessageDTO(true, 'Pendiente obtenido correctamente', 200, $pendiente)
            );
        } catch (\Exception $e) {

            return new ApiResponseResource(
                new MessageDTO(false, $e->getMessage(), 500, null)
            );
        }
    }
}
