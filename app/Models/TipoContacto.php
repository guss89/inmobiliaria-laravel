<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoContacto extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table    = 'tipo_contactos';
    protected $fillable = ['icono', 'concepto', 'tipo', 'estatus'];

    #Scopes
    public function scopeActive($query){
        $query->where('estatus',1);
        return $query;
    }

    #Special functions
    public static function getContactoList($id = null){
        $dataTipoContacto = (is_null($id)) ? TipoContacto::get() : TipoContacto::where('id',$id)->get();

        foreach($dataTipoContacto AS $cont){
            switch($cont->estatus){
                case 1:
                    $cont->estado = 'ACTIVO';
                    $cont->acciones = '<div x-data>
                                <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="editContactoRow('."'$cont->id'".')"><i class="bi-pencil" ></i></button>
                                <button type="button" class="text-white bg-gradient-to-r from-red-400 via-red-500 to-red-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="statusContactoRow('."'$cont->id'".')"><i class="bi-power" ></i></button>
                            </div>';
                    break;
                default:
                    $cont->estado = 'INACTIVO';
                    $cont->acciones = '<div x-data>
                                <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="statusContactoRow('."'$cont->id'".')">Activar</button>
                            </div>';
                    break;
            }
        }

        return $dataTipoContacto;
    }
}
