<?php

namespace Modules\Inventario\Presentation\Controllers;

use App\Models\TblAlmacenMaterial;
use App\Models\TblInvMov;
use App\Models\TblOrdenCompra;
use App\Models\TblSoliMatPend;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class InventarioMovimientoController extends Controller
{
    public function index()
    {
        try {
            $data = TblInvMov::with(['tbl_inv_mov_dets.tbl_material'])->orderBy('fecha_movimiento', 'desc')->get();
            return new ApiResponseResource(new MessageDTO(true, 'Movimientos obtenidos', 200, $data));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo'              => 'required|string|in:entrada,salida,traslado,devolucion',
            'origen_movimiento' => 'required|string|max:100',
            'almacen_origen_id' => 'nullable|integer|exists:tbl_almacen,id',
            'almacen_destino_id'=> 'nullable|integer|exists:tbl_almacen,id',
            'proyecto_id'       => 'nullable|integer|exists:tbl_proyecto,id',
            'referencia'        => 'nullable|string|max:100',
            'detalles'          => 'required|array|min:1',
            'detalles.*.material_id' => 'required|integer|exists:tbl_material,id',
            'detalles.*.cantidad'    => 'required|numeric|min:0.01',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                $mov = TblInvMov::create([
                    'almacen_origen_id'  => $request->almacen_origen_id,
                    'almacen_destino_id' => $request->almacen_destino_id,
                    'proyecto_id'        => $request->proyecto_id,
                    'tipo'               => $request->tipo,
                    'referencia'         => $request->referencia,
                    'origen_movimiento'  => $request->origen_movimiento,
                    'fecha_movimiento'   => now(),
                ]);

                foreach ($request->detalles as $detalle) {
                    $mov->tbl_inv_mov_dets()->create([
                        'material_id' => $detalle['material_id'],
                        'cantidad'    => $detalle['cantidad'],
                    ]);

                    if ($request->almacen_destino_id) {
                        $am = TblAlmacenMaterial::firstOrCreate(
                            ['almacen_id' => $request->almacen_destino_id, 'proyecto_id' => $request->proyecto_id, 'material_id' => $detalle['material_id']],
                            ['stock' => 0]
                        );
                        $am->increment('stock', $detalle['cantidad']);
                    }
                }

                // Actualizar pendiente de solicitud si existe orden de compra referenciada
                if ($request->referencia) {
                    $orden = TblOrdenCompra::where('codigo', $request->referencia)->first();
                    if ($orden) {
                        $solicitud = optional(optional($orden->tbl_cotizacion)->tbl_compra)->tbl_soli_mat;
                        if ($solicitud) {
                            TblSoliMatPend::where('soli_mat_id', $solicitud->id)
                                ->where('tipo', 'compra')
                                ->first()
                                ?->update(['tipo' => 'traslado', 'estado' => 'ingresado_central']);
                        }
                    }
                }

                return new ApiResponseResource(new MessageDTO(true, 'Movimiento registrado', 201, $mov));
            });
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }

    public function show(int $id)
    {
        try {
            $mov = TblInvMov::with(['tbl_inv_mov_dets.tbl_material'])->find($id);
            if (!$mov) return new ApiResponseResource(new MessageDTO(false, 'Movimiento no encontrado', 404, null));
            return new ApiResponseResource(new MessageDTO(true, 'Movimiento encontrado', 200, $mov));
        } catch (\Exception $e) {
            return new ApiResponseResource(new MessageDTO(false, $e->getMessage(), 500, null));
        }
    }
}
