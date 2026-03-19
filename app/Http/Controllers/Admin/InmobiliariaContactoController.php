<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

use App\Models\InmobiliariaContacto;

class InmobiliariaContactoController extends MasterController
{
    protected $viewPath = 'admin.inmobiliaria';
    protected $class    = InmobiliariaContacto::class;

    #Rules
    protected $createRules = [
                    'inmobiliarias_id'  => 'required',
                    'tipo_contactos_id' => 'required',
                    'contacto'          => 'required'
                ];
    protected $messages = [
                    'inmobiliarias_id.required'  => 'No se encuentra el vinculo del contacto con la inmobiliaria',
                    'tipo_contactos_id.required' => 'El tipo de contacto es requerido',
                    'contacto.required'          => 'La información de contacto es requerida'
                ];

    public function __construct(){
        $this->middleware('auth');
    }

    public function index(Request $request){
        $contactos = InmobiliariaContacto::where('inmobiliarias_id',$request->id)->get();
        foreach($contactos AS $c => $contacto){
            $contacto->tipo_contacto = $contacto->tipo->concepto;
            $contacto->icono    = [ ' <i class="'.$contacto->tipo->icono.' bi-md mx-2" ></i> ' ];
            $contacto->acciones = [
                        '<div x-data>
                            <button type="button" class="text-white bg-gradient-to-r from-red-400 via-red-500 to-red-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="deleteRow('."'$contacto->id'".')">
                                <i class="bi-trash3" ></i>
                            </button>
                        </div>' ];
        }
        return response()->json(['data' => $contactos], 200);
    }

    public function store(Request $request){
        $post = $request->all();

        $post['estatus'] = 1;
        if(isset($post['contacto_url'])){
            $post['url'] = $post['contacto_url'];
        }
        unset($post['contacto_url']);

        $validar = Validator($post, $this->createRules, $this->messages);
        if ($validar->passes()) {
            $class = $this->class;

            #Validar registro unico
            $query = null;
            foreach ($post as $k => $val) {
                if(is_null($query)){ $query = $class::where($k, $val); }
                else { $query->where($k, $val); }
            }
            $res = $query->count();

            if ($res > 0) {
                return response()->json(['message' => "Ya existe un registro con los mismos datos"], 400);
            } else {
                $row = new $class($post);
                $row->save();
            }

            return response()->json(['message' => 'Registro creado con éxito', 'id' => $row->id], 200);
        }
        return response()->json([ 'message' => implode('<br>', $validar->errors()->all()) ], 400);
    }
}
