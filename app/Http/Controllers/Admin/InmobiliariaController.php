<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Inmobiliaria;
use App\Models\TipoContacto;

class InmobiliariaController extends MasterController
{
    protected $viewPath = 'admin.inmobiliaria';
    protected $class    = Inmobiliaria::class;

    #Rules
    protected $createRules = [
                    'acronimo' => 'required',
                    'nombre' => 'required'
                ];
    protected $messages = [
                    'acronimo.required' => 'El campo acronimo es requerido.',
                    'nombre.required' => 'El campo nombre es requerido.'
                ];

    public function __construct(){
        $this->middleware('auth');
    }

    public function index(Request $request){
        $inmobiliariaId = Auth::user()->inmobiliarias_id;

        $class = $this->class;
        $data  = $class::find($inmobiliariaId);

        foreach($data->contactos AS $c => $contacto){
            $contacto->tipo_contacto = $contacto->tipo->concepto;
            $contacto->icono    = [ ' <i class="'.$contacto->tipo->icono.' bi-md mx-2" ></i> ' ];
            $contacto->acciones = [
                        '<div x-data>
                            <button type="button" class="text-white bg-gradient-to-r from-red-400 via-red-500 to-red-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="deleteRow('."'$contacto->id'".')">
                                <i class="bi-trash3" ></i>
                            </button>
                        </div>' ];
        }

        $tipoContacto = TipoContacto::active()->get();
        $contHeaders  = [
            ['name'=>"Icono",       'align'=>'center', 'field'=>"icono",         'html'=>true],
            ['name'=>"Tipo",        'align'=>'left',   'field'=>"tipo_contacto", 'html'=>false],
            ['name'=>"Contacto",    'align'=>'left',   'field'=>"contacto",      'html'=>false],
            ['name'=>"URL",         'align'=>'center', 'field'=>"url",           'html'=>false],
            ['name'=>"Eliminar",    'align'=>'center', 'field'=>"acciones",      'html'=>true]
        ];

        return view($this->viewPath.'.index', ['data'=>$data, 'tipoContacto'=>$tipoContacto, 'contHeaders'=>$contHeaders]);
    }
}
