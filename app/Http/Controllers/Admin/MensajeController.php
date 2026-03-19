<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

use App\Models\Mensaje;

class MensajeController extends MasterController
{
    protected $viewPath = 'admin.mensajes';
    protected $class    = Mensaje::class;

    #Rules
    protected $createRules = [ ];
    protected $messages = [ ];

    public function __construct(){
        $this->middleware('auth');
    }

    public function index(Request $request){
        $class = $this->class;
        $data  = $class::get();

        foreach($data AS $r =>$row){
            $row->fecha = $row->created_at->toDateTime()->format("Y/m/d H:i:s");

            switch ($row->estatus) {
                case 1:  $row->estado = 'Pendiente'; break;
                default: $row->estado = 'Leído';     break;
            }
            $row->acciones = [
                    '<div x-data>
                        <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="showMensaje('."'$row->id'".')" >
                            <i class="bi-search"></i>
                        </button>
                    </div>'
                ];
        }

        if ($request->ajax()) {
            return response()->json(['data' => $data], 200);
        }

        $headers = [
            ['name'=>"Fecha",       'align'=>'center', 'field'=>"fecha",     'html'=>false],
            ['name'=>"Nombre",      'align'=>'left',   'field'=>"nombre",    'html'=>false],
            ['name'=>"Asunto",      'align'=>'left',   'field'=>"asunto",    'html'=>false],
            ['name'=>"Estado",      'align'=>'center', 'field'=>"estado",    'html'=>false],
            ['name'=>"Acciones",    'align'=>'center', 'field'=>"acciones",  'html'=>true]
        ];
        return view($this->viewPath.'.index', ['headers'=>$headers, 'data'=>$data]);
    }

    public function show($id){
        $class = $this->class;
        $row = $class::find($id);

        if (is_null($row)) {
            return response()->json([ 'message' => 'No se encuentra el registro.' ], 400);
        }

        if($row->estatus == 1){
            $row->estatus = 0;
            $row->update();
        }

        return response()->json(['data' => $row], 200);
    }
}
