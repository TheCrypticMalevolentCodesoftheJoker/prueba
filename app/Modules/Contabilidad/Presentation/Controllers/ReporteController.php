<?php

namespace Modules\Contabilidad\Presentation\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\TblTransaccionContable;
use Illuminate\Routing\Controller;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class ReporteController extends Controller
{
    public function reporteContabilidad()
    {
        try {
            $transacciones = TblTransaccionContable::with([
                'tbl_centro_costo',
                'tbl_proyecto',
                'tbl_tipo_transaccion_contable',
                'tbl_detalle_transaccion_contables.tbl_cuenta_contable'
            ])->get();

            // Estadísticas generales
            $stats = [
                'totalTransacciones' => $transacciones->count(),
                'totalMonto' => $transacciones->sum('monto_total'),
                'totalDetalles' => $transacciones->sum(fn($t) => $t->tbl_detalle_transaccion_contables->count())
            ];

            // Generar PDF
            $pdf = Pdf::loadView('pdf.reporte_contabilidad', compact('transacciones', 'stats'))
                ->setPaper('A4', 'portrait')
                ->setOption('dpi', 120)
                ->setOption('isRemoteEnabled', true);

            $payload = [
                'filename' => 'reporte_contabilidad.pdf',
                'mime' => 'application/pdf',
                'base64' => base64_encode($pdf->output())
            ];

            $dto = new MessageDTO(true, 'Reporte de Contabilidad generado correctamente', 200, $payload);
            return new ApiResponseResource($dto);
        } catch (\Exception $e) {
            $dto = new MessageDTO(false, 'Error al generar reporte de Contabilidad: ' . $e->getMessage(), 500, null);
            return new ApiResponseResource($dto);
        }
    }
}
