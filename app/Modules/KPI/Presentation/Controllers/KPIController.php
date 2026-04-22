<?php

namespace Modules\KPI\Presentation\Controllers;

use App\Models\TblAlmacen;
use App\Models\TblAlmacenMaterial;
use App\Models\TblAsistencium;
use App\Models\TblBoletaPago;
use App\Models\TblCliente;
use App\Models\TblClienteIncidencium;
use App\Models\TblCompra;
use App\Models\TblContrato;
use App\Models\TblContratoPago;
use App\Models\TblCotizacion;
use App\Models\TblDespacho;
use App\Models\TblEmpleado;
use App\Models\TblEquipoOperativo;
use App\Models\TblFactura;
use App\Models\TblInvMov;
use App\Models\TblLead;
use App\Models\TblLeadComunicacion;
use App\Models\TblMaterial;
use App\Models\TblNomina;
use App\Models\TblOrdenCompra;
use App\Models\TblProveedor;
use Illuminate\Routing\Controller;
use App\Models\TblProyecto;
use App\Models\TblProyectoAvance;
use App\Models\TblProyectoIncidencium;
use App\Models\TblProyectoMaterial;
use App\Models\TblSoliMat;
use App\Models\TblSoliMatPend;
use App\Models\TblTransaccionContable;
use App\Models\TblTraslado;

class KPIController extends Controller
{
    public function index()
    {
        try {
            // CRM
            $crm = [
                'leads' => TblLead::all(),
                'comunicaciones' => TblLeadComunicacion::all(),
                'clientes' => TblCliente::all(),
                'incidencias' => TblClienteIncidencium::all(),
            ];

            // VENTAS
            $ventas = [
                'contratos' => TblContrato::all(),
                'contratos_pagos' => TblContratoPago::all(),
                'facturas' => TblFactura::all(),
            ];

            // PROYECTOS
            $proyectos = TblProyecto::with([
                'tbl_almacen',
                'tbl_empleado'
            ])->get();

            // PRODUCCION
            $produccion = [
                'proyecto_material'   => TblProyectoMaterial::with('tbl_material')->get(),
                'solicitud_material' => TblSoliMat::all(),
                'proyecto_avance' => TblProyectoAvance::all(),
                'proyecto_incidencia' => TblProyectoIncidencium::all(),
            ];

            // COMPRA
            $compra = [
                'compra'   => TblCompra::all(),
                'proveedor'   => TblProveedor::all(),
                'cotizacion' => TblCotizacion::all(),
                'orden_compra' => TblOrdenCompra::all(),
            ];

            // INVENTARIO
            $inventario = [
                'almacen'   => TblAlmacen::all(),
                'material'   => TblMaterial::all(),
                'almacen_material' => TblAlmacenMaterial::all(),
                'movimiento_material' => TblInvMov::all(),
            ];

            // LOGISTICA
            $logistica = [
                'material_pendiente'   => TblSoliMatPend::all(),
                'traslado'   => TblTraslado::all(),
                'despacho' => TblDespacho::all(),
            ];

            // RRHH
            $rrhh = [
                'empleados'   => TblEmpleado::with('tbl_cargo')->get(),
                'equipos_operativos'   => TblEquipoOperativo::all(),
                'asistencia'   => TblAsistencium::all(),
                'nomina' => TblNomina::all(),
                'boleta-pago' => TblBoletaPago::all(),
            ];

            //contabilidad
            $transaccion_contable = [
                'transacciones' => TblTransaccionContable::with([
                    'tbl_centro_costo',
                    'tbl_proyecto',
                    'tbl_tipo_transaccion_contable',
                    'tbl_detalle_transaccion_contables',
                    'tbl_documento_contables'
                ])->get(),
            ];

            // RESPUESTA FINAL
            return response()->json([
                'crm' => $crm,
                'ventas' => $ventas,
                'proyectos' => $proyectos,
                'produccion' => $produccion,
                'compra' => $compra,
                'inventario' => $inventario,
                'logistica' => $logistica,
                'rrhh' => $rrhh,
                'transaccion_contable' => $transaccion_contable
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error interno'], 500);
        }
    }
}
