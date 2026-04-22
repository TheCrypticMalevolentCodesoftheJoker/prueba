<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TblClienteIncidenciaSeeder extends Seeder
{
    public function run(): void
    {
       $incidencias = [
    [
        'cliente_id' => 1,
        'fecha'      => '2025-11-14',
        'tipo'       => 'Problema con Producto',
        'asunto'     => 'Confesión no publicada',
        'detalle'    => 'El usuario reporta que su confesión enviada no aparece en la plataforma.',
        'prioridad'  => 'Alta'
    ],
    [
        'cliente_id' => 2,
        'fecha'      => '2025-11-15',
        'tipo'       => 'Consulta de Producto',
        'asunto'     => 'Duda sobre funciones premium',
        'detalle'    => 'El usuario solicita información sobre cómo usar las funciones de confesiones destacadas.',
        'prioridad'  => 'Media'
    ],
    [
        'cliente_id' => 1,
        'fecha'      => '2025-11-16',
        'tipo'       => 'Devolución / Reembolso',
        'asunto'     => 'Reembolso de suscripción',
        'detalle'    => 'El usuario solicita reembolso por una suscripción premium no utilizada.',
        'prioridad'  => 'Alta'
    ]
];


        DB::table('tbl_cliente_incidencia')->insert($incidencias);
    }
}
