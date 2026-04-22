<?php

namespace Modules\CRM\Presentation\Controllers;

use App\Models\TblCliente;
use App\Models\TblClienteIncidencium;
use App\Models\TblLead;
use App\Models\TblLeadComunicacion;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Routing\Controller;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class ReporteController extends Controller
{
 public function reporteCRM()
    {
        try {

            // LEADS + relaciones
            $leads = TblLead::with([
                'tbl_lead_comunicacions.tbl_empleado',
                'tbl_clientes.tbl_cliente_incidencia'
            ])->orderBy('nombre')->get();

            // CLIENTES
            $clientes = TblCliente::orderBy('razon_social')->get();

            // COMUNICACIONES
            $comunicaciones = TblLeadComunicacion::with(['tbl_lead', 'tbl_empleado'])->get();

            // INCIDENCIAS
            $incidencias = TblClienteIncidencium::with(['tbl_cliente'])->get();

            if ($leads->isEmpty() && $clientes->isEmpty()) {
                $dto = new MessageDTO(true, 'No hay datos para generar el reporte', 200, []);
                return new ApiResponseResource($dto);
            }

            // Estadísticas generales
            $stats = [
                'totalLeads'       => $leads->count(),
                'totalClientes'    => $clientes->count(),
                'totalComunic'     => $comunicaciones->count(),
                'totalIncidencias' => $incidencias->count(),
                'convertidos'      => $leads->filter(fn($l) => $l->tbl_clientes->isNotEmpty())->count(),
            ];

            // Generar PDF
            $pdf = Pdf::loadView('pdf.reporte_crm', compact(
                'leads', 'clientes', 'comunicaciones', 'incidencias', 'stats'
            ))
            ->setPaper('A4', 'portrait')
            ->setOption('dpi', 120)
            ->setOption('isRemoteEnabled', true);

            $payload = [
                'filename' => 'reporte_crm.pdf',
                'mime'     => 'application/pdf',
                'base64'   => base64_encode($pdf->output())
            ];

            $dto = new MessageDTO(true, 'Reporte CRM generado correctamente', 200, $payload);
            return new ApiResponseResource($dto);

        } catch (\Exception $e) {
            $dto = new MessageDTO(false, 'Error al generar reporte: ' . $e->getMessage(), 500, null);
            return new ApiResponseResource($dto);
        }
    }
}
