<?php

namespace Modules\RRHH\Presentation\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\TblEmpleado;
use Illuminate\Routing\Controller;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class ReporteController extends Controller
{
    public function reporteRRHH()
    {
        try {
            $empleados = TblEmpleado::with([
                'tbl_cargo',
                'tbl_asistencia.tbl_asistencia_detalles.tbl_empleado',
                'tbl_equipo_operativo_detalles.tbl_equipo_operativo',
                'tbl_boleta_pagos.tbl_nomina'
            ])->get();

            // Estadísticas generales
            $stats = [
                'totalEmpleados' => $empleados->count(),
                'totalAsistencias' => $empleados->sum(fn($e) => $e->tbl_asistencia->count()),
                'totalBoletas' => $empleados->sum(fn($e) => $e->tbl_boleta_pagos->count()),
            ];

            // Generar PDF
            $pdf = Pdf::loadView('pdf.reporte_rrhh', compact('empleados', 'stats'))
                ->setPaper('A4', 'portrait')
                ->setOption('dpi', 120)
                ->setOption('isRemoteEnabled', true);

            $payload = [
                'filename' => 'reporte_rrhh.pdf',
                'mime' => 'application/pdf',
                'base64' => base64_encode($pdf->output())
            ];

            $dto = new MessageDTO(true, 'Reporte de RRHH generado correctamente', 200, $payload);
            return new ApiResponseResource($dto);
        } catch (\Exception $e) {
            $dto = new MessageDTO(false, 'Error al generar reporte de RRHH: ' . $e->getMessage(), 500, null);
            return new ApiResponseResource($dto);
        }
    }
}
