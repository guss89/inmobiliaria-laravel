<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Regimen extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table    = 'regimenes';
    protected $fillable = ['concepto', 'estatus'];

    #Relations
    public function propiedades(){
        return $this->hasMany(Propiedad::class, 'regimenes_id', 'id');
    }

    #Scopes
    public function scopeActive($query){
        $query->where('estatus',1);
        return $query;
    }

    #Special functions
    public static function getRegimenList($id = null){
        $dataRegimen = (is_null($id)) ? Regimen::get() : Regimen::where('id',$id)->get();

        foreach($dataRegimen AS $reg){
            switch($reg->estatus){
                case 1:
                    $reg->estado = 'ACTIVO';
                    $reg->acciones = '<div x-data>
                                <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="editRegimenRow('."'$reg->id'".')"><i class="bi-pencil" ></i></button>
                                <button type="button" class="text-white bg-gradient-to-r from-red-400 via-red-500 to-red-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="statusRegimenRow('."'$reg->id'".')"><i class="bi-power" ></i></button>
                            </div>';
                    break;
                default:
                    $reg->estado = 'INACTIVO';
                    $reg->acciones = '<div x-data>
                                <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="statusRegimenRow('."'$reg->id'".')">Activar</button>
                            </div>';
                    break;
            }
        }

        return $dataRegimen;
    }
}
