<?php

namespace Modules\Logistica\Presentation\Controllers;

use App\Models\TblAlmacenMaterial;
use Illuminate\Support\Facades\DB;
use App\Models\TblDespacho;
use App\Models\TblDespachoDetalle;
use App\Models\TblInvMov;
use App\Models\TblInvMovDet;
use App\Models\TblSoliMat;
use App\Models\TblSoliMatDet;
use App\Models\TblSoliMatPendDet;
use Illuminate\Routing\Controller;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class DespachoController extends Controller
{
    public function index()
    {
        try {
            $despachos = TblDespacho::with('tbl_proyecto')
                ->orderBy('fecha', 'desc')
                ->get();

            if ($despachos->isEmpty()) {
                return new ApiResponseResource(
                    new MessageDTO(false, 'No hay despachos registrados', 404, null)
                );
            }

            return new ApiResponseResource(
                new MessageDTO(true, 'Lista de despachos', 200, $despachos)
            );
        } catch (\Exception $e) {
            return new ApiResponseResource(
                new MessageDTO(false, $e->getMessage(), 500, null)
            );
        }
    }

    public function entregarDespacho($despachoId)
    {
        DB::beginTransaction();

        try {
            // Obtener despacho con detalles y proyecto
            $despacho = TblDespacho::with(['tbl_despacho_detalles', 'tbl_proyecto'])->find($despachoId);

            if (!$despacho) {
                return new ApiResponseResource(
                    new MessageDTO(false, 'Despacho no encontrado', 404, null)
                );
            }

            // 1️⃣ Actualizar estado del despacho
            $despacho->update(['estado' => 'entregado']);

            // 2️⃣ Crear movimiento de inventario
            $almacenOrigenId = $despacho->tbl_proyecto->almacen_id ?? null;
            $invMov = TblInvMov::create([
                'almacen_origen_id'  => $almacenOrigenId,
                'almacen_destino_id' => null,
                'proyecto_id'        => $despacho->proyecto_id,
                'tipo'               => 'salida',
                'referencia'         => $despacho->codigo,
                'origen_movimiento'  => 'logistica',
                'fecha_movimiento'   => now(),
            ]);

            // 3️⃣ Registrar detalles y actualizar stock
            foreach ($despacho->tbl_despacho_detalles as $item) {
                // Registrar en movimiento
                TblInvMovDet::create([
                    'inv_mov_id'  => $invMov->id,
                    'material_id' => $item->material_id,
                    'cantidad'    => $item->cantidad,
                ]);

                // Restar del stock del proyecto
                $almacenMaterial = TblAlmacenMaterial::where('almacen_id', $almacenOrigenId)
                    ->where('proyecto_id', $despacho->proyecto_id)
                    ->where('material_id', $item->material_id)
                    ->first();

                if ($almacenMaterial) {
                    $almacenMaterial->stock = max(0, $almacenMaterial->stock - $item->cantidad);
                    $almacenMaterial->save();
                }
            }

            $soliMatId = $despacho->soli_mat_id;
            $detalles = TblSoliMatDet::where('soli_mat_id', $soliMatId)->get();

            // 4️⃣ Recalcular estado de cada material
            foreach ($detalles as $detalle) {
                $totalSolicitado = $detalle->cantidad;

                // Total entregado en todos los despachos
                $cantidadEntregada = TblDespachoDetalle::whereHas('tbl_despacho', function ($q) use ($soliMatId) {
                    $q->where('soli_mat_id', $soliMatId)
                        ->where('estado', 'entregado');
                })->where('material_id', $detalle->material_id)
                    ->sum('cantidad');

                // Total pendiente por traslado
                $cantidadTrasladar = TblSoliMatPendDet::whereHas('tbl_soli_mat_pend', function ($q) use ($soliMatId) {
                    $q->where('soli_mat_id', $soliMatId)
                        ->where('tipo', 'traslado');
                })->where('material_id', $detalle->material_id)
                    ->sum('cantidad');

                // Total pendiente por compra
                $cantidadComprar = TblSoliMatPendDet::whereHas('tbl_soli_mat_pend', function ($q) use ($soliMatId) {
                    $q->where('soli_mat_id', $soliMatId)
                        ->where('tipo', 'compra');
                })->where('material_id', $detalle->material_id)
                    ->sum('cantidad');

                // Determinar estado real del material
                if ($cantidadEntregada >= $totalSolicitado) {
                    $estado = 'entregado';
                } elseif ($cantidadEntregada > 0) {
                    $estadoPartes = [];
                    if ($cantidadEntregada > 0) $estadoPartes[] = 'entregado';
                    if ($cantidadTrasladar > 0) $estadoPartes[] = 'traslado';
                    if ($cantidadComprar > 0) $estadoPartes[] = 'compra';
                    $estado = implode('/', $estadoPartes);
                } else {
                    if ($cantidadTrasladar > 0 && $cantidadComprar > 0) $estado = 'traslado/compra';
                    elseif ($cantidadTrasladar > 0) $estado = 'traslado';
                    elseif ($cantidadComprar > 0) $estado = 'compra';
                    else $estado = 'pendiente';
                }

                $detalle->update(['estado' => $estado]);
            }

            // 5️⃣ Recalcular estado global de la solicitud
            $detallesActualizados = TblSoliMatDet::where('soli_mat_id', $soliMatId)->get();
            $todosEntregados = $detallesActualizados->every(fn($d) => $d->estado === 'entregado');

            TblSoliMat::where('id', $soliMatId)
                ->update(['estado' => $todosEntregados ? 'Completado' : 'Incompleto']);

            DB::commit();

            return new ApiResponseResource(
                new MessageDTO(true, 'Despacho entregado y estado de solicitud recalculado correctamente', 200, $despacho)
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return new ApiResponseResource(
                new MessageDTO(false, $e->getMessage(), 500, null)
            );
        }
    }

    public function show($id)
    {
        try {
            $despacho = TblDespacho::with(['tbl_proyecto', 'tbl_soli_mat', 'tbl_despacho_detalles.tbl_material'])
                ->find($id);

            if (!$despacho) {
                return new ApiResponseResource(
                    new MessageDTO(false, 'Despacho no encontrado', 404, null)
                );
            }

            return new ApiResponseResource(
                new MessageDTO(true, 'Detalle del despacho', 200, $despacho)
            );
        } catch (\Exception $e) {
            return new ApiResponseResource(
                new MessageDTO(false, $e->getMessage(), 500, null)
            );
        }
    }
    
    public function showBySolicitud($soliMatId)
    {
        try {
            $despachos = TblDespacho::with(['tbl_despacho_detalles.tbl_material', 'tbl_proyecto'])
                ->where('soli_mat_id', $soliMatId)
                ->orderBy('fecha', 'asc')
                ->get();

            if ($despachos->isEmpty()) {
                return new ApiResponseResource(
                    new MessageDTO(false, 'No se encontraron despachos para esta solicitud', 404, null)
                );
            }

            return new ApiResponseResource(
                new MessageDTO(true, 'Despachos de la solicitud', 200, $despachos)
            );
        } catch (\Exception $e) {
            return new ApiResponseResource(
                new MessageDTO(false, $e->getMessage(), 500, null)
            );
        }
    }
}
