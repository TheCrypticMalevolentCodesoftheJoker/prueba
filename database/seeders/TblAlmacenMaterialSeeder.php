<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TblAlmacenMaterialSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tbl_almacen_material')->insert([
            [
                'almacen_id' => 1,
                'proyecto_id' => null,
                'material_id' => 1,
                'stock' => 10
            ],
        ]);
        DB::table('tbl_almacen_material')->insert([
            [
                'almacen_id' => 2,
                'proyecto_id' => 1,
                'material_id' => 1,
                'stock' => 120
            ]
        ]);
    }
}
