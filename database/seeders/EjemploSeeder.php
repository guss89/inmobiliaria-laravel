<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

class EjemploSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
                [
                    'inmobiliarias_id' => 1,
                    'tipo_propiedades_id' => 1,
                    'regimenes_id' => 1,
                    'modalidades_id' => 1,
                    'estatus' => 1,
                    'nombre' => "Etapa 7*B Ampliación",
                    'domicilio' => "Paraje Rancho Quemado, Cuilapam de Guerrero",
                    'url' => "https://maps.app.goo.gl/VTYgoopir81FaUmVA?g_st=iw",
                    'medidas' => "180 mts2 y 200 mts2",
                    'caracteristicas' => "caracteristicas",
                ]
            ];
    }
}
