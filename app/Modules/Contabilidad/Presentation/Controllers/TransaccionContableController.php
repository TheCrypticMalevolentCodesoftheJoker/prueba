<?php

namespace Modules\Contabilidad\Presentation\Controllers;

use App\Models\TblDetalleTransaccionContable;
use App\Models\TblTransaccionContable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class TransaccionContableController extends Controller
{
    public function index()
    {
        try {
            $data = TblTransaccionContable::with(['tbl_proyecto', 'tbl_centro_costo', 'tbl_tipo_transaccion_contable'])->orderBy('fecha_registro', 'desc')->get();
            return new ApiResponseResource(new MessageDTO(true, 'Transacciones obtenidas', 200, $data));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'transaccion_contable_id' => 'required|integer|exists:tbl_transaccion_contable,id',
            'detalles'                => 'required|array|min:1',
            'detalles.*.cuenta_contable_id' => 'required|integer|exists:tbl_cuenta_contable,id',
            'detalles.*.debe'   => 'nullable|numeric|min:0',
            'detalles.*.haber'  => 'nullable|numeric|min:0',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                foreach ($request->detalles as $item) {
                    TblDetalleTransaccionContable::create([
                        'transaccion_contable_id' => $request->transaccion_contable_id,
                        'cuenta_contable_id'      => $item['cuenta_contable_id'],
                        'debe'                    => $item['debe'] ?? 0,
                        'haber'                   => $item['haber'] ?? 0,
                    ]);
                }
                $tx = TblTransaccionContable::find($request->transaccion_contable_id);
                $tx?->update(['estado' => 'completado']);
                return new ApiResponseResource(new MessageDTO(true, 'Asiento contable registrado', 201, $tx));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function show(int $id)
    {
        try {
            $tx = TblTransaccionContable::with([
                'tbl_proyecto', 'tbl_centro_costo', 'tbl_tipo_transaccion_contable',
                'tbl_detalle_transaccion_contables.tbl_cuenta_contable',
            ])->find($id);
            if (!$tx) return new ApiResponseResource(new MessageDTO(false, 'Transacción no encontrada', 404, null));
            return new ApiResponseResource(new MessageDTO(true, 'Transacción encontrada', 200, $tx));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function update(Request $request, int $id)
    {
        $request->validate(['estado' => 'required|string|in:pendiente,completado,anulado']);
        try {
            return DB::transaction(function () use ($request, $id) {
                $tx = TblTransaccionContable::findOrFail($id);
                $tx->update(['estado' => $request->estado]);
                return new ApiResponseResource(new MessageDTO(true, 'Transacción actualizada', 200, $tx));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }

    public function destroy(int $id)
    {
        try {
            TblTransaccionContable::findOrFail($id)->delete();
            return new ApiResponseResource(new MessageDTO(true, 'Transacción eliminada', 200, null));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }
}
