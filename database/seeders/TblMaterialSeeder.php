<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TblMaterial;

class TblMaterialSeeder extends Seeder
{
    public function run(): void
    {
        TblMaterial::create([
            'codigo'        => 'CONF-00001',
            'nombre'        => 'Libreta de Confesiones',
            'unidad_medida' => 'Unidad'
        ]);

        TblMaterial::create([
            'codigo'        => 'CONF-00002',
            'nombre'        => 'Paquete de 10 Confesiones Virtuales',
            'unidad_medida' => 'Paquete'
        ]);

        TblMaterial::create([
            'codigo'        => 'CONF-00003',
            'nombre'        => 'Sticker Virtual de Emoción',
            'unidad_medida' => 'Unidad'
        ]);

        TblMaterial::create([
            'codigo'        => 'CONF-00004',
            'nombre'        => 'Tarjeta de Confesión Anónima',
            'unidad_medida' => 'Unidad'
        ]);

        TblMaterial::create([
            'codigo'        => 'CONF-00005',
            'nombre'        => 'Suscripción Premium: Confesiones Destacadas',
            'unidad_medida' => 'Unidad'
        ]);

        TblMaterial::create([
            'codigo'        => 'CONF-00006',
            'nombre'        => 'Paquete de 50 Reacciones Virtuales',
            'unidad_medida' => 'Paquete'
        ]);

        TblMaterial::create([
            'codigo'        => 'CONF-00007',
            'nombre'        => 'Poster de Confesiones Inspiradoras',
            'unidad_medida' => 'Unidad'
        ]);

        TblMaterial::create([
            'codigo'        => 'CONF-00008',
            'nombre'        => 'Confesión Prioritaria (Envío Rápido)',
            'unidad_medida' => 'Unidad'
        ]);

        TblMaterial::create([
            'codigo'        => 'CONF-00009',
            'nombre'        => 'Set de Stickers de Confesiones',
            'unidad_medida' => 'Set'
        ]);

        TblMaterial::create([
            'codigo'        => 'CONF-00010',
            'nombre'        => 'Cuaderno Digital de Confesiones',
            'unidad_medida' => 'Unidad'
        ]);
    }
}
