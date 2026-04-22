<?php

namespace Modules\Compra\Presentation\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\TblCompra;
use App\Models\TblCotizacion;
use App\Models\TblOrdenCompra;
use App\Models\TblSoliMat;
use Illuminate\Routing\Controller;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class ReporteController extends Controller
{
    public function reporteCompra()
{
    try {
        $soliMats = TblSoliMat::with([
            'tbl_proyecto',
            'tbl_compras.tbl_cotizacion.tbl_proveedor',
            'tbl_compras.tbl_cotizacion.tbl_cotizacion_detalles.tbl_material'
        ])->get();
        $cotizaciones = TblCotizacion::with([
            'tbl_proveedor',
            'tbl_cotizacion_detalles.tbl_material',
            'tbl_orden_compras'
        ])->get();

        $ordenes = TblOrdenCompra::with('tbl_cotizacion')->get();

        $stats = [
            'totalSolicitudes' => $soliMats->count(),
            'totalCotizaciones' => $cotizaciones->count(),
            'totalOrdenes' => $ordenes->count(),
        ];

        $pdf = Pdf::loadView('pdf.reporte_compras', compact('soliMats', 'cotizaciones', 'ordenes', 'stats'))
            ->setPaper('A4', 'portrait')
            ->setOption('dpi', 120)
            ->setOption('isRemoteEnabled', true);

        // 6. Retornar como base64
        $payload = [
            'filename' => 'reporte_compras.pdf',
            'mime' => 'application/pdf',
            'base64' => base64_encode($pdf->output())
        ];

        $dto = new MessageDTO(true, 'Reporte de compras generado correctamente', 200, $payload);
        return new ApiResponseResource($dto);

    } catch (\Exception $e) {
        $dto = new MessageDTO(false, 'Error al generar reporte de compras: ' . $e->getMessage(), 500, null);
        return new ApiResponseResource($dto);
    }
}

}
