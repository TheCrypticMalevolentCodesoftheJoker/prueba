<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TblCliente;

class TblClienteSeeder extends Seeder
{
    public function run(): void
    {
        TblCliente::create([
            'lead_id'        => 1,
            'ruc'            => null,
            'razon_social'   => 'Confesiones Anónimas SAC',
            'tipo_cliente'   => 'Confesión',
            'direccion'      => 'Av. Libertad 123, Lima',
            'pais'           => 'Perú',
            'departamento'   => 'Lima',
            'provincia'      => 'Lima',
            'distrito'       => 'Miraflores',
            'web'            => 'https://www.confesionesanonimas.com',
            'sector'         => 'Servicios Digitales',
            'referencia'     => 'Cerca del Parque Kennedy',
            'cargo_contacto' => 'Coordinador de Confesiones',
            'area_contacto'  => 'Atención al Usuario',
            'linkedin'       => null,
            'facebook'       => 'https://facebook.com/confesionesanonimas',
            'twitter'        => 'https://twitter.com/confesionesanon',
            'instagram'      => 'https://instagram.com/confesionesanonimas',
            'estado'         => 'Activo',
        ]);

        TblCliente::create([
            'lead_id'        => 2,
            'ruc'            => null,
            'razon_social'   => 'Confesiones Urbanas SAC',
            'tipo_cliente'   => 'Confesión',
            'direccion'      => 'Jr. Los Poetas 456, Lima',
            'pais'           => 'Perú',
            'departamento'   => 'Lima',
            'provincia'      => 'Lima',
            'distrito'       => 'San Isidro',
            'web'            => 'http://www.confesionesurbanas.com',
            'sector'         => 'Plataforma Online',
            'referencia'     => 'Al lado del Centro Cultural',
            'cargo_contacto' => 'Administrador de Contenidos',
            'area_contacto'  => 'Moderación',
            'linkedin'       => null,
            'facebook'       => 'https://facebook.com/confesionesurbanas',
            'twitter'        => 'https://twitter.com/confesionesurbanas',
            'instagram'      => 'https://instagram.com/confesionesurbanas',
            'estado'         => 'Activo',
        ]);
    }

}
