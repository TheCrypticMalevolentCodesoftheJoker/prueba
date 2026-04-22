<?php

namespace Database\Seeders;


use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TblCentroCostoSeeder extends Seeder
{


    public function run(): void
    {
        $now = Carbon::now();

        $centros = [
            [
                'id' => 1,
                'nombre' => 'Plataforma Digital',
                'descripcion' => 'Gastos en servidores, hosting, desarrollo web y mantenimiento de la aplicación de confesiones.',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'id' => 2,
                'nombre' => 'Contenido y Moderación',
                'descripcion' => 'Costos asociados a revisión, moderación y publicación de confesiones en la plataforma.',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'id' => 3,
                'nombre' => 'Marketing y Publicidad',
                'descripcion' => 'Inversión en campañas publicitarias, redes sociales y promociones para atraer usuarios.',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'id' => 4,
                'nombre' => 'Atención al Usuario',
                'descripcion' => 'Gastos del equipo de soporte y atención a consultas o incidencias de los usuarios.',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'id' => 5,
                'nombre' => 'Administración',
                'descripcion' => 'Gastos generales administrativos, como oficina, suministros y personal de gestión.',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'id' => 6,
                'nombre' => 'Proyectos Especiales',
                'descripcion' => 'Costos asociados a nuevos desarrollos, funciones especiales o mejoras de la plataforma.',
                'created_at' => $now,
                'updated_at' => $now
            ],
        ];

        DB::table('tbl_centro_costo')->insert($centros);
    }
}
