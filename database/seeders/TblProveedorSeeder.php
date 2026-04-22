<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TblProveedor;

class TblProveedorSeeder extends Seeder
{
public function run(): void
{
    TblProveedor::create([
        'razon_social'      => 'Libretas y Confesiones SAC',
        'nombre_comercial'  => 'ConfesaLib',
        'ruc'               => '20123456789',
        'direccion'         => 'Av. Inspiración 123 - Lima',
        'telefono'          => '987654321',
        'correo'            => 'contacto@confesalib.com',
        'pagina_web'        => 'https://www.confesalib.com',
        'contacto_nombre'   => 'Laura Gómez',
        'contacto_telefono' => '912345678',
        'contacto_correo'   => 'lgomez@confesalib.com',
        'estado'            => 'Activo',
    ]);

    TblProveedor::create([
        'razon_social'      => 'Stickers y Merchandising SAC',
        'nombre_comercial'  => 'StickerConfesiones',
        'ruc'               => '20654321876',
        'direccion'         => 'Jr. Creativo 450 - Arequipa',
        'telefono'          => '945612378',
        'correo'            => 'ventas@stickerconfesiones.com',
        'pagina_web'        => null,
        'contacto_nombre'   => 'Marcos Rojas',
        'contacto_telefono' => '934567890',
        'contacto_correo'   => 'mrojas@stickerconfesiones.com',
        'estado'            => 'Activo',
    ]);

    TblProveedor::create([
        'razon_social'      => 'Paquetes de Confesiones Digitales SRL',
        'nombre_comercial'  => 'ConfesionesOnline',
        'ruc'               => '20456789123',
        'direccion'         => 'Av. Digital 980 - Trujillo',
        'telefono'          => '956231478',
        'correo'            => 'info@confesionesonline.com',
        'pagina_web'        => 'http://www.confesionesonline.com',
        'contacto_nombre'   => 'Carla Méndez',
        'contacto_telefono' => '987120365',
        'contacto_correo'   => 'cmendez@confesionesonline.com',
        'estado'            => 'Activo',
    ]);

    TblProveedor::create([
        'razon_social'      => 'Editorial Confesiones Creativas SRL',
        'nombre_comercial'  => 'EdConfesa',
        'ruc'               => '20987654321',
        'direccion'         => 'Calle Inspiración 220 - Piura',
        'telefono'          => '923456789',
        'correo'            => 'contacto@edconfesa.com',
        'pagina_web'        => null,
        'contacto_nombre'   => 'José Ramírez',
        'contacto_telefono' => '987654320',
        'contacto_correo'   => 'jramirez@edconfesa.com',
        'estado'            => 'Activo',
    ]);

    TblProveedor::create([
        'razon_social'      => 'Servicios Creativos y Digitales SAC',
        'nombre_comercial'  => 'ConfesaDigital',
        'ruc'               => '20111222333',
        'direccion'         => 'Av. Principal 540 - Cusco',
        'telefono'          => '922334455',
        'correo'            => 'info@confesadigital.com',
        'pagina_web'        => 'https://www.confesadigital.com',
        'contacto_nombre'   => 'Ana Torres',
        'contacto_telefono' => '911223344',
        'contacto_correo'   => 'atorres@confesadigital.com',
        'estado'            => 'Activo',
    ]);
}

}
