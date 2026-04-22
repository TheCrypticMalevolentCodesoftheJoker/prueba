<?php

namespace Modules\Venta\Presentation\Controllers;

use App\Models\TblContrato;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Routing\Controller;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class ReporteController extends Controller
{
    public function reporteVenta()
    {
        try {

            // Contratos con cliente y pagos
            $contratos = TblContrato::with([
                'tbl_cliente',
                'tbl_contrato_pagos',
                'tbl_facturas'
            ])->orderBy('fecha_firma', 'desc')->get();

            if ($contratos->isEmpty()) {
                $dto = new MessageDTO(true, 'No hay contratos para generar el reporte', 200, []);
                return new ApiResponseResource($dto);
            }

            // Estadísticas generales
            $totalContratos = $contratos->count();
            $totalFacturado = $contratos->sum('monto_total');
            $totalPagado = $contratos->sum(fn($c) => $c->tbl_contrato_pagos->sum('monto'));
            $contratosActivos = $contratos->filter(fn($c) => $c->estado === 'activo')->count();

            $stats = [
                'totalContratos' => $totalContratos,
                'totalFacturado' => $totalFacturado,
                'totalPagado'    => $totalPagado,
                'contratosActivos' => $contratosActivos,
            ];

            // Generar PDF
            $pdf = Pdf::loadView('pdf.reporte_ventas', compact('contratos', 'stats'))
                ->setPaper('A4', 'portrait')
                ->setOption('dpi', 120)
                ->setOption('isRemoteEnabled', true);

            $payload = [
                'filename' => 'reporte_ventas.pdf',
                'mime'     => 'application/pdf',
                'base64'   => base64_encode($pdf->output())
            ];

            $dto = new MessageDTO(true, 'Reporte de ventas generado correctamente', 200, $payload);
            return new ApiResponseResource($dto);
        } catch (\Exception $e) {
            $dto = new MessageDTO(false, 'Error al generar reporte de ventas: ' . $e->getMessage(), 500, null);
            return new ApiResponseResource($dto);
        }
    }
}
