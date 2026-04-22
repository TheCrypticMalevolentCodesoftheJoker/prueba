<?php

namespace Modules\Venta\Presentation\Controllers;

use App\Models\TblContratoPago;
use App\Models\TblProyecto;
use App\Models\TblTransaccionContable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class ContratoPagoController extends Controller
{
    public function index()
    {
        try {
            $pagos = TblContratoPago::with('tbl_contrato')->orderBy('id', 'desc')->get();
            return new ApiResponseResource(new MessageDTO(true, 'Pagos obtenidos', 200, $pagos));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'contrato_id' => 'required|integer|exists:tbl_contrato,id',
            'monto'       => 'required|numeric|min:0.01',
            'fecha_pago'  => 'required|date',
            'medio_pago'  => 'required|string|max:100',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                $pago = TblContratoPago::create([
                    'codigo'      => 'PAG-' . str_pad(TblContratoPago::max('id') + 1, 5, '0', STR_PAD_LEFT),
                    'contrato_id' => $request->contrato_id,
                    'monto'       => $request->monto,
                    'fecha_pago'  => $request->fecha_pago,
                    'medio_pago'  => $request->medio_pago,
                    'estado'      => 'registrado',
                ]);

                // Asiento contable automático
                $proyectoId = TblProyecto::where('contrato_id', $request->contrato_id)->value('id');
                TblTransaccionContable::create([
                    'fecha_registro'              => $pago->fecha_pago,
                    'proyecto_id'                 => $proyectoId,
                    'tipo_transaccion_contable_id' => 1,
                    'centro_costo_id'              => 6,
                    'monto_total'                  => $request->monto,
                    'modulo_origen'                => 'Venta',
                    'referencia_id'                => $pago->codigo,
                    'descripcion'                  => "Pago de contrato {$request->contrato_id}, código {$pago->codigo}",
                    'estado'                       => 'pendiente',
                ]);

                return new ApiResponseResource(new MessageDTO(true, 'Pago registrado y asiento contable generado', 201, $pago));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function show(int $id)
    {
        try {
            $pago = TblContratoPago::with('tbl_contrato')->find($id);
            if (!$pago) return new ApiResponseResource(new MessageDTO(false, 'Pago no encontrado', 404, null));
            return new ApiResponseResource(new MessageDTO(true, 'Detalle del pago', 200, $pago));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'estado' => 'required|string|in:registrado,verificado,anulado',
        ]);
        try {
            return DB::transaction(function () use ($request, $id) {
                $pago = TblContratoPago::findOrFail($id);
                $pago->update(['estado' => $request->estado]);
                return new ApiResponseResource(new MessageDTO(true, 'Estado de pago actualizado', 200, $pago));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }

    public function destroy(int $id)
    {
        try {
            TblContratoPago::findOrFail($id)->delete();
            return new ApiResponseResource(new MessageDTO(true, 'Pago eliminado', 200, null));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }
}
