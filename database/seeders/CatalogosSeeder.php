<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use App\Models\TipoContacto;
use App\Models\User;

class CatalogosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modalidades = json_decode(file_get_contents(base_path('database/seeders/modalidades.json')));
        foreach ($modalidades as $modalidad) {
            DB::table('modalidades')->insert( (array)$modalidad );
        }

        $regimenes = json_decode(file_get_contents(base_path('database/seeders/regimenes.json')));
        foreach ($regimenes as $regimen) {
            DB::table('regimenes')->insert( (array)$regimen );
        }

        $servicios = json_decode(file_get_contents(base_path('database/seeders/servicios.json')));
        foreach ($servicios as $servicio) {
            DB::table('servicios')->insert( (array)$servicio );
        }

        $tipoContactos = json_decode(file_get_contents(base_path('database/seeders/tipoContactos.json')));
        foreach ($tipoContactos as $tipoC) {
            DB::table('tipo_contactos')->insert( (array)$tipoC );
        }

        $tipoPropiedades = json_decode(file_get_contents(base_path('database/seeders/tipoPropiedades.json')));
        foreach ($tipoPropiedades as $tipoP) {
            DB::table('tipo_propiedades')->insert( (array)$tipoP );
        }

        $periodicidades = json_decode(file_get_contents(base_path('database/seeders/periodicidades.json')));
        foreach ($periodicidades as $periodo) {
            DB::table('periodicidades')->insert( (array)$periodo );
        }

        #Roles y permisos para usuarios - antes de inmobiliarias para vinculacion de usuario
            $permisos = json_decode(file_get_contents(base_path('database/seeders/permisos.json')));
            foreach ($permisos as $p => $permiso) {
                Permission::create([ 'name' => $permiso->name ]);
            }

            $roles = json_decode(file_get_contents(base_path('database/seeders/roles.json')));
            foreach ($roles as $r => $rol) {
                $newRol  = Role::create([ 'name' => $rol->name ]);

                foreach ($rol->permisos as $per) {
                    $newRol->givePermissionTo($per->name);
                }
            }

        #Inmobiliaria
            $inmobiliarias = json_decode(file_get_contents(base_path('database/seeders/inmobiliarias.json')));
            foreach ($inmobiliarias as $inmobiliaria) {
                $id = DB::table('inmobiliarias')->insertGetId( ['acronimo' => $inmobiliaria->acronimo, 'nombre' => $inmobiliaria->nombre, 'nosotros' => $inmobiliaria->nosotros, 'mision' => $inmobiliaria->mision, 'vision' => $inmobiliaria->vision] );

                if($id){
                    #Contactos
                    foreach($inmobiliaria->contactos AS $contacto){
                        $tipo = TipoContacto::where("concepto", $contacto->tipo)->first();

                        $registro = [
                                'inmobiliarias_id' => $id,
                                'tipo_contactos_id' => $tipo->id,
                                'contacto' => $contacto->contacto,
                                'estatus' => 1
                            ];
                        if(isset($contacto->url)){ $registro['url'] = $contacto->url; }

                        DB::table('inmobiliarias_contactos')->insert( $registro );
                    }

                    #Usuario
                    foreach($inmobiliaria->usuarios AS $inUsuario){
                        $regUser = [
                                'inmobiliarias_id' => $id,
                                'username' => $inUsuario->username,
                                'password' => $inUsuario->password
                            ];

                        $userId = DB::table('users')->insertGetId( (array)$regUser );
                        $usuario = User::find($userId);
                        $usuario->assignRole($inUsuario->role);
                    }
                }
            }
    }
}
