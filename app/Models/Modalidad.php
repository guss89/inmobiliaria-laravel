<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modalidad extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table    = 'modalidades';
    protected $fillable = ['concepto', 'estatus'];

    #Relations
    public function propiedades(){
        return $this->hasMany(Propiedad::class, 'modalidades_id', 'id');
    }

    #Scopes
    public function scopeActive($query){
        $query->where('estatus',1);
        return $query;
    }

    #Special functions
    public static function getModalidadList($id = null){
        $dataModalidad = (is_null($id)) ? Modalidad::get() : Modalidad::where('id',$id)->get();

        foreach($dataModalidad AS $modal){
            switch($modal->estatus){
                case 1:
                    $modal->estado = 'ACTIVO';
                    $modal->acciones = '<div x-data>
                                <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="editModalidadRow('."'$modal->id'".')"><i class="bi-pencil" ></i></button>
                                <button type="button" class="text-white bg-gradient-to-r from-red-400 via-red-500 to-red-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="statusModalidadRow('."'$modal->id'".')"><i class="bi-power" ></i></button>
                            </div>';
                    break;
                default:
                    $modal->estado = 'INACTIVO';
                    $modal->acciones = '<div x-data>
                                <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="statusModalidadRow('."'$modal->id'".')">Activar</button>
                            </div>';
                    break;
            }
        }

        return $dataModalidad;
    }
}
