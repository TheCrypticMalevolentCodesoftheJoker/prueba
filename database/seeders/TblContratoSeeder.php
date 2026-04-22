<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TblContrato;

class TblContratoSeeder extends Seeder
{
   public function run(): void
{
    TblContrato::create([
        'codigo'            => 'CONF-00001',
        'cliente_id'        => 1,
        'tipo_servicio'     => 'Paquete de 10 Confesiones Virtuales',
        'descripcion'       => 'Paquete de 10 confesiones anónimas que los usuarios pueden enviar en la plataforma. '
                               . 'Incluye envío programado, anonimato garantizado y notificaciones automáticas.',
        'fecha_firma'       => '2025-11-01', // fecha de compra o activación
        'fecha_vencimiento' => '2025-12-01', // fecha de caducidad del paquete
        'monto_total'       => 25.00, // precio del paquete
        'estado'            => 'Activo',
    ]);

    TblContrato::create([
        'codigo'            => 'CONF-00002',
        'cliente_id'        => 2,
        'tipo_servicio'     => 'Suscripción Premium Mensual',
        'descripcion'       => 'Suscripción mensual que permite a los usuarios destacar sus confesiones, '
                               . 'acceder a stickers virtuales y personalizar su perfil dentro de la plataforma.',
        'fecha_firma'       => '2025-11-05',
        'fecha_vencimiento' => '2025-12-05',
        'monto_total'       => 15.00,
        'estado'            => 'Activo',
    ]);
}
}
