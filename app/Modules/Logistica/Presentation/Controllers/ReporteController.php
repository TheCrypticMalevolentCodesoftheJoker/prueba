<?php

namespace Modules\Logistica\Presentation\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\TblDespacho;
use App\Models\TblSoliMatPend;
use Illuminate\Routing\Controller;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class ReporteController extends Controller
{
    public function reporteLogistica()
    {
        try {
            // Traer todas las solicitudes pendientes con sus detalles y traslados
            $solicitudesPend = TblSoliMatPend::with([
                'tbl_proyecto',
                'tbl_soli_mat',
                'tbl_soli_mat_pend_dets.tbl_material',
                'tbl_traslados.tbl_almacen',
                'tbl_traslados.tbl_empleado',
            ])->get();

            // Traer todos los despachos con sus detalles
            $despachos = TblDespacho::with([
                'tbl_proyecto',
                'tbl_soli_mat',
                'tbl_despacho_detalles.tbl_material',
            ])->get();

            // Estadísticas generales
            $stats = [
                'totalSolicitudesPendientes' => $solicitudesPend->count(),
                'totalDespachos' => $despachos->count(),
            ];

            // Generar PDF
            $pdf = Pdf::loadView('pdf.reporte_logistica', compact('solicitudesPend', 'despachos', 'stats'))
                ->setPaper('A4', 'portrait')
                ->setOption('dpi', 120)
                ->setOption('isRemoteEnabled', true);

            $payload = [
                'filename' => 'reporte_logistica.pdf',
                'mime' => 'application/pdf',
                'base64' => base64_encode($pdf->output())
            ];

            $dto = new MessageDTO(true, 'Reporte de logística generado correctamente', 200, $payload);
            return new ApiResponseResource($dto);
        } catch (\Exception $e) {
            $dto = new MessageDTO(false, 'Error al generar reporte de logística: ' . $e->getMessage(), 500, null);
            return new ApiResponseResource($dto);
        }
    }
}
