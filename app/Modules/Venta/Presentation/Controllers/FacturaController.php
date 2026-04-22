<?php

namespace Modules\Venta\Presentation\Controllers;

use App\Models\TblFactura;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class FacturaController extends Controller
{
    public function index()
    {
        try {
            $data = TblFactura::with(['tbl_contrato', 'tbl_proyecto'])->orderBy('id', 'desc')->get();
            return new ApiResponseResource(new MessageDTO(true, 'Facturas obtenidas', 200, $data));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'contrato_id'   => 'required|integer|exists:tbl_contrato,id',
            'proyecto_id'   => 'nullable|integer|exists:tbl_proyecto,id',
            'fecha_emision' => 'required|date',
            'monto_total'   => 'required|numeric|min:0.01',
        ]);
        try {
            return DB::transaction(function () use ($request) {
                $factura = TblFactura::create(array_merge(
                    $request->only(['contrato_id', 'proyecto_id', 'fecha_emision', 'monto_total']),
                    [
                        'codigo' => 'FAC-' . str_pad(TblFactura::max('id') + 1, 6, '0', STR_PAD_LEFT),
                        'estado' => 'emitida',
                    ]
                ));
                return new ApiResponseResource(new MessageDTO(true, 'Factura creada', 201, $factura));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function show(int $id)
    {
        try {
            $factura = TblFactura::with(['tbl_contrato', 'tbl_proyecto'])->find($id);
            if (!$factura) return new ApiResponseResource(new MessageDTO(false, 'Factura no encontrada', 404, null));
            return new ApiResponseResource(new MessageDTO(true, 'Detalle de factura', 200, $factura));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'estado' => 'required|string|in:emitida,pagada,anulada',
        ]);
        try {
            return DB::transaction(function () use ($request, $id) {
                $factura = TblFactura::findOrFail($id);
                $factura->update(['estado' => $request->estado]);
                return new ApiResponseResource(new MessageDTO(true, 'Factura actualizada', 200, $factura));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }

    public function destroy(int $id)
    {
        try {
            TblFactura::findOrFail($id)->delete();
            return new ApiResponseResource(new MessageDTO(true, 'Factura eliminada', 200, null));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }
}
