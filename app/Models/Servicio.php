<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table    = 'servicios';
    protected $fillable = ['icono', 'concepto', 'estatus'];

    #Relations
    public function propiedades(){
        return $this->hasManyThrough(Propiedad::class, PropiedadServicio::class, 'servicios_id', 'id', 'id', 'propiedades_id');
    }

    #Scopes
    public function scopeActive($query){
        $query->where('estatus',1);
        return $query;
    }

    #Special functions
    public static function getServicioList($id = null){
        $dataServicio = (is_null($id)) ? Servicio::get() : Servicio::where('id',$id)->get();

        foreach($dataServicio AS $serv){
            switch($serv->estatus){
                case 1:
                    $serv->estado = 'ACTIVO';
                    $serv->acciones = '<div x-data>
                                <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="editServicioRow('."'$serv->id'".')"><i class="bi-pencil" ></i></button>
                                <button type="button" class="text-white bg-gradient-to-r from-red-400 via-red-500 to-red-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="statusServicioRow('."'$serv->id'".')"><i class="bi-power" ></i></button>
                            </div>';
                    break;
                default:
                    $serv->estado = 'INACTIVO';
                    $serv->acciones = '<div x-data>
                                <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="statusServicioRow('."'$serv->id'".')">Activar</button>
                            </div>';
                    break;
            }
        }

        return $dataServicio;
    }
}
