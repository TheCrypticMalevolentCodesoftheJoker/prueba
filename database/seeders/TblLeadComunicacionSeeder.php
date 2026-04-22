<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TblLeadComunicacionSeeder extends Seeder
{
     public function run(): void
    {
        $comunicaciones = [];
        $tipos = ['Llamada', 'Correo', 'WhatsApp', 'Reunión'];

        for ($i = 1; $i <= 15; $i++) {

            $comunicaciones[] = [
                'vendedor_id' => rand(12, 16),
                'lead_id'     => rand(1, 10),
                'fecha'       => '2025-11-' . str_pad(rand(10, 25), 2, '0', STR_PAD_LEFT),
                'tipo'        => $tipos[array_rand($tipos)],
                'asunto'      => 'Seguimiento ' . $i,
                'detalle'     => 'Detalle de comunicación número ' . $i
            ];
        }
        DB::table('tbl_lead_comunicacion')->insert($comunicaciones);
    }
}
