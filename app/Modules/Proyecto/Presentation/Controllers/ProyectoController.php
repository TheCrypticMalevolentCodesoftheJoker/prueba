<?php

namespace Modules\Proyecto\Presentation\Controllers;

use App\Models\TblFactura;
use App\Models\TblProyecto;
use App\Models\TblTransaccionContable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class ProyectoController extends Controller
{
    public function index()
    {
        try {
            $data = TblProyecto::with(['tbl_almacen:id,nombre', 'tbl_empleado:id,nombres,apellidos', 'tbl_contrato:id,codigo'])
                ->orderBy('id', 'desc')->get();
            return new ApiResponseResource(new MessageDTO(true, 'Proyectos obtenidos', 200, $data));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function show(int $id)
    {
        try {
            $proyecto = TblProyecto::with(['tbl_almacen:id,nombre', 'tbl_empleado:id,nombres,apellidos,dni', 'tbl_contrato:id,codigo'])->find($id);
            if (!$proyecto) return new ApiResponseResource(new MessageDTO(false, 'Proyecto no encontrado', 404, null));
            return new ApiResponseResource(new MessageDTO(true, 'Proyecto encontrado', 200, $proyecto));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'almacen_id'    => 'nullable|integer|exists:tbl_almacen,id',
            'supervisor_id' => 'nullable|integer|exists:tbl_empleado,id',
            'fecha_inicio'  => 'nullable|date',
            'fecha_fin'     => 'nullable|date|after_or_equal:fecha_inicio',
            'estado'        => 'sometimes|string|max:50',
        ]);
        try {
            return DB::transaction(function () use ($request, $id) {
                $proyecto = TblProyecto::findOrFail($id);
                $proyecto->update(array_filter($request->only(['almacen_id', 'supervisor_id', 'fecha_inicio', 'fecha_fin', 'estado']), fn($v) => $v !== null));
                return new ApiResponseResource(new MessageDTO(true, 'Proyecto actualizado', 200, $proyecto));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }

    public function destroy(int $id)
    {
        try {
            TblProyecto::findOrFail($id)->delete();
            return new ApiResponseResource(new MessageDTO(true, 'Proyecto eliminado', 200, null));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), $e->getCode() ?: 500, null));
        }
    }

    public function finalizarProyecto(int $id)
    {
        try {
            return DB::transaction(function () use ($id) {
                $proyecto = TblProyecto::findOrFail($id);

                if ($proyecto->estado === 'finalizado') {
                    return new ApiResponseResource(new MessageDTO(false, 'El proyecto ya fue finalizado', 400, null));
                }

                $proyecto->update(['fecha_fin' => now(), 'estado' => 'finalizado']);

                $contrato     = $proyecto->tbl_contrato;
                $totalPagos   = $contrato->tbl_contrato_pagos()->where('estado', 'efectuado')->sum('monto');
                $montoFactura = max($contrato->monto_total - $totalPagos, 0);

                $factura = TblFactura::create([
                    'codigo'        => 'FAC-' . str_pad(TblFactura::max('id') + 1, 5, '0', STR_PAD_LEFT),
                    'contrato_id'   => $contrato->id,
                    'proyecto_id'   => $proyecto->id,
                    'fecha_emision' => now(),
                    'monto_total'   => $montoFactura,
                    'estado'        => $montoFactura <= 0 ? 'pagada' : 'emitida',
                ]);

                if ($montoFactura > 0) {
                    TblTransaccionContable::create([
                        'fecha_registro'              => now(),
                        'proyecto_id'                 => $proyecto->id,
                        'tipo_transaccion_contable_id' => 1,
                        'centro_costo_id'              => 6,
                        'monto_total'                  => $montoFactura,
                        'modulo_origen'                => 'Venta',
                        'referencia_id'                => $factura->codigo,
                        'descripcion'                  => "Factura final del contrato {$contrato->codigo}",
                        'estado'                       => 'pendiente',
                    ]);
                    $contrato->update(['estado' => 'pendiente_pago']);
                } else {
                    $contrato->update(['estado' => 'completado']);
                }

                return new ApiResponseResource(new MessageDTO(true, 'Proyecto finalizado y factura generada', 200, $factura));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }
}
