<?php

namespace Modules\Produccion\Presentation\Controllers;

use App\Models\TblProyecto;
use App\Models\TblProyectoAvance;
use App\Models\TblProyectoIncidencium;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\TblProyectoMaterial;
use App\Models\TblSoliMat;
use Illuminate\Routing\Controller;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class ReporteController extends Controller
{
    public function reporteProduccion()
    {
        try {
            $proyectos = TblProyecto::with([
                'tbl_empleado',
                'tbl_almacen',
                'tbl_contrato',
                'tbl_proyecto_materials.tbl_material',
                'tbl_soli_mats.tbl_soli_mat_dets.tbl_material',
                'tbl_soli_mats.tbl_compras',
                'tbl_soli_mats.tbl_despachos',
                'tbl_proyecto_avances',
                'tbl_proyecto_incidencia.tbl_proyecto_incidencia_detalles.tbl_material'
            ])->get();

            if ($proyectos->isEmpty()) {
                $dto = new MessageDTO(true, 'No hay proyectos para generar el reporte de producción', 200, []);
                return new ApiResponseResource($dto);
            }

            // Estadísticas generales
            $stats = [
                'totalProyectos' => $proyectos->count(),
                'totalMateriales' => TblProyectoMaterial::count(),
                'totalSolicitudes' => TblSoliMat::count(),
                'totalAvances' => TblProyectoAvance::count(),
                'totalIncidencias' => TblProyectoIncidencium::count(),
            ];

            // Generar PDF
            $pdf = Pdf::loadView('pdf.reporte_produccion', compact('proyectos', 'stats'))
                ->setPaper('A4', 'portrait')
                ->setOption('dpi', 120)
                ->setOption('isRemoteEnabled', true);

            $payload = [
                'filename' => 'reporte_produccion.pdf',
                'mime' => 'application/pdf',
                'base64' => base64_encode($pdf->output())
            ];

            $dto = new MessageDTO(true, 'Reporte de producción generado correctamente', 200, $payload);
            return new ApiResponseResource($dto);
        } catch (\Exception $e) {
            $dto = new MessageDTO(false, 'Error al generar reporte: ' . $e->getMessage(), 500, null);
            return new ApiResponseResource($dto);
        }
    }
}
