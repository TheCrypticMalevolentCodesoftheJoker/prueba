<?php

namespace Database\Seeders;

use App\Models\TblProyecto;
use Illuminate\Database\Seeder;

class TblProyectoSeeder extends Seeder
{
public function run(): void
{
    TblProyecto::create([
        'contrato_id'      => 1, // opcional, puede usarse para categoría o proveedor
        'nombre'           => 'CONF-PROD-001',
        'descripcion'      => 'Paquete de 10 confesiones virtuales para usuarios de la plataforma. Incluye envío programado y anonimato garantizado.',
        'almacen_id'       => 2,
        'supervisor_id'    => 3, // opcional, puede usarse para encargado de producto
        'fecha_inicio'     => '2025-11-01', // fecha de lanzamiento
        'fecha_fin'        => '2025-12-31', // fecha de caducidad o fin de promoción
        'monto_asignado'   => 50.00, // precio del producto
        'monto_ejecutado'  => 0,
        'estado'           => 'Disponible',
    ]);

    TblProyecto::create([
        'contrato_id'      => 2,
        'nombre'           => 'CONF-PROD-002',
        'descripcion'      => 'Sticker virtual de emociones para personalizar confesiones. Se pueden enviar ilimitadas dentro de la plataforma.',
        'almacen_id'       => null,
        'supervisor_id'    => null,
        'fecha_inicio'     => null,
        'fecha_fin'        => null,
        'monto_asignado'   => 10.00,
        'monto_ejecutado'  => 0,
        'estado'           => 'Disponible',
    ]);
}
}
