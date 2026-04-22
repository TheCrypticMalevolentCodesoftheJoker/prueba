<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TblLeadSeeder extends Seeder
{
    public function run(): void
    {
        $leads = [
            [
                'nombre'   => 'Carlos',
                'apellido' => 'Gómez',
                'empresa'  => 'Tech Innovation SAC',
                'correo'   => 'carlos.gomez@techinnovation.com',
                'telefono' => '987654321',
                'fuente'   => 'Página Web',
                'estado'   => 'Convertido'
            ],
            [
                'nombre'   => 'María',
                'apellido' => 'Torres',
                'empresa'  => 'Distribuciones Andinas',
                'correo'   => 'maria.torres@andinas.pe',
                'telefono' => '945123658',
                'fuente'   => 'Facebook Ads',
                'estado'   => 'Convertido'
            ],
            [
                'nombre'   => 'Jorge',
                'apellido' => 'Pérez',
                'empresa'  => 'Soluciones Industriales SAC',
                'correo'   => 'jperez@solind.pe',
                'telefono' => '912458736',
                'fuente'   => 'Referido',
                'estado'   => 'En negociación'
            ],
            [
                'nombre'   => 'Lucía',
                'apellido' => 'Ramírez',
                'empresa'  => 'Nuevo',
                'correo'   => 'lucia.ramirez@gmail.com',
                'telefono' => '953741258',
                'fuente'   => 'Instagram',
                'estado'   => 'Nuevo'
            ],
            [
                'nombre'   => 'Pedro',
                'apellido' => 'Vargas',
                'empresa'  => 'Servicios Generales Vargas',
                'correo'   => 'vargas.servicios@gmail.com',
                'telefono' => '999222555',
                'fuente'   => 'Llamada directa',
                'estado'   => 'Calificado'
            ],
            [
                'nombre'   => 'Andrea',
                'apellido' => 'Salinas',
                'empresa'  => 'Grupo Salinas',
                'correo'   => 'andrea.salinas@gsalinas.com',
                'telefono' => '984112233',
                'fuente'   => 'Google Ads',
                'estado'   => 'Nuevo'
            ],
            [
                'nombre'   => 'Ricardo',
                'apellido' => 'Alvarez',
                'empresa'  => 'AlvaTech Peru',
                'correo'   => 'ricardo@alvatech.pe',
                'telefono' => '978556644',
                'fuente'   => 'LinkedIn',
                'estado'   => 'En negociación'
            ],
            [
                'nombre'   => 'Sofía',
                'apellido' => 'Rojas',
                'empresa'  => 'Rojas Consulting',
                'correo'   => 'sofia.rojas.consulting@gmail.com',
                'telefono' => '956443322',
                'fuente'   => 'Formulario Web',
                'estado'   => 'Calificado'
            ],
            [
                'nombre'   => 'Miguel',
                'apellido' => 'López',
                'empresa'  => 'Transporte López SAC',
                'correo'   => 'mlopez@tlopez.com',
                'telefono' => '944556677',
                'fuente'   => 'Referido',
                'estado'   => 'Convertido'
            ],
            [
                'nombre'   => 'Daniela',
                'apellido' => 'Vera',
                'empresa'  => 'VeraDigital',
                'correo'   => 'daniela@veradigital.pe',
                'telefono' => '987112255',
                'fuente'   => 'Instagram Ads',
                'estado'   => 'Nuevo'
            ]
        ];
        DB::table('tbl_lead')->insert($leads);
    }
}
