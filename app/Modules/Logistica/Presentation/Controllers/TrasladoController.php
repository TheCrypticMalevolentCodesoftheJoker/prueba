<?php

namespace Modules\Logistica\Presentation\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\TblAlmacenMaterial;
use App\Models\TblDespacho;
use App\Models\TblDespachoDetalle;
use App\Models\TblInvMov;
use App\Models\TblSoliMatPend;
use App\Models\TblSoliMatPendDet;
use Illuminate\Http\Request;
use App\Models\TblTraslado;
use Illuminate\Routing\Controller;
use Modules\Shared\Application\DTOs\MessageDTO;
use Modules\Shared\Presentation\Resources\ApiResponseResource;

class TrasladoController extends Controller
{
    public function index()
    {
        try {
            $traslados = TblTraslado::all();

            if ($traslados->isEmpty()) {
                return new ApiResponseResource(
                    new MessageDTO(true, 'No se encontraron traslados de logística', 200, [])
                );
            }

            return new ApiResponseResource(
                new MessageDTO(true, 'Listado de traslados obtenido correctamente', 200, $traslados)
            );
        } catch (\Exception $e) {
            return new ApiResponseResource(
                new MessageDTO(false, $e->getMessage(), 500, null)
            );
        }
    }

    public function store(Request $request)
    {
        try {

            TblTraslado::create([
                'soli_mat_pend_id'   => $request->soli_mat_pend_id,
                'chofer_id'          => $request->chofer_id,
                'almacen_origen_id'  => $request->almacen_origen_id,
                'almacen_destino_id' => $request->almacen_destino_id,
                'fecha_salida'       => now(),
                'fecha_llegada'      => null,
                'estado'             => 'en traslado',
            ]);

            TblSoliMatPend::where('id', $request->soli_mat_pend_id)
                ->update([
                    'estado' => 'en traslado'
                ]);
            return new ApiResponseResource(
                new MessageDTO(true, 'Traslado registrado correctamente', 201, null)
            );
        } catch (\Exception $e) {

            return new ApiResponseResource(
                new MessageDTO(false, $e->getMessage(), 500, null)
            );
        }
    }

    public function confirmarLlegada($id)
    {
        DB::beginTransaction();
        try {
            $traslado = TblTraslado::find($id);

            if (!$traslado) {
                return new ApiResponseResource(
                    new MessageDTO(false, 'Traslado no encontrado', 404, null)
                );
            }
            $traslado->update([
                'fecha_llegada' => now(),
                'estado'        => 'entregado',
            ]);
            $materiales = TblSoliMatPendDet::where('soli_mat_pend_id', $traslado->soli_mat_pend_id)->get();
            foreach ($materiales as $item) {
                $almacenOrigen = TblAlmacenMaterial::where([
                    'almacen_id'  => $traslado->almacen_origen_id,
                    'material_id' => $item->material_id,
                ])->first();

                if ($almacenOrigen) {
                    $almacenOrigen->stock -= $item->cantidad;
                    $almacenOrigen->save();
                }

                $almacenDestino = TblAlmacenMaterial::where([
                    'almacen_id'  => $traslado->almacen_destino_id,
                    'material_id' => $item->material_id,
                ])->first();

                if ($almacenDestino) {
                    $almacenDestino->stock += $item->cantidad;
                    $almacenDestino->save();
                } else {
                    TblAlmacenMaterial::create([
                        'almacen_id'  => $traslado->almacen_destino_id,
                        'material_id' => $item->material_id,
                        'stock'       => $item->cantidad,
                    ]);
                }
            }
            $movimiento = TblInvMov::create([
                'almacen_origen_id'    => $traslado->almacen_origen_id,
                'almacen_destino_id'   => $traslado->almacen_destino_id,
                'proyecto_id'          => $traslado->proyecto_id,
                'tipo'                 => 'traslado interno',
                'referencia'           => 'TR-' . str_pad($traslado->id, 5, '0', STR_PAD_LEFT),
                'origen_movimiento'    => 'traslado',
                'fecha_movimiento'     => now(),
            ]);

            foreach ($materiales as $item) {
                $movimiento->tbl_inv_mov_dets()->create([
                    'material_id' => $item->material_id,
                    'cantidad'    => $item->cantidad,
                ]);
            }
            $pendiente = TblSoliMatPend::find($traslado->soli_mat_pend_id);
            if ($pendiente) {
                $pendiente->update([
                    'estado' => 'entregado',
                ]);

                $cabecera = TblDespacho::create([
                    'codigo'      => 'DES-' . str_pad(TblDespacho::max('id') + 1, 5, '0', STR_PAD_LEFT),
                    'soli_mat_id' => $pendiente->soli_mat_id,
                    'proyecto_id' => $pendiente->proyecto_id,
                    'fecha'       => now(),
                    'estado'      => 'pendiente',
                ]);

                foreach ($materiales as $item) {
                    TblDespachoDetalle::create([
                        'despacho_id' => $cabecera->id,
                        'material_id' => $item->material_id,
                        'cantidad'    => $item->cantidad,
                    ]);
                }
            }

            DB::commit();

            return new ApiResponseResource(
                new MessageDTO(true, 'Traslado confirmado, stock actualizado y despacho generado correctamente', 200, null)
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
            $traslado = TblTraslado::with([
                'tbl_empleado',
                'tbl_soli_mat_pend',
                'tbl_almacen'
            ])->find($id);

            if (!$traslado) {
                return new ApiResponseResource(
                    new MessageDTO(false, 'Traslado no encontrado', 404, null)
                );
            }

            return new ApiResponseResource(
                new MessageDTO(true, 'Traslado obtenido correctamente', 200, $traslado)
            );
        } catch (\Exception $e) {
            return new ApiResponseResource(
                new MessageDTO(false, $e->getMessage(), 500, null)
            );
        }
    }
}
