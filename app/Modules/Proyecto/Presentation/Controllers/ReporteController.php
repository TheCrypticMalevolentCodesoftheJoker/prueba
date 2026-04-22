<?php

namespace Modules\Proyecto\Presentation\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Routing\Controller;
use App\Models\TblProyecto;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class ReporteController extends Controller
{
public function reporteProyecto()
{
    try {

        $proyectos = TblProyecto::with([
            'tbl_contrato',
            'tbl_almacen',
            'tbl_empleado'
        ])->orderBy('fecha_inicio', 'desc')->get();

        if ($proyectos->isEmpty()) {
            $dto = new MessageDTO(true, 'No hay proyectos para generar el reporte', 200, []);
            return new ApiResponseResource($dto);
        }

        // Estadísticas generales
        $totalProyectos = $proyectos->count();
        $montoAsignadoTotal = $proyectos->sum('monto_asignado');
        $montoEjecutadoTotal = $proyectos->sum('monto_ejecutado');
        $proyectosActivos = $proyectos->filter(fn($p) => $p->estado === 'activo')->count();

        $stats = [
            'totalProyectos' => $totalProyectos,
            'montoAsignadoTotal' => $montoAsignadoTotal,
            'montoEjecutadoTotal' => $montoEjecutadoTotal,
            'proyectosActivos' => $proyectosActivos,
        ];

        // Generar PDF
        $pdf = Pdf::loadView('pdf.reporte_proyectos', compact('proyectos', 'stats'))
            ->setPaper('A4', 'portrait')
            ->setOption('dpi', 120)
            ->setOption('isRemoteEnabled', true);

        $payload = [
            'filename' => 'reporte_proyectos.pdf',
            'mime'     => 'application/pdf',
            'base64'   => base64_encode($pdf->output())
        ];

        $dto = new MessageDTO(true, 'Reporte de proyectos generado correctamente', 200, $payload);
        return new ApiResponseResource($dto);

    } catch (\Exception $e) {
        $dto = new MessageDTO(false, 'Error al generar reporte de proyectos: ' . $e->getMessage(), 500, null);
        return new ApiResponseResource($dto);
    }
}

}
