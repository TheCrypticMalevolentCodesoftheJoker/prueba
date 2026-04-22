<?php

namespace Modules\Inventario\Presentation\Controllers;

use App\Models\TblAlmacen;
use App\Models\TblInvMov;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\TblMaterial;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class ReporteController extends Controller
{
public function reporteInventario()
{
    try {
        // 1. Traer todos los almacenes con sus materiales y movimientos
        $almacenes = TblAlmacen::with([
            'tbl_almacen_materials.tbl_material',
            'tbl_inv_movs.tbl_inv_mov_dets.tbl_material',
            'tbl_proyectos'
        ])->get();

        // 2. Estadísticas generales
        $stats = [
            'totalAlmacenes' => $almacenes->count(),
            'totalMateriales' => TblMaterial::count(),
            'totalMovimientos' => TblInvMov::count(),
        ];

        // 3. Generar PDF
        $pdf = Pdf::loadView('pdf.reporte_inventario', compact('almacenes', 'stats'))
            ->setPaper('A4', 'portrait')
            ->setOption('dpi', 120)
            ->setOption('isRemoteEnabled', true);

        // 4. Devolver base64
        $payload = [
            'filename' => 'reporte_inventario.pdf',
            'mime' => 'application/pdf',
            'base64' => base64_encode($pdf->output())
        ];

        $dto = new MessageDTO(true, 'Reporte de inventario generado correctamente', 200, $payload);
        return new ApiResponseResource($dto);

    } catch (\Exception $e) {
        $dto = new MessageDTO(false, 'Error al generar reporte de inventario: ' . $e->getMessage(), 500, null);
        return new ApiResponseResource($dto);
    }
}

}
